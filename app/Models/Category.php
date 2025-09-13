<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    protected $guarded = [] ;

    public function specializations(){
        return $this->belongsTo(Specialization::class) ;
    }

    public function freelancers(){
        return $this->belongsToMany(Freelancer::class ,'freelancer_favorite_categories');
    }
    public function jobs(){
        return $this->hasMany(Job::class ,'category_id') ;
    }

}
