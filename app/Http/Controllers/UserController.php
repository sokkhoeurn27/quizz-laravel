<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('users');
    }

     public function show($id)
    {
        return 'User ID: ' . $id;
    }

     public function getusername($username, $email)
    {
        return 'The username is: ' . $username . ' and the email is: ' . $email;
    }
}