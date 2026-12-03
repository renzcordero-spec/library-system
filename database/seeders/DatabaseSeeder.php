<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Administrator Account
            |--------------------------------------------------------------------------
            */

            $adminExists = User::where(
                'role', 'admin'
            )->exists();

            if (!$adminExists) {

                $name = config('library.admin_name');
                $email = config('library.admin_email');
                $password = config('library.admin_password');

                if (
                    filter_var($email, FILTER_VALIDATE_EMAIL)
                    && is_string($password)
                    && strlen($password) >= 12
                    && !User::where('email', $email)->exists()
                ) {

                    $admin = new User();

                    $admin->name = $name;
                    $admin->email = $email;
                    $admin->password = Hash::make($password);
                    $admin->role = 'admin';

                    $admin->save();

                    $this->command?->info(
                        'Administrator account created.'
                    );

                } else {

                    $this->command?->warn(
                        'No administrator created. Check configuration.'
                    );

                }

            } else {

                $this->command?->info(
                    'Existing administrator account preserved.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | Default Library Categories
            |--------------------------------------------------------------------------
            */

            $categories = [

                'Fiction' =>
                    'Novels and fictional stories.',

                'Non-Fiction' =>
                    'Books based on facts and real events.',

                'Science' =>
                    'Scientific concepts and discoveries.',

                'Technology' =>
                    'Computers, programming and technology.',

                'History' =>
                    'Historical events and civilizations.',

                'Reference' =>
                    'Educational and reference materials.',

            ];

            foreach ($categories as $name => $description) {

                Category::firstOrCreate(
                    [
                        'name' => $name,
                    ],
                    [
                        'description' => $description,
                    ]
                );

            }

            $this->command?->info(
                'Default library categories are ready.'
            );

        });

        $this->command?->info(
            'Database seeding completed successfully.'
        );
    }
}
