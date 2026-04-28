<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Tag;
use App\Services\AnalyticsService;
use App\Services\NoteService;
use Illuminate\Http\Request;

class PublicNoteController extends Controller
{
    public function __construct(
        private NoteService $noteService,
        private AnalyticsService $analyticsService
    ) {
    }

    public function index(Request $request)
    {
        $notes = $this->noteService->getPublicNotes(
            $request->search,
            $request->tag,
            12
        );

        $tags = Tag::whereHas('notes', function ($q) {
            $q->where('is_public', true);
        })->limit(20)->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('notes._grid', compact('notes'))->render(),
                'next_page_url' => $notes->nextPageUrl(),
            ]);
        }

        return view('notes.public-index', compact('notes', 'tags'));
    }

    public function show(Request $request, Note $note)
    {
        if (! $note->is_public) {
            abort(404);
        }

        $note->load(['user', 'tags']);
        $note->loadCount(['likes', 'views']);

        $this->analyticsService->recordView($note, $request);

        $bodyHtml = $this->noteService->renderMarkdown($note->body);

        $note->user->loadCount(['followers', 'following']);

        return view('notes.show', compact('note', 'bodyHtml'));
    }

    public function trending(Request $request)
    {
        $notes = $this->analyticsService->getTrendingNotes(12);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('notes._grid', compact('notes'))->render(),
            ]);
        }

        return view('notes.trending', compact('notes'));
    }
}
