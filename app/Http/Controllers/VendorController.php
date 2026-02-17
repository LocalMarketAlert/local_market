<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = User::where('type', 'vendor')->get();
        return view('users.vendors', compact('vendors'));
    }
}
