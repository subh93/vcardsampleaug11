<?php

use App\Http\Controllers\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix('register')->group(function () {
    Route::post('user-register',[Api\OnBoardingController::class, 'register']);
    
    //Public Apis
    Route::post('signup',[Api\OnBoardingController::class, 'signup']);
    Route::get('mobile-otp',[Api\OnBoardingController::class, 'mobileotp']);
    Route::get('email-otp',[Api\OnBoardingController::class, 'emailotp']);
    Route::post('mobile-otp-verify',[Api\OnBoardingController::class, 'verifyMobileOtp']);
    Route::post('email-otp-verify',[Api\OnBoardingController::class, 'verifyEmailOtp']);
    Route::post('login',[Api\OnBoardingController::class, 'login']);
    Route::post('login-using-otp',[Api\OnBoardingController::class, 'loginwithotp']);
    Route::post('login-using-otp-verify',[Api\OnBoardingController::class, 'verifyloginwithotp']);
   
    Route::get('forgot-mobile-otp',[Api\OnBoardingController::class, 'forgotMobile']);
    Route::get('forgot-email-otp',[Api\OnBoardingController::class, 'forgotEmail']);
    Route::post('forgot-mobile-otp-verify',[Api\OnBoardingController::class, 'forgotMobileOtp']);
    Route::post('forgot-email-otp-verify',[Api\OnBoardingController::class, 'forgotEmailOtp']);
    Route::post('username-otp',[Api\OnBoardingController::class, 'usernameotp']);
    
    //After Token Apis
    Route::group(['middleware'=>'auth:api'], function(){
        Route::get('get-profile',[Api\ProfileController::class, 'getProfile']);
        Route::post('update-profile',[Api\ProfileController::class, 'updateProfile']);
        Route::get('change-mobile-otp',[Api\ProfileController::class, 'changeMobOtp']);
        Route::post('change-mobile-otp-verify',[Api\ProfileController::class, 'VerifyChangeMobOtp']);
        Route::get('change-email-otp',[Api\ProfileController::class, 'changeEmailOtp']);
        Route::post('change-email-otp-verify',[Api\ProfileController::class, 'VerifyChangeEmailOtp']);

        //close my account
        Route::post('close-account',[Api\ProfileController::class, 'closeAccount']);
    });

});

Route::prefix('v1')->group(function () {
    Route::get('vcard/gallery',[Api\VcardController::class, 'gallery']);
    Route::get('vcard/home',[Api\VcardController::class, 'home']);
    Route::get('vcard/client',[Api\VcardController::class, 'client']);
    Route::get('vcard/document',[Api\VcardController::class, 'document']);
    Route::get('vcard/about',[Api\VcardController::class, 'about']);
    Route::get('vcard/setting',[Api\VcardController::class, 'setting']);
    Route::get('vcard/desigination',[Api\VcardController::class, 'desigination']);
    Route::get('vcard/menu',[Api\VcardController::class, 'menu']);
    Route::get('vcard/company',[Api\VcardController::class, 'company']);
    Route::post('vcard/enquiry',[Api\VcardController::class, 'enquiry']);
});
