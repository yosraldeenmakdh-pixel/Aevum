<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /** @use HasFactory<\Database\Factories\SkillFactory> */
    use HasFactory;
    protected $guarded = [] ;

    public function freelancers(){
        return $this->belongsToMany(Freelancer::class ,'freelancers_skills') ;
    }

    public function jobs(){
        return $this->belongsToMany(Job::class ,'thejobs_skills') ;
    }
}
