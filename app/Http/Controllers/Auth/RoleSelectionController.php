<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleSelectionController extends Controller
{
    /**
     * Show the role selection page.
     */
    public function show()
    {
        return view('auth.role-selection');
    }
}