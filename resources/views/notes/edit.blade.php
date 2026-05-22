<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Edit Catatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-900/50 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-2xl border border-gray-800">
                <div class="p-6 text-gray-100">
                    <form action="{{ route('notes.update', $note) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label for="title" class="block font-medium text-sm text-gray-300">Judul Catatan</label>
                            <input id="title" class="block mt-1 w-full rounded-md bg-gray-800 border-gray-700 text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="text" name="title" value="{{ old('title', $note->title) }}" required autofocus autocomplete="off" />
                            @error('title')
                                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="content" class="block font-medium text-sm text-gray-300">Isi Catatan</label>
                            <textarea id="content" name="content" rows="10" class="block mt-1 w-full rounded-md bg-gray-800 border-gray-700 text-white focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('content', $note->content) }}</textarea>
                            @error('content')
                                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-800">
                            <a href="{{ route('notes.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Batal</a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-full font-semibold text-sm text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-900 transition ease-in-out duration-150">
                                Perbarui Catatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
