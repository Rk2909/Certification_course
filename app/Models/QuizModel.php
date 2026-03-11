<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizModel extends Model
{
    protected $table = 'quiz';
    protected $fillable = ['topic_name', 'topic_id', 'question', 'option1', 'option2', 'option3', 'option4','correct_answer'];

    public function topic(){
        return $this->belongsTo(TopicsModel::class);
    }

}
