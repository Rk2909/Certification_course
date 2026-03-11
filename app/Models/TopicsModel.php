<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopicsModel extends Model
{
    protected $table = 'topics';
    protected $fillable = ['course_id','title','content','slug'];
    public function course(){
        return $this->belongsTo(CoursesModel::class);
    }
    public function subTopics(){
        return $this->hasMany(SubTopic::class,'topic_id');
    }
    public function quiz(){
        return $this->hasMany(QuizModel::class,'topic_id');
    }
}
