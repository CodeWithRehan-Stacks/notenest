<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(Note $note)
    {
        Auth::user()->likes()->firstOrCreate(['note_id' => $note->id]);

        return back()->with('success', 'Note liked.');
    }

    public function destroy(Note $note)
    {
        Auth::user()->likes()->where('note_id', $note->id)->delete();

        return back()->with('success', 'Note unliked.');
    }
}
