<?php
namespace App\Traits ;

use App\Mail\CodeMail;
use App\Models\Code;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

trait VerificationTrait{

    public function sendCode($freelancer){
        try {
            DB::beginTransaction() ;
            $code = mt_rand(100000,999999) ;
            Code::create([
                'email'=>$freelancer->email ,
                'code'=>$code
            ]) ;
            Mail::to($freelancer)->send(new CodeMail($code));
            DB::commit() ;
            return $code ;

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ],404);
        }
    }

}
