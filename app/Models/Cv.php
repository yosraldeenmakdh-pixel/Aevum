<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    /** @use HasFactory<\Database\Factories\CvFactory> */
    use HasFactory;
    protected $guarded = [] ;

    public function freelancer(){
        return $this->belongsTo(Freelancer::class) ;
    }
}
