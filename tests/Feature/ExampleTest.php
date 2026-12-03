<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function librarian(): User
    {
        $user = User::factory()->create();

        $user->role = 'librarian';
        $user->save();

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_login_page_is_accessible(): void
    {
        $this->get('/login')
            ->assertOk();
    }

    public function test_librarian_can_access_books(): void
    {
        $this->actingAs($this->librarian())
            ->get(route('books.index'))
            ->assertOk();
    }

    public function test_librarian_cannot_manage_users(): void
    {
        $this->actingAs($this->librarian())
            ->get(route('accounts.index'))
            ->assertForbidden();
    }

    public function test_book_validation_rejects_empty_form(): void
    {
        $this->actingAs($this->librarian())
            ->post(route('books.store'), [])
            ->assertSessionHasErrors([
                'title',
                'author',
                'quantity',
            ]);
    }

    public function test_borrowing_decreases_available_copies(): void
    {
        $user = $this->librarian();

        $book = Book::factory()->create([
            'quantity' => 2,
            'available' => 2,
        ]);

        $borrower = Borrower::factory()->create([
            'status' => 'Active',
        ]);

        $this->actingAs($user)
            ->post(route('borrowings.store'), [
                'book_id' => $book->id,
                'borrower_id' => $borrower->id,
                'borrowed_at' => today()->toDateString(),
                'due_date' => today()->addDays(7)->toDateString(),
            ])
            ->assertRedirect(route('borrowings.index'));

        $this->assertDatabaseHas('borrowings', [
            'book_id' => $book->id,
            'borrower_id' => $borrower->id,
            'user_id' => $user->id,
            'status' => 'Borrowed',
        ]);

        $this->assertEquals(
            1,
            $book->fresh()->available
        );
    }

    public function test_return_restores_available_copies(): void
    {
        $book = Book::factory()->create([
            'quantity' => 2,
            'available' => 1,
        ]);

        $borrowing = Borrowing::factory()->create([
            'book_id' => $book->id,
            'borrowed_at' => today()->subDays(3),
            'due_date' => today()->addDays(4),
            'returned_at' => null,
            'status' => 'Borrowed',
            'fine' => 0,
        ]);

        $this->actingAs($this->librarian())
            ->patch(route('borrowings.return', $borrowing))
            ->assertRedirect(route('borrowings.index'));

        $this->assertEquals(
            'Returned',
            $borrowing->fresh()->status
        );

        $this->assertEquals(
            2,
            $book->fresh()->available
        );
    }
}
