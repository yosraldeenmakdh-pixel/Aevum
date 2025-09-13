<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory ,HasApiTokens;
    protected $guarded = [] ;

    public function specialization(){
        return $this->belongsTo(Specialization::class ,'specialization_id') ;
    }

    public function wallet(){
        return $this->morphOne(Wallet::class ,'owner') ;
    }

    public function followers(){
        return $this->belongsToMany(Freelancer::class ,'company_freelancer_followers') ;
    }
}
