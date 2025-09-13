<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    /** @use HasFactory<\Database\Factories\ReportFactory> */
    use HasFactory;

    protected $guarded =['id'] ;

    public function freelancer(){
        return $this->belongsTo(Freelancer::class ,'reporter') ;
    }


    public function reportable(){
        return $this->morphTo() ;
    }
}
