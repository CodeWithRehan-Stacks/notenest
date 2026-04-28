<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use App\Services\NoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function __construct(private NoteService $noteService)
    {
    }

    public function index(Request $request)
    {
        $notes = $this->noteService->getUserNotes(
            Auth::user(),
            $request->search,
            12
        );

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(NoteRequest $request)
    {
        $note = $this->noteService->create($request->validated(), Auth::user());

        return redirect()->route('notes.index')->with('success', 'Note created successfully.');
    }

    public function edit(Note $note)
    {
        $this->authorize('update', $note);

        return view('notes.edit', compact('note'));
    }

    public function update(NoteRequest $request, Note $note)
    {
        $this->authorize('update', $note);

        $this->noteService->update($note, $request->validated());

        return redirect()->route('notes.index')->with('success', 'Note updated successfully.');
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $this->noteService->delete($note);

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }

    public function togglePublic(Note $note)
    {
        $this->authorize('update', $note);

        $this->noteService->togglePublic($note);

        return back()->with('success', 'Note visibility updated.');
    }

    public function preview(Request $request)
    {
        $html = $this->noteService->renderMarkdown($request->input('body', ''));

        return response()->json(['html' => $html]);
    }
}
