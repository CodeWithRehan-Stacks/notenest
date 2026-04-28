@extends('layouts.app')

@section('title', 'Edit Note - NoteNest')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="noteEditor()">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Note</h1>
        <p class="text-gray-600">Update your note</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form method="POST" action="{{ route('notes.update', $note) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $note->title) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="body" class="block text-sm font-medium text-gray-700">Body (Markdown supported)</label>
                    <div class="flex bg-gray-100 rounded-lg p-0.5">
                        <button type="button" @click="mode = 'edit'" :class="mode === 'edit' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'" class="px-3 py-1 text-xs font-medium rounded-md transition">Write</button>
                        <button type="button" @click="preview()" :class="mode === 'preview' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'" class="px-3 py-1 text-xs font-medium rounded-md transition">Preview</button>
                    </div>
                </div>

                <textarea
                    x-show="mode === 'edit'"
                    id="body"
                    name="body"
                    x-model="body"
                    rows="12"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition font-mono text-sm"
                >{{ old('body', $note->body) }}</textarea>

                <div
                    x-show="mode === 'preview'"
                    x-html="previewHtml"
                    class="w-full min-h-[24rem] px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 markdown-body prose max-w-none overflow-auto"
                    style="display: none;"
                ></div>

                <div x-show="loading" class="mt-2 text-xs text-gray-500">Loading preview...</div>

                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">Tags (comma separated)</label>
                <input id="tags" name="tags" type="text"
                    value="{{ old('tags', $note->tags->pluck('name')->implode(', ')) }}"
                    placeholder="e.g. laravel, tips, tutorial"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                @error('tags')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <input id="is_public" name="is_public" type="checkbox" value="1" {{ old('is_public', $note->is_public) ? 'checked' : '' }}
                    class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <label for="is_public" class="text-sm text-gray-700">Make this note public</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-medium hover:bg-indigo-700 transition">Update Note</button>
                <a href="{{ route('notes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function noteEditor() {
    return {
        mode: 'edit',
        body: '{{ old('body', addslashes($note->body)) }}',
        previewHtml: '',
        loading: false,
        preview() {
            this.mode = 'preview';
            this.loading = true;
            fetch('{{ route('notes.preview') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ body: this.body })
            })
            .then(r => r.json())
            .then(data => {
                this.previewHtml = data.html;
            })
            .finally(() => this.loading = false);
        }
    }
}
</script>
@endpush
