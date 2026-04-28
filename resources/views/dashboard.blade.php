@extends('layouts.app')

@section('title', 'Dashboard - NoteNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600">Overview of your notes and activity</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-sm text-gray-500">Total Notes</div>
            <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $totalNotes }}</div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-sm text-gray-500">Public Notes</div>
            <div class="text-3xl font-bold text-green-600 mt-1">{{ $publicNotes }}</div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-sm text-gray-500">Total Likes</div>
            <div class="text-3xl font-bold text-pink-600 mt-1">{{ $totalLikes }}</div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-sm text-gray-500">Total Views</div>
            <div class="text-3xl font-bold text-blue-600 mt-1">{{ $totalViews }}</div>
        </div>
    </div>

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Recent Notes</h2>
        <a href="{{ route('notes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Create Note</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if($notes->count())
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-700">Title</th>
                        <th class="px-6 py-3 font-medium text-gray-700">Visibility</th>
                        <th class="px-6 py-3 font-medium text-gray-700">Likes</th>
                        <th class="px-6 py-3 font-medium text-gray-700">Views</th>
                        <th class="px-6 py-3 font-medium text-gray-700">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($notes as $note)
                        <tr>
                            <td class="px-6 py-3">
                                <a href="{{ route('notes.edit', $note) }}" class="font-medium text-indigo-600 hover:text-indigo-500">{{ $note->title }}</a>
                            </td>
                            <td class="px-6 py-3">
                                @if($note->is_public)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Public</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Private</span>
                                @endif
                            </td>
                            <td class="px-6 py-3">{{ $note->likes_count }}</td>
                            <td class="px-6 py-3">{{ $note->views_count }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $note->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $notes->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center text-gray-500">
                <p>No notes yet. <a href="{{ route('notes.create') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">Create your first note</a>.</p>
            </div>
        @endif
    </div>
</div>
@endsection
