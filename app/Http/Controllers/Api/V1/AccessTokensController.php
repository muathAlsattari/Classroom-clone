<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

use function PHPUnit\Framework\returnValueMap;

class AccessTokensController extends Controller
{
    public function store(Request $request){
        
        $request->validate([
            'email'=>['required','email'],
            'password'=>['required'],
            'device_name'=>['sometimes','required'],
            'abilities'=>['array'],
        ]);
        $user=User::whereEmail($request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            // السمح لمستخدم واحد فقط في تسجيل الدخول يمكن حذف هذا السطر للسماح بتسجيل الدخول من عدة اجهزة
           //$user->tokens()->delete();
            
            $name=$request->post('device_name',$request->userAgent());
            $abilities=$request->post('abilities',['*']);
            $token= $user->createToken($name,$abilities,now()->addDays(30));

            return Response::json([
                'token'=> $token->plainTextToken,
                'user'=> $user
            ],201);
        }
        return Response::json([
                'message'=> __('Invalid credentials'),
                 
            ],401);
    } 
    
    public function destroy($id=null){

        $user= Auth::guard('sanctum')->user();
       
        if ($id) {
             //لحذف tokenالحالي للمستخدم
            //$user->currentAccessToken()->delete(); 
            $user->tokens()->findOrFail($id)->delete();
        } else {
           $user->tokens()->delete();
        }
        return Response::json([
            'message'=> __('Delete Token sucssess'),
                 
            ],200);
                
    }
}
