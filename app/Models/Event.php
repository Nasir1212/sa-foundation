<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
  
    use CrudTrait;

 
    protected $fillable = [
        'title', 
        'event_date', 
        'location', 
        'description', 
        'link'
    ];
}
