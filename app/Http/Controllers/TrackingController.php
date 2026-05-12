<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TrackingController extends Controller
{
    public function show(string $trackingNumber): View
    {
        return view('tracking.index', [
            'tracking_number' => $trackingNumber,
        ]);
    }
}
