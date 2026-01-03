<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Position extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'positions';

    protected $fillable = [
        'code',
        'name',
        'department_id',
        'description',
        'status',
    ];
}
