<?php

namespace App\Http\Middleware;

use App\Models\Job;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $job_id = $request->route('job_id') ;
        $freelancer = $request->user() ;

        if(Job::where('id',$job_id) && $freelancer->jobs->contains('id',$job_id)){

            return $next($request);
        }
        else
            return response()->json([
                'message'=>'unAuthorized'
            ], 403);
    }
}
