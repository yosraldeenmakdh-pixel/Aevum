<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginFreelancerRequest;
use App\Models\Freelancer;
use App\Http\Requests\StoreFreelancerRequest;
use App\Http\Requests\StoreProfileFreelancerRequest;
use App\Http\Requests\UpdateFreelancerRequest;
use App\Http\Requests\UpdateProfileFreelancerRequest;
use App\Http\Resources\FreelancerResource;
use App\Http\Resources\JobApplicaionsResource;
use App\Http\Resources\RegisterFreelancerResource;
use App\Mail\NewApplicationMail;
use App\Mail\RestCodeMail;
use App\Models\Code;
use App\Models\FreelancerFavoriteCategories;
use App\Models\FreelancerSkill;
use App\Models\Job;
use App\Models\RestCode;
use App\Models\Skill;
use App\Models\Wallet;
use App\Traits\UploadCvTrait;
use App\Traits\UploadPhotoTrait;
use App\Traits\VerificationTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FreelancerController extends Controller
{
    use VerificationTrait ,UploadPhotoTrait ,UploadCvTrait ;

    public function register(StoreFreelancerRequest $request){

        try {
            DB::beginTransaction() ;
            $validated = $request->validated() ;
            $validated['password'] = Hash::make($validated['password']) ;
            $freelancer = Freelancer::create($validated) ;
            $code = $this->sendCode($freelancer) ;
            Wallet::create([
                'owner_id' => $freelancer->id ,
                'owner_type' => Freelancer::class ,
            ]) ;
            $token = $freelancer->createToken('freelancer')->plainTextToken ;
            DB::commit() ;
            return new RegisterFreelancerResource($freelancer ,$token ,$code) ;

            // response()->json([
            //     'Freelancer'=>$freelancer , 'Token'=>$token
            // ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 500);
        }

    }


    public function login(LoginFreelancerRequest $request){

        try {
            $validated = $request->validated() ;
            $freelancer = Freelancer::where('email',$validated['email'])->first() ;
            if(!Hash::check($validated['password'] ,$freelancer->password))
                return response()->json([
                    'message'=>'Wrong Password'
                ], 404);
            $token = $freelancer->createToken('freelancer')->plainTextToken ;
            return response()->json([
                'Freelancer'=>new FreelancerResource($freelancer) ,
                'Token'=>$token
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }
    }


    public function forgotpassword(Request $request){

        try {
            DB::beginTransaction() ;
            $validated = $request->validate([
                'email'=>'required|email|exists:freelancers,email'
            ]) ;

            RestCode::where('email',$request->email)->delete();
            $code = mt_rand(100000,999999) ;

            RestCode::create([
                'email'=>$request->email ,
                'code'=>$code
            ]) ;
            Mail::to($request)->send(new RestCodeMail($code)) ;

            DB::commit() ;
            return response()->json([
                'message'=>'code has been sent to your email'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }
    }


    public function check(Request $request){

        try {

            $validated = $request->validate([
                'code'=>'required|string|digits:6|exists:rest_codes,code'
            ]) ;

            $restcode = RestCode::where('code',$request->code)->first() ;

            if($restcode->created_at->addMinutes(15) < now()){
                $restcode->delete() ;
                return response()->json([
                    'message'=>'Sorry, the code has expired (15 minutes only)'
                ], 422);
            }
            return response()->json([
                'message'=>'Your Code IS Valid' ,
                'code'=>$request->code
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message'=>$e->getMessage()
            ], 404);

        }
    }

    public function resetpassword(Request $request){

        try {
            DB::beginTransaction() ;
            $validated = $request->validate([
                'code'=>'required|digits:6|string|exists:rest_codes,code',
                'password'=>'required|string|min:6|confirmed'
            ]) ;

            $restcode = RestCode::where('code',$validated['code'])->first() ;

            if($restcode->created_at->addMinute(15) < now()){
                $restcode->delete() ;
                return response()->json([
                    'message'=>'Sorry, the code has expired (15 minutes only)'
                ], 422);
            }

            $freelancer = Freelancer::where('email',$restcode->email)->first() ;

            $freelancer->update(['password'=>Hash::make($validated['password'])]) ;

            $restcode->delete() ;
            DB::commit() ;

            return response()->json([
                'message'=>'password has been successfully reset'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }
    }


    public function checkcode(Request $request){

        try {

            DB::beginTransaction();

            $freelancer = Auth::user() ;
            if($freelancer->verified_at != null)
                return response()->json([
                    'message'=>'you are already verified'
                ], 404);

            $validated = $request->validate([
                'code'=>'required|numeric|digits:6|exists:codes,code'
            ]) ;

            $code = Code::where('code',$validated['code'])->where('email',$freelancer->email)->first() ;

            if($code->created_at->addMinute(15) < now()){
                return response()->json([
                    'message'=>'Sorry, the code has expired (15 minutes only)']
                , 422);
            }

            $freelancer->verified_at = now() ;
            $freelancer->save() ;
            $code->delete() ;

            DB::commit() ;
            return response()->json([
                'message'=>'Your account has been verified'
            ], 200);


        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 500);
        }
    }


    public function createProfile(StoreProfileFreelancerRequest $request){

        try {

            $freelancer = Auth::user() ;
            if($freelancer->profile_completed)
                return response()->json([
                    'message'=>'You Are Already Created Your Profile'
                ], 404);

            $validated = $request->validated() ;

            DB::beginTransaction() ;

            if($request->hasFile('photo')){
                $photo = $this->uploadPhoto($request ,'photos','freelancers') ;
                $freelancer->photo()->create([
                    'name'=>$photo
                ]) ;
            }

            unset($validated['photo']) ;

            if($request->hasFile('cv')){
                $cv = $this->uploadCv($request ,'cvs' ,'freelancers') ;
                $freelancer->cv()->create([
                    'name'=>$cv
                ]) ;
            }

            unset($validated['cv']) ;

            if(isset($validated['skills'])){

                $skills_id = [] ;
                $skills = $validated['skills'] ;
                unset($validated['skills']) ;

                foreach ($skills as $item)
                    $skills_id[] = $item['skill_id'] ;

                $freelancer->skills()->syncWithoutDetaching($skills_id) ;
            }
            if(isset($validated['favorite_categories'])){

                $favorite_categories = $validated['favorite_categories'] ;
                unset($validated['favorite_categories']) ;

                $categories_id = [] ;
                foreach ($favorite_categories as $item)
                    $categories_id[] = $item['category_id'] ;

                $freelancer->categories()->syncWithoutDetaching($categories_id) ;
            }

            $validated['profile_completed'] = true ;
            $freelancer->update($validated) ;

            DB::commit() ;
            return response()->json([
                'message'=>'your profile has been created successfully'
            ], 200);

        }

        catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 200);
        }
    }


    public function updateProfile(UpdateProfileFreelancerRequest $request){

        try {

            $freelancer = Auth::user() ;
            if($freelancer->profile_completed == false){
                return response()->json([
                    'message'=>'You have not created a profile before'
                ], 200);
            }

            $validated = $request->validated() ;
            DB::beginTransaction() ;
            if($request->hasFile('photo')){
                if($freelancer->photo()){
                    Storage::disk('freelancers')->delete('photos/'.$freelancer->photo->name) ;
                    $freelancer->photo->delete() ;
                }
                $photo = $this->uploadPhoto($request ,'photos','freelancers') ;
                $freelancer->photo()->create([
                    'name'=>$photo
                ]) ;
                unset($validated['photo']) ;
            }

            if($request->hasFile('cv')){

                if($freelancer->cv()){
                    Storage::disk('freelancers')->delete('cvs/'.$freelancer->cv->name) ;
                    $freelancer->cv->delete() ;
                }

                $cv = $this->uploadCv($request ,'cvs','freelancers') ;
                $freelancer->cv()->create([
                    'name'=>$cv
                ]) ;
                unset($validated['cv']) ;
            }

            if(isset($validated['skills'])){

                $skills_id = [] ;

                $skills = $validated['skills'] ;
                unset($validated['skills']) ;

                foreach ($skills as $item)
                    $skills_id[] = $item['skill_id'] ;


                $freelancer->skills()->syncWithoutDetaching($skills_id) ;
            }

            if(isset($validated['favorite_categories'])){
                $categories = $validated['favorite_categories'] ;
                unset($validated['favorite_categories']) ;

                $categories_id = [] ;
                foreach ($categories as $item)
                    $categories_id[] = $item['category_id'] ;

                $freelancer->categories()->syncWithoutDetaching($categories_id) ;
            }

            $freelancer->update($validated) ;
            DB::commit() ;

            return response()->json([
                'message'=>'Your information has been successfully updated'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }
    }

    // 2 - مشكلة تكرار الأعمدة بجدول العلاقات freelancer_favorite_categories ,freelancer_skills


    public function applyToJob($job_id){

        try {

            $freelancer = Auth::user() ;

            $job = Job::findOrFail($job_id) ;

            if($job->worker_id){
                return response()->json([
                    'message'=>'Sorry, this job vacancy is no longer available'
                ],);
            }

            if($freelancer->jobs()->where('id',$job_id)->exists()){
                return response()->json([
                    'message'=>'You cannot apply for a job that you own'
                ], 404);
            }

            if($freelancer->applies()->where('job_id',$job->id)->exists()){
                return response()->json([
                    'message'=>'you have already applied to this job!'
                ], 404);
            }

            DB::beginTransaction() ;

            $job->increment('applicants_count') ;

            $freelancer->applies()->syncWithoutDetaching($job_id) ;

            DB::commit() ;

            Mail::to($job->owner->email)->send(new NewApplicationMail($freelancer ,$job)) ;
            return response()->json([
                'message'=>'The application process was completed successfully'
            ], 200);


        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }
    }

    public function myApplications(){

        try {

            $freelancer = Auth::user() ;
            $jobs = $freelancer->applies()->with('owner')->get();

            return response()->json([
                'jobs'=> JobApplicaionsResource::collection($jobs)
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 404);
        }

    }


    public function rateFreelancer(Request $request ,$freelancer_id){


        try {

            $destinationFreelancer = Freelancer::findOrFail($freelancer_id) ;
            $freelancer = Auth::user() ;
            if($destinationFreelancer->id == $freelancer->id){
                return response()->json([
                    'message'=>'you cant rate yourself'
                ], 404);
            }
            $request->validate([
                'rating'=>'required|numeric|between:0,5'
            ]) ;

            DB::beginTransaction() ;

            $destinationFreelancer->ratings()->syncWithoutDetaching([
                $freelancer->id =>['rating'=> $request->rating]
            ]) ;

            $newRate = $destinationFreelancer->ratings()->avg('freelancer_ratings.rating') ;

            // if($destinationFreelancer->ratings()->exists())
            //     $newRate = ($destinationFreelancer->rating + $request->rating)/2 ;
            // else
            //     $newRate = $request->rating ;

            $destinationFreelancer->update([
                'rating'=>$newRate
            ]) ;

            DB::commit() ;

            return response()->json([
                'message'=>'The operation was successful'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 500);
        }

    }


    public function report(Request $request ,$id){

        try {
            $validated = $request->validate([
                'reasons'=>'required|string|max:120'
            ]) ;
            $freelancer = Auth::user() ;

            if($request->routeIs('report.freelancer')){
                $reported = Freelancer::findOrFail($id) ;
                if($freelancer->id == $reported->id)
                    return response()->json([
                        'message'=>'You cannot report about yourself'
                    ], 403);
            }
            elseif($request->routeIs('report.job')){
                $reported = Job::findOrFail($id) ;
                if($freelancer->id == $reported->owner->id)
                    return response()->json([
                        'message'=>'You cannot submit a report about your own job'
                    ], 403);
            }

            DB::beginTransaction() ;

            $reported->reported()->create([
                'reporter'=>$freelancer->id ,
                'report_reason'=>$validated['reasons']
            ]) ;

            DB::commit() ;

            return response()->json([
                'message'=>'Report submitted successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 403);
        }




    }


    public function index()
    {
        //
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
    public function store(StoreFreelancerRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Freelancer $freelancer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Freelancer $freelancer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFreelancerRequest $request, Freelancer $freelancer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Freelancer $freelancer)
    {
        //
    }
}
