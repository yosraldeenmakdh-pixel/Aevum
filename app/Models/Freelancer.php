<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Freelancer extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\FreelancerFactory> */
    use HasFactory ,HasApiTokens;
    protected $guarded =['id'] ;


    public function wallet(){
        return $this->morphOne(Wallet::class ,'owner') ;
    }

    public function photo(){
        return $this->morphOne(Photo::class ,'photable') ;
    }

    public function cv(){
        return $this->hasOne(Cv::class) ;
    }

    public function skills(){
        return $this->belongsToMany(Skill::class ,'freelancers_skills') ;
    }

    public function categories(){
        return $this->belongsToMany(Category::class ,'freelancer_favorite_categories') ;
    }

    public function jobs(){
        return $this->hasMany(Job::class ,'owner_id') ;
    }

    public function works(){
        return $this->hasMany(Job::class ,'worker_id') ;
    }

    public function applies(){
        return $this->belongsToMany(Job::class ,'thejobs_applicants') ;
    }
    public function ratings(){
        return $this->belongsToMany(Freelancer::class ,
            'freelancer_ratings' ,'freelancer_id' ,'user_id')->withPivot('rating') ;
    }

    public function reports(){
        return $this->hasMany(Report::class ,'reporter') ;
    }

    public function reported(){
        return $this->morphMany(Report::class ,'reportable') ;
    }

    public function followedCompanies(){
        return $this->belongsToMany(Company::class ,'company_freelancer_followers') ;
    }
}
