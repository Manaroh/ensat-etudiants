<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function myNotes(Request $request)
    {
        $notes = Note::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('notes.my', compact('notes'));
    }
}
