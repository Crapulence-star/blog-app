<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index()
    {
        $comments = auth()->user()->comments()->with('post')->latest()->get();
        return view('user_profile.index', compact('comments'));
    }
}