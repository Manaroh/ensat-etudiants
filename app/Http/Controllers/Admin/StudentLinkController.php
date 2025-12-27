<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentLinkController extends Controller
{
    public function create()
    {
        // ✅ récupérer فقط الطلاب المسجلين (users role=student) ولا يوجد لديهم fiche student بعد
        $users = User::where('role', User::ROLE_STUDENT)
            ->whereDoesntHave('student')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.link-student', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required','exists:users,id'],
            'apogee' => ['required','string','max:50','unique:students,apogee'],
            'nom' => ['required','string','max:100'],
            'prenom' => ['required','string','max:100'],
            'email' => ['required','email','max:150'],
            'telephone' => ['nullable','string','max:30'],
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Compte étudiant associé avec succès.');
    }
}
