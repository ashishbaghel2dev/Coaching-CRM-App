<?php

namespace App\Http\Controllers\Admin; // Note the updated namespace

use Illuminate\Http\Request;

class DashboardController
{
    public function index()
    {
        return view('Admin.dashboard');
    }

}
