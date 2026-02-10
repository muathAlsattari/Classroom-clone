<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionsController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'plan_id'=>'required|exists:plans,id',
            'period'=>['required', 'int', 'min:1'],

        ]);

        $plan= Plan::findOrFail( $request->post('plan_id'));

        // dd($plan->id);
          $months= $request->post('period');
       Subscription::create([
        'user_id'=> auth()->id(),
        'plan_id'=> $plan->id,
        'price'=> $plan->price * $months,
        'expire_at'=> now()->addMonths($months),

       ]);
    }
}
