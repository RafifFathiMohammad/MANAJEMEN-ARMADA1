<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // Grab all users from the 1user table
        $users = User::all();

        // Pass them to the "admin" view
        return view('admin', compact('users'));
    }
}

