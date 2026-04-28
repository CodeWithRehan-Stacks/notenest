@extends('layouts.app')

@section('title', 'My Notes - NoteNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Notes</h1>
            <p class="text-gray-600">Manage your personal notes</p>
        </div>
        <a href="{{ route('notes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Create Note</a>
    </div>

    <form method="GET" action="{{ route('notes.index') }}" class="mb-6">
        <div class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search notes..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
            <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition">Search</button>
            @if(request('search'))
                <a href="{{ route('notes.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Clear</a>
            @endif
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($notes as $note)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 flex flex-col">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="text-lg font-semibold text-gray-900 line-clamp-1">{{ $note->title }}</h3>
                    @if($note->is_public)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Public</span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Private</span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-1">{{ Str::limit(strip_tags($note->body), 160) }}</p>
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($note->tags as $tag)
                        <span class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded">{{ $tag->name }}</span>
                    @endforeach
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-4 text-xs text-gray-500">
                        <span>{{ $note->created_at->format('M d, Y') }}</span>
                        <span>{{ $note->likes_count ?? 0 }} likes</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('notes.toggle-public', $note) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">{{ $note->is_public ? 'Make Private' : 'Make Public' }}</button>
                        </form>
                        <a href="{{ route('notes.edit', $note) }}" class="text-xs font-medium text-gray-600 hover:text-gray-900">Edit</a>
                        <form method="POST" action="{{ route('notes.destroy', $note) }}" class="inline" onsubmit="return confirm('Delete this note?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-gray-500">
                <p>No notes found. <a href="{{ route('notes.create') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">Create one</a>.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $notes->links() }}
    </div>
</div>
@endsection
