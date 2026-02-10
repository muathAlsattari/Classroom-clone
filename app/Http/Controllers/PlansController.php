<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlansController extends Controller
{
   public function index(){

    $plans = Plan::all();
    // dd($plans);
    return view('plans',compact('plans'));
   }
}
