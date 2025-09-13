<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginCompanyRequest;
use App\Http\Requests\RegisterCompanyRequest;
use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Code;
use App\Models\Wallet;
use App\Traits\VerificationTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class CompanyController extends Controller
{
    use VerificationTrait ;

    public function register(RegisterCompanyRequest $request){
        try {
            $validated = $request->validated() ;

            DB::beginTransaction() ;

            $validated['password'] = Hash::make($validated['password']) ;
            $company = Company::create($validated) ;

            Wallet::create([
                'owner_id'=>$company->id ,
                'owner_type'=>Company::class
            ]) ;

            $token = $company->createToken('company')->plainTextToken ;
            $code = $this->sendCode($company) ;

            DB::commit() ;
            return response()->json([
                'company'=>$company ,
                'token'=>$token ,
                'code'=>$code
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 403);

        }
    }



    public function checkcode(Request $request){

        try {

            $company = Auth::user() ;

            if(isset($company->verified_at))
                return response()->json([
                    'message' => 'you are already verified'
                ]);

            $validated = $request->validate([
                'code'=>'required|string|digits:6|exists:codes,code'
            ]) ;

            DB::beginTransaction() ;

            $code = Code::where('email',$company->email)->where('code',$validated['code'])->first() ;

            if(!isset($code)){
                return response()->json([
                    'message'=>'invalid code'
                ], 404);
            }


            if(now() > $code->created_at->addHour()){
                $code->delete();
                return response()->json([
                    'message' => 'the code is outdated'
                ]);
            }
            $company->verified_at = now() ;
            $company->save() ;
            $code->delete() ;
            DB::commit() ;

            return response()->json([
                'message'=>'your email is verified'
            ], 200);


        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 500);
        }
    }


    public function login(LoginCompanyRequest $request){
        try {
            $validated = $request->validated() ;
            $company = Company::where('email',$validated['email'])->first() ;
            if(!Hash::check($validated['password'] ,$company->password)){
                return response()->json([
                    'message'=>'wrong password'
                ], 404);
            }

            $token = $company->createToken('company')->plainTextToken ;

            return response()->json([
                'Name'=>$company->name ,
                'Token'=>$token
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request){
        try {

            $token = $request->bearerToken() ;
            PersonalAccessToken::findToken($token)->delete() ; //قمت بحذف ال token الحالي فقط من أجل ألا نخرج المستخدم من كل شيء

            return response()->json([
                'message'=>'Successfully logged out'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message'=>$e->getMessage()
            ], 500);
        }
    }

    public function follow($company_id){

        try {

            $company = Company::findOrFail($company_id) ;
            $freelancer = Auth::user() ;

            if($freelancer->followedCompanies()->where('company_id',$company->id)->exists()){
                return response()->json([
                    'message'=>'You do follow this company'
                ], 404);
            }
            DB::beginTransaction() ;
            $freelancer->followedCompanies()->syncWithoutDetaching([$company->id]) ;
            $company->increment('followers') ;
            DB::commit() ;
            return response()->json([
                'message'=>'Company followed successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 200);
        }

    }

    public function unfollow($company_id){
        try {

            $company = Company::findOrFail($company_id) ;
            $freelancer = Auth::user() ;
            if(!$freelancer->followedCompanies()->where('company_id',$company->id)->exists()){
                return response()->json([
                    'message'=>'You do not follow this company'
                ], 404);
            }
            DB::beginTransaction() ;
            $freelancer->followedCompanies()->detach([$company->id]) ;
            $company->decrement('followers') ;
            DB::commit() ;
            return response()->json([
                'message'=>'Company unfollowed successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack() ;
            return response()->json([
                'message'=>$e->getMessage()
            ], 200);
        }
    }

    /**
     * Display a listing of the resource.
     */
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
    public function store(StoreCompanyRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
    }
}
