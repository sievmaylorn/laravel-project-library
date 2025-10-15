<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboards', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)
           
            $table->string('name'); // user name
            $table->string('img')->nullable(); // profile image path (optional)
            $table->integer('books_borrowed')->default(0); // total borrowed
            $table->integer('books_bought')->default(0); // total bought
            $table->integer('overdue')->default(0); // overdue books
           
            $table->timestamps(); // created_at & updated_at

            //default : If no value is given when inserting data into this column, it will automatically be 0.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboards');
    }
};
