<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
        use CrudTrait;
   protected $fillable = ['user_id', 'skills', 'availability', 'motivation'];

protected $casts = [
    'skills' => 'array',
];
}
