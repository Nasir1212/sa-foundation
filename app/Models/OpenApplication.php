<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class OpenApplication extends Model
{
    use CrudTrait;

    protected $fillable = ['full_name', 'email', 'phone', 'resume_path', 'message'];

    // সিভি আপলোড করার জন্য সেটার (Setter)
    // public function setResumePathAttribute($value)
    // {
    //     $attribute_name = "resume_path";
    //     $disk = "public"; 
    //     $destination_path = "uploads/resumes";

    //     $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    // }
}