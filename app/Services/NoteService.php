<?php

namespace App\Services;

use App\Models\Note;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class NoteService
{
    public function __construct(private MarkdownService $markdown) {}

    public function create(array $data, User $user): Note
    {
        $note = $user->notes()->create([
            'title' => $data['title'],
            'body' => $data['body'],
            'is_public' => $data['is_public'] ?? false,
            'slug' => $this->buildSlug($data['title']),
        ]);

        $this->syncTags($note, $data['tags'] ?? null);
        $this->clearUserCache($user->id);

        return $note->load('tags');
    }

    public function update(Note $note, array $data): Note
    {
        $note->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'is_public' => $data['is_public'] ?? false,
        ]);

        $this->syncTags($note, $data['tags'] ?? null);
        $this->clearNoteCache($note);
        $this->clearUserCache($note->user_id);

        return $note->load('tags');
    }

    public function delete(Note $note): void
    {
        $this->clearNoteCache($note);
        $this->clearUserCache($note->user_id);
        $note->delete();
    }

    public function togglePublic(Note $note): Note
    {
        $note->update(['is_public' => ! $note->is_public]);
        $this->clearNoteCache($note);
        $this->clearUserCache($note->user_id);

        return $note;
    }

    public function getUserNotes(User $user, ?string $search, int $perPage = 12): LengthAwarePaginator
    {
        $cacheKey = "user.{$user->id}.notes." . md5($search . $perPage . request('page', 1));

        return Cache::remember($cacheKey, 60, function () use ($user, $search, $perPage) {
            $query = $user->notes()->with('tags')->latest();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            }

            return $query->paginate($perPage)->withQueryString();
        });
    }

    public function findBySlug(string $slug): ?Note
    {
        return Cache::remember("note.{$slug}", 300, function () use ($slug) {
            return Note::with(['user', 'tags'])
                ->where('slug', $slug)
                ->first();
        });
    }

    public function renderMarkdown(string $body): string
    {
        return $this->markdown->safe($body);
    }

    public function syncTags(Note $note, ?string $tagsInput): void
    {
        if (is_null($tagsInput)) {
            $note->tags()->detach();
            return;
        }

        $tagNames = collect(explode(',', $tagsInput))
            ->map(fn($tag) => trim($tag))
            ->filter()
            ->unique()
            ->values();

        $tagIds = $tagNames->map(function ($name) {
            $slug = Str::slug($name);
            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
            return $tag->id;
        });

        $note->tags()->sync($tagIds);
    }

    private function buildSlug(string $title): string
    {
        return Str::slug($title) . '-' . uniqid();
    }

    private function clearNoteCache(Note $note): void
    {
        Cache::forget("note.{$note->slug}");
    }

    private function clearUserCache(int $userId): void
    {
        Cache::forget("user.{$userId}.notes.*");
        Cache::forget("dashboard.stats.{$userId}");
        Cache::forget("explore.*");
    }

    public function getPublicNotes(?string $search, ?string $tagSlug, int $perPage = 12): LengthAwarePaginator
    {
        $query = Note::with(['user', 'tags'])
            ->where('is_public', true)
            ->withCount(['likes', 'views'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($tagSlug) {
            $query->whereHas('tags', function ($q) use ($tagSlug) {
                $q->where('slug', $tagSlug);
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }
}
