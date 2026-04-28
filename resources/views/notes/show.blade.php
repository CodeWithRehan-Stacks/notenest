@extends('layouts.app')

@section('title', $note->title . ' - NoteNest')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-10">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $note->title }}</h1>
                <div class="flex items-center gap-3 text-sm text-gray-500">
                    <a href="{{ route('public.notes', ['search' => $note->user->name]) }}" class="font-medium text-indigo-600 hover:text-indigo-500">{{ $note->user->name }}</a>
                    <span>&middot;</span>
                    <span>{{ $note->created_at->format('M d, Y') }}</span>
                    <span>&middot;</span>
                    <span>{{ $note->views_count }} views</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @auth
                    @if(Auth::id() !== $note->user_id)
                        @if(Auth::user()->isFollowing($note->user))
                            <form method="POST" action="{{ route('follow.destroy', $note->user) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-gray-100 text-gray-700 px-3 py-1.5 rounded hover:bg-gray-200 transition">Following</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('follow.store', $note->user) }}">
                                @csrf
                                <button type="submit" class="text-xs bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700 transition">Follow</button>
                            </form>
                        @endif
                    @endif
                @endauth
                <button onclick="copyLink()" class="text-xs bg-gray-100 text-gray-700 px-3 py-1.5 rounded hover:bg-gray-200 transition">Copy link</button>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 mb-2">
            @foreach($note->tags as $tag)
                <a href="{{ route('public.notes', ['tag' => $tag->slug]) }}" class="text-xs bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded hover:bg-indigo-100 transition">{{ $tag->name }}</a>
            @endforeach
        </div>

        <div class="flex items-center gap-4 text-xs text-gray-500 mb-6">
            <span>{{ $note->user->followers_count }} followers</span>
            <span>{{ $note->user->following_count }} following</span>
        </div>

        <div class="markdown-body prose max-w-none mb-8">
            {!! $bodyHtml !!}
        </div>

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            @auth
                @if($note->isLikedBy(Auth::user()))
                    <form method="POST" action="{{ route('likes.destroy', $note) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center gap-2 text-pink-600 font-medium hover:text-pink-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                            </svg>
                            Liked ({{ $note->likes_count }})
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('likes.store', $note) }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 text-gray-500 font-medium hover:text-pink-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            Like ({{ $note->likes_count }})
                        </button>
                    </form>
                @endif
            @else
                <div class="flex items-center gap-2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    {{ $note->likes_count }} likes
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        alert('Link copied to clipboard!');
    });
}
</script>
@endpush
