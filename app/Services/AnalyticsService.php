<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteView;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getDashboardStats(User $user): array
    {
        return Cache::remember("dashboard.stats.{$user->id}", 120, function () use ($user) {
            $totalNotes = $user->notes()->count();
            $publicNotes = $user->notes()->where('is_public', true)->count();

            $totalLikes = DB::table('likes')
                ->whereIn('note_id', function ($query) use ($user) {
                    $query->select('id')->from('notes')->where('user_id', $user->id);
                })
                ->count();

            $totalViews = DB::table('note_views')
                ->whereIn('note_id', function ($query) use ($user) {
                    $query->select('id')->from('notes')->where('user_id', $user->id);
                })
                ->count();

            return compact('totalNotes', 'publicNotes', 'totalLikes', 'totalViews');
        });
    }

    public function recordView(Note $note, Request $request): void
    {
        $userId = auth()->id();
        $ip = $request->ip();
        $since = now()->subDay();

        $exists = NoteView::when($userId, function ($q) use ($userId, $note, $since) {
                $q->where('note_id', $note->id)
                  ->where('user_id', $userId)
                  ->where('viewed_at', '>=', $since);
            }, function ($q) use ($ip, $note, $since) {
                $q->where('note_id', $note->id)
                  ->where('ip_address', $ip)
                  ->whereNull('user_id')
                  ->where('viewed_at', '>=', $since);
            })
            ->exists();

        if ($exists) {
            return;
        }

        $note->views()->create([
            'user_id' => $userId,
            'ip_address' => $ip,
            'user_agent' => $request->userAgent(),
            'viewed_at' => now(),
        ]);

        Cache::forget("note.{$note->slug}");
    }

    public function getTrendingNotes(int $limit = 10): LengthAwarePaginator
    {
        $cacheKey = 'trending.notes.' . $limit;

        return Cache::remember($cacheKey, 300, function () use ($limit) {
            return Note::with(['user', 'tags'])
                ->where('is_public', true)
                ->whereHas('views', function ($q) {
                    $q->where('viewed_at', '>=', now()->subDay());
                })
                ->withCount(['views' => function ($q) {
                    $q->where('viewed_at', '>=', now()->subDay());
                }])
                ->orderByDesc('views_count')
                ->paginate($limit);
        });
    }
}
