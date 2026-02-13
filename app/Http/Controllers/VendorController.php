<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = User::where('type', 'vendor')->with(['products.prices', 'products.category'])->get();
        return view('users.vendors', compact('vendors'));
    }
}
