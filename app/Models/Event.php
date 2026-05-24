<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Allow mass assignment
    protected $fillable = [
        'name',
        'date',
        'time',
        'people',
        'type',
        'menu',
        'contact_number',
        'description',
        'total_amount',
    ];
}
