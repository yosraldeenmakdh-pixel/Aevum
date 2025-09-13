<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\JobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('freelancers')->group(function(){
    Route::controller(FreelancerController::class)->group(function(){
        Route::post('/register','register') ;
        Route::post('/login','login') ;
        Route::post('/forgotpassword','forgotpassword') ;
        Route::post('/check','check') ;
        Route::post('/resetpassword','resetpassword') ;

        Route::middleware(['auth:sanctum','IsFreelancer'])->group(function(){

            Route::post('/checkcode' ,'checkcode') ;
            Route::post('/createProfile' ,'createProfile') ;
            Route::post('/updateProfile' ,'updateProfile') ;
            Route::post('/applyToJob/{job_id}','applyToJob') ;
            Route::get('/myApplications','myApplications') ;
            Route::post('rate/{freelancer_id}','rateFreelancer') ;
            Route::post('report/{id}','report')->name('report.freelancer') ;
        }) ;
    }) ;

    Route::prefix('jobs')->middleware(['auth:sanctum','IsFreelancer'])->group(function(){

        Route::controller(JobController::class)->group(function(){

            Route::get('/index','index') ;
            Route::post('/store','store') ;
            Route::get('/{job_id}','show') ;

            Route::get('{job_id}/applications' ,'jobApplications')->middleware('IsOwner');
            Route::post('/{job_id}/applications/acceptApplicants' ,'acceptApplicants')->middleware('IsOwner');

            Route::controller(FreelancerController::class)->group(function(){

                Route::post('report/{id}','report')->name('report.job') ;
            }) ;


        }) ;

    }) ;

}) ;


Route::prefix('companies')->group(function(){
    Route::controller(CompanyController::class)->group(function(){
        Route::post('/register' ,'register') ;
        Route::post('/login','login') ;

        Route::middleware(['auth:sanctum','IsCompany'])->group(function(){

            Route::post('/checkcode' ,'checkcode') ;
            Route::post('/logout','logout') ;

        }) ;

        Route::middleware(['auth:sanctum','IsFreelancer'])->group(function(){
            Route::post('/follow/{company_id}','follow') ;
            Route::post('/unfollow/{company_id}','unfollow') ;
        }) ;
    }) ;
}) ;
