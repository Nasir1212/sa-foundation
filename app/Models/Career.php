<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
class Career extends Model
{
   use CrudTrait;

    protected $fillable = ['title', 'job_type', 'location', 'description', 'is_active'];
}
