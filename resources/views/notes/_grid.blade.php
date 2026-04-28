@forelse($notes as $note)
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 flex flex-col">
        <div class="flex items-start justify-between mb-3">
            <h3 class="text-lg font-semibold text-gray-900 line-clamp-1">
                <a href="{{ route('public.note.show', $note->slug) }}" class="hover:text-indigo-600 transition">{{ $note->title }}</a>
            </h3>
        </div>
        <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-1">{{ Str::limit(strip_tags($note->body), 160) }}</p>
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach($note->tags as $tag)
                <a href="{{ route('public.notes', ['tag' => $tag->slug]) }}" class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded hover:bg-indigo-100 transition">{{ $tag->name }}</a>
            @endforeach
        </div>
        <div class="flex items-center justify-between pt-4 border-t border-gray-100 text-xs text-gray-500">
            <span>By <a href="{{ route('public.notes', ['search' => $note->user->name]) }}" class="text-indigo-600 hover:text-indigo-500">{{ $note->user->name }}</a></span>
            <div class="flex items-center gap-3">
                <span>{{ $note->likes_count ?? 0 }} likes</span>
                <span>{{ $note->views_count ?? 0 }} views</span>
            </div>
        </div>
    </div>
@empty
    <div class="col-span-full text-center py-16 text-gray-500">
        <p>No notes found.</p>
    </div>
@endforelse
