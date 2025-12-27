<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin : page dashboard admin
        if ($user->isAdmin()) {
            return view('dashboard-admin');
        }

        // Student : infos + notes
        $student = $user->student;                 // fiche étudiant liée
        $notes = $user->notes()->latest()->get();  // ses notes uniquement

        return view('dashboard-student', compact('user', 'student', 'notes'));
    }
}
