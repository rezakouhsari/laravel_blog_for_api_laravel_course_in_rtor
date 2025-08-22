<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table='courses';

    protected $fillable=['title'];

    protected $hidden=['user_id','slug','description','created_at','updated_at','image'];


    public function students(){
        return $this->belongsToMany(Student::class);
    }

}
