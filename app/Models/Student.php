<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Student extends Model
{
use softDeletes;
protected $fillable=['name','email','gender','dob','status'];
public function contact(){
    return $this->hasOne(Contact::class);
}
}
