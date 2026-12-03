<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Categories Table
        |--------------------------------------------------------------------------
        */
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->string('name')->unique();

            $table->text('description')->nullable();

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | Update Books Table
        |--------------------------------------------------------------------------
        */
        Schema::table('books', function (Blueprint $table) {

            $table->foreignId('category_id')
                ->nullable()
                ->after('author')
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('publisher')
                ->nullable()
                ->after('isbn');

            $table->unsignedSmallInteger('publication_year')
                ->nullable()
                ->after('publisher');

            $table->unique('isbn');
        });


        /*
        |--------------------------------------------------------------------------
        | Update Borrowers Table
        |--------------------------------------------------------------------------
        */
        Schema::table('borrowers', function (Blueprint $table) {

            $table->string('member_code')
                ->nullable()
                ->unique()
                ->after('id');

            $table->text('address')
                ->nullable()
                ->after('phone');

            $table->string('status')
                ->default('Active')
                ->after('address');

            $table->unique('email');
        });
    }


    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Reverse Borrowers Changes
        |--------------------------------------------------------------------------
        */
        Schema::table('borrowers', function (Blueprint $table) {

            $table->dropUnique(['email']);

            $table->dropUnique(['member_code']);

            $table->dropColumn([
                'member_code',
                'address',
                'status',
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | Reverse Books Changes
        |--------------------------------------------------------------------------
        */
        Schema::table('books', function (Blueprint $table) {

            $table->dropUnique(['isbn']);

            $table->dropConstrainedForeignId('category_id');

            $table->dropColumn([
                'publisher',
                'publication_year',
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | Remove Categories Table
        |--------------------------------------------------------------------------
        */
        Schema::dropIfExists('categories');
    }
};