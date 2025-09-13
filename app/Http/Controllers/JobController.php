<?php

namespace App\Http\Controllers;

use App\Filters\JobFilter;
use App\Models\Job;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Http\Resources\JobCollection;
use App\Http\Resources\JobResource;
use App\Http\Resources\SpecificJobApplicationsResource;
use App\Mail\AcceptJobMail;
use App\Models\Freelancer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class JobController extends Controller
{

    /**
    * Retrieving the list of available jobs that belong to the current freelancer's
    * preferred categories with applied filters
    */
    public function index(Request $request)
    {
        try {

            $freelancer = Auth::user() ;
            $latest = $request->query('latest') ;
            $byRating = $request->query('byRating') ;
            $filter = new JobFilter() ;
            $filterItems = $filter->transform($request) ;
            $categoryStatus = false ;

            // $jobsQuery = Job::query() ;

            if(!$freelancer->categories || $freelancer->categories->isEmpty()){
                return response()->json([
                    'message'=>'You Are Not Favorite Categories'
                ], 404);
            }

            $jobsQuery = Job::query() ;

            if(!empty($filterItems)){

                foreach ($filterItems as $item) {
                    if($item[0]=='category_id'){
                        $categoryStatus = true ;
                        break ;
                    }
                }
            }

            if(!$categoryStatus){

                $favoriteCategories = $freelancer->categories->pluck('pivot.category_id') ;

                $jobsQuery = Job::whereIn('category_id',$favoriteCategories) ;

            }



            if(!empty($filterItems)){
                foreach ($filterItems as $item)
                    $jobsQuery->where(...$item) ;   //[ 'fixed_price', '<=', 500 ]
            }

            if($byRating){
                $jobsQuery->join('freelancers','thejobs.owner_id','=','freelancers.id')
                ->orderBy('freelancers.rating','desc')
                ->select('thejobs.*') ;
            }

            if($latest){
                $jobsQuery->orderBy('thejobs.created_at','desc') ;
            }

            $jobsQuery->with(['owner', 'skills']);

            $paginate = $jobsQuery->paginate(10)->appends($request->query()) ;

            $jobs = $paginate->items() ;

            return response()->json([
                'data'=>new JobCollection($jobs ,$paginate)
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJobRequest $request)
    {

        try {

            $freelancer = Auth::user() ;
            $valid_data = $request->validated() ;
            $skills = [] ;

            if(isset($valid_data['skills'])){

                $skills = $valid_data['skills'] ;
                unset($valid_data['skills'])  ;
            }
            $valid_data['owner_id'] = $freelancer->id ;
            // $valid_data['worker_id'] = null ;

            DB::beginTransaction() ;

            $job = Job::create($valid_data) ;

            $skills_id = [] ;
            foreach ($skills as $item)
                $skills_id[] = $item['skill_id'] ;

            $job->skills()->syncWithoutDetaching($skills_id) ;

            DB::commit() ;

            return response()->json([
                'message'=>'Your job has been successfully published'
            ], 200);


        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show($job_id)
    {
        try {
            $freelancer = Auth::user() ;
            $job = Job::with('owner')->with('work')->with('category')
            ->with('skills')->where('id',$job_id)->first() ;
            if($job->owner_id != $freelancer->id)
                return response()->json([
                    'message'=>"Not Allowed To Access"
                ], 404);
            return response()->json([
                'data'=> new JobResource($job)
            ], 200);

            // return response()->json([
            //     'Your job'=>$job
            // ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJobRequest $request, Job $job)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        //
    }

    public function jobApplications($job_id){

        try {

            $job = Job::findOrFail($job_id);
            $applicants = $job->freelancers ;
            $applicants->load('skills') ;
            return response()->json([
                'Applicants' => SpecificJobApplicationsResource::collection($applicants)
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 200);
        }
    }


    public function acceptApplicants(Request $request , $job_id){

        try {

            $freelancer = Auth::user() ;
            $request->validate([
                'freelancer_id'=>'required|integer|exists:thejobs_applicants,freelancer_id'
            ]) ;
            $acceptApplicant = Freelancer::findOrFail($request->freelancer_id) ;
            $job = Job::findOrFail($job_id) ;

            if($job->worker_id){
                return response()->json([
                    'message'=>'This job is busy, not available'
                ], 404);
            }

            if(!$job->freelancers->contains('id',$request->freelancer_id)){
                return response()->json([
                    'message'=>'the freelancer you introduced did not apply for your job'
                ], 404);
            }

            DB::beginTransaction() ;

            $job->update([
                'worker_id'=>$request->freelancer_id
            ]) ;

            DB::commit() ;

            Mail::to($acceptApplicant->email)->send(new AcceptJobMail($job,$acceptApplicant,$freelancer)) ;

            return response()->json([
                'message'=>'The operation was successful'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }

    }

}
