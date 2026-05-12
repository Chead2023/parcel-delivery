<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ParcelController extends Controller
{
    public function index(): View
    {
        return view('customer.parcels.index');
    }

    public function create(): View
    {
        return view('customer.parcels.create');
    }

    public function show(int $id): View
    {
        return view('customer.parcels.show', compact('id'));
    }
}
