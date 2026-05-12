<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(): View
    {
        return view('driver.deliveries.index');
    }

    public function show(int $id): View
    {
        return view('driver.deliveries.show', compact('id'));
    }
}
