<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriberController extends Controller
{
    public function profile()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('subscriber.profile', compact('user'));
    }

    public function terminateAccount(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $user->delete(); // safely delete the subscriber
        Auth::logout();

        return redirect('/')->with('status', 'Your account termination request has been processed.');
    }
}
