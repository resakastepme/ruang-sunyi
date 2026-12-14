<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman "Profil" (CV / portofolio singkat).
     */
    public function index()
    {
        return view('profile.index');
    }
}
