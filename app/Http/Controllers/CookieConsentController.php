<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CookieConsent;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie; // <-- Add this line

class CookieConsentController extends Controller
{
    public function store(Request $request)
    {
        $visitorId = $request->cookie('visitor_id') ?? Str::uuid()->toString();
        Cookie::queue(cookie()->make('visitor_id', $visitorId, 60*24*365, '/'));

        $preferences = $request->input('preferences', []);
        $consent = array_sum($preferences) > 0;

        CookieConsent::updateOrCreate(
            ['visitor_id' => $visitorId],
            ['consent' => $consent, 'preferences' => $preferences]
        );

        Cookie::queue(cookie()->make('consent', $consent ? 'true' : 'false', 60*24*365, '/'));

        return response()->json(['success' => true]);
    }
}
