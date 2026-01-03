<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Employee extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'employees';

    protected $fillable = [
        'code',
        'name',
        'gender',
        'email',
        'phone',
        'status',

        // relations
        'department_id',
        'position_id',
        'start_date',
    ];
}
