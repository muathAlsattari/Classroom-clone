<?php

use App\Http\Controllers\Api\V1\AccessTokensController;
use App\Http\Controllers\Api\V1\ClassroomsApiController;
use App\Http\Controllers\Api\V1\ClassworksApiController;
use App\Http\Controllers\Api\V1\SubmissionsApiController;
use App\Http\Controllers\Api\V1\CommentsApiController;
use App\Http\Controllers\Api\V1\UsersApiController;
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

// Auth endpoints
Route::middleware('guest:sanctum')->group(function(){
    Route::post('auth/access-tokens',[AccessTokensController::class,'store']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::delete('auth/access-tokens/{id?}',[AccessTokensController::class,'destroy']);
});

// API v1 routes
Route::prefix('v1')->middleware('auth:sanctum')->group(function(){
    
    // User endpoints
    Route::prefix('users')->controller(UsersApiController::class)->group(function(){
        Route::get('profile', 'profile');
        Route::put('profile', 'updateProfile');
        Route::get('classrooms', 'classrooms');
        Route::get('classworks', 'classworks');
        Route::get('submissions', 'submissions');
        Route::get('search', 'search');
    });
    
    // Classroom endpoints
    Route::apiResource('classrooms', ClassroomsApiController::class);
    Route::delete('classrooms/{classroom}/users', [ClassroomsApiController::class, 'removeUser']);
    Route::get('classrooms/{classroom}/members', [ClassroomsApiController::class, 'getMembers']);
    
    // Classwork endpoints
    Route::apiResource('classrooms.classworks', ClassworksApiController::class);
    Route::get('classrooms/{classroom}/classworks/{classwork}/submissions', [ClassworksApiController::class, 'getSubmissions']);
    
    // Submission endpoints
    Route::apiResource('submissions', SubmissionsApiController::class);
    
    // Comment endpoints
    Route::apiResource('comments', CommentsApiController::class, ['only' => ['store', 'update', 'destroy']]);
});





