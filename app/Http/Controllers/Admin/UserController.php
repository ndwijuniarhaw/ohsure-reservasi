<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->latest()->get();

        return view('admin.pengguna.index', compact('users'));
    }
}