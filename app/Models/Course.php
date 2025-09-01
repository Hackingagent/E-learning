<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file',
        'status',
        'instructor_id',
        'admin_id',
    ];


    public function instructor(){
        return $this->belongsTo(Instructor::class);
    }

    public function materials(){
        return $this->hasMany(Material::class);
    }

    public function students(){
        return $this->belongsToMany(Student::class);
    }
}
