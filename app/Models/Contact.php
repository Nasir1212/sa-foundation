<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use CrudTrait;
    //
    protected $table = 'contact'; //because table is NOT plural
    protected $fillable = [
        'name',
        'email',
        'subject',
        'description',
        'created_at',
    ];
    // If you DID NOT add created_at & updated_at
    public $timestamps = false;

}
