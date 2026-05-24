<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booktable extends Model
{
    protected $table = 'booktables';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'date',
        'time',
        'people',
        'message',
    ];
}
