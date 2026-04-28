@extends('layouts.app')

@section('title', 'Explore Notes - NoteNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="exploreApp()">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Explore Public Notes</h1>
        <p class="text-gray-600">Discover notes shared by the community</p>
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div class="relative w-full max-w-lg">
            <input
                type="text"
                x-model="search"
                @input.debounce.300ms="fetchNotes()"
                placeholder="Search public notes..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
            >
            <div x-show="loading" class="absolute right-3 top-2.5 text-gray-400">
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('public.notes') }}" class="text-sm {{ request()->routeIs('public.notes') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-200' }} px-4 py-2 rounded-lg hover:bg-indigo-700 hover:text-white transition">Latest</a>
            <a href="{{ route('public.trending') }}" class="text-sm {{ request()->routeIs('public.trending') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-200' }} px-4 py-2 rounded-lg hover:bg-indigo-700 hover:text-white transition">Trending</a>
        </div>
    </div>

    @if($tags->count())
        <div class="flex flex-wrap gap-2 mb-8">
            <span class="text-sm text-gray-500">Filter by tag:</span>
            @foreach($tags as $tag)
                <button
                    @click="setTag('{{ $tag->slug }}')"
                    class="text-xs bg-white border border-gray-200 text-gray-700 px-2.5 py-1 rounded hover:border-indigo-300 hover:text-indigo-600 transition"
                    :class="{ 'bg-indigo-50 border-indigo-300 text-indigo-700': activeTag === '{{ $tag->slug }}' }"
                >
                    {{ $tag->name }}
                </button>
            @endforeach
            <button @click="setTag('')" class="text-xs text-gray-500 hover:text-gray-700 px-2 py-1">Clear</button>
        </div>
    @endif

    <div id="notes-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @include('notes._grid', ['notes' => $notes])
    </div>

    <div class="mt-6" id="pagination-links">
        {{ $notes->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
function exploreApp() {
    return {
        search: '{{ request('search') }}',
        activeTag: '{{ request('tag') }}',
        loading: false,
        fetchNotes() {
            this.loading = true;
            const params = new URLSearchParams();
            if (this.search) params.append('search', this.search);
            if (this.activeTag) params.append('tag', this.activeTag);
            params.append('partial', '1');

            fetch(`{{ route('public.notes') }}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('notes-grid').innerHTML = data.html;
                const pag = document.getElementById('pagination-links');
                if (pag) pag.style.display = data.next_page_url ? 'block' : 'none';
            })
            .finally(() => this.loading = false);
        },
        setTag(tag) {
            this.activeTag = tag;
            this.fetchNotes();
        }
    }
}
</script>
@endpush
