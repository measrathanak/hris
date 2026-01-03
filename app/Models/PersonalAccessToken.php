<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as BaseToken;
use MongoDB\Laravel\Eloquent\Model;

class PersonalAccessToken extends BaseToken
{
    protected $connection = 'mongodb';
    protected $collection = 'personal_access_tokens';
}
