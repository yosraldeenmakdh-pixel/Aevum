<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;
    protected $table = 'thejobs' ;

    protected $guarded = ['id','created_at'] ;

    public function owner(){
        return $this->belongsTo(Freelancer::class ,'owner_id') ;
    }
    public function work(){
        return $this->belongsTo(Freelancer::class ,'worker_id') ;
    }
    public function category(){
        return $this->belongsTo(Category::class ,'category_id') ;
    }
    public function skills(){
        return $this->belongsToMany(Skill::class ,'thejobs_skills') ;
    }
    public function freelancers(){
        return $this->belongsToMany(Freelancer::class ,'thejobs_applicants') ;
    }

    public function reported(){
        return $this->morphMany(Report::class ,'reportable') ;
    }
}
