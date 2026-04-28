@extends('layouts.app')

@section('title', 'Trending Notes - NoteNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="exploreApp()">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Trending Notes</h1>
        <p class="text-gray-600">Most viewed notes in the last 24 hours</p>
    </div>

    <div class="flex gap-2 mb-6">
        <a href="{{ route('public.notes') }}" class="text-sm {{ request()->routeIs('public.notes') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-200' }} px-4 py-2 rounded-lg hover:bg-indigo-700 hover:text-white transition">Latest</a>
        <a href="{{ route('public.trending') }}" class="text-sm {{ request()->routeIs('public.trending') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-200' }} px-4 py-2 rounded-lg hover:bg-indigo-700 hover:text-white transition">Trending</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @include('notes._grid', ['notes' => $notes])
    </div>

    <div class="mt-6">
        {{ $notes->links() }}
    </div>
</div>
@endsection
