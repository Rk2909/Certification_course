<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursesModel extends Model
{
    protected $table = 'course';
    protected $fillable = ['title','description','slug'];
    public function topics(){
        return $this->hasMany(TopicsModel::class,'course_id');
    }
}
