<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    use HasFactory;

    // (optional) If your table name is "dashboards", Laravel will detect it automatically.
    // But you can write it for clarity:
    protected $table = 'dashboards';

    // Allow mass assignment (columns you can insert/update)
    protected $fillable = [
        'name',
        'img',
        'books_borrowed',
        'books_bought',
        'overdue',
    ];
}
