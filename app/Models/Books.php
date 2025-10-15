<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    use HasFactory;

    // 👇 Specify the table name if it doesn't follow Laravel plural convention
    protected $table = 'books';

    // 👇 Allow mass assignment for these columns
    protected $fillable = [
        'title',
        'author',
        'stock',
    ];

    // 👇 Optional: define relationship to BookBorrow
    public function borrows()
    {
        return $this->hasMany(BookBorrow::class, 'book_id');
    }
}
