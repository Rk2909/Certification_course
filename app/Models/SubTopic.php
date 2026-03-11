<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubTopic extends Model
{
    // protected $table = 'subtopic';
    protected $fillable = ['title','content','topic_id'];
    public function topic(){
        return $this->belongsTo(TopicsModel::class);
    }
}
