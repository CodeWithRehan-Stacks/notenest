<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use App\Services\NoteService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private AnalyticsService $analyticsService,
        private NoteService $noteService
    ) {
    }

    public function index()
    {
        $notes = $this->noteService->getUserNotes(Auth::user(), null, 10);
        $stats = $this->analyticsService->getDashboardStats(Auth::user());

        return view('dashboard', array_merge(compact('notes'), $stats));
    }
}
