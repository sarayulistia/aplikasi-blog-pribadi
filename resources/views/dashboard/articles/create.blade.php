<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tulis Artikel Baru') }}
        </h2>
    </x-slot>

    <!-- Quill.js CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-lg font-bold">Buat Artikel Baru</h3>
                        <a href="{{ route('articles.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">
                            &larr; Kembali
                        </a>
                    </div>

                    @if($categories->isEmpty())
                        <div class="text-center py-8 bg-yellow-50 dark:bg-yellow-950/20 border border-yellow-200 dark:border-yellow-900/50 rounded-lg text-yellow-800 dark:text-yellow-400 p-6">
                            <p class="font-semibold mb-3">Anda belum memiliki kategori artikel!</p>
                            <p class="text-sm mb-4">Anda harus membuat minimal satu kategori terlebih dahulu sebelum dapat menulis artikel.</p>
                            <a href="{{ route('categories.index') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-xs font-bold uppercase tracking-widest rounded shadow">
                                Buat Kategori Sekarang
                            </a>
                        </div>
                    @else
                        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" id="article-form">
                            @csrf
                            
                            <div class="space-y-6">
                                <!-- Title -->
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul Artikel</label>
                                    <input type="text" name="title" id="title" value="{{ old('title') }}" required class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Masukkan judul yang menarik...">
                                    @error('title')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Category -->
                                    <div>
                                        <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                                        <select name="category_id" id="category_id" required class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Publikasi</label>
                                        <select name="status" id="status" required class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                                        </select>
                                        @error('status')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Thumbnail -->
                                <div>
                                    <label for="thumbnail" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gambar Thumbnail (Opsional)</label>
                                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-300">
                                    <p class="text-xs text-gray-400 mt-1">Format: JPEG, PNG, JPG, WEBP. Maksimal 2MB.</p>
                                    @error('thumbnail')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Content (Quill.js Rich Text Editor) -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Isi Artikel</label>
                                    
                                    <!-- Quill editor container -->
                                    <div class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-700 rounded-md">
                                        <div id="quill-editor" class="h-80 text-base">
                                            {!! old('content') !!}
                                        </div>
                                    </div>

                                    <!-- Hidden input to store Quill HTML content -->
                                    <textarea name="content" id="content-input" class="hidden">{{ old('content') }}</textarea>
                                    
                                    @error('content')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Submit Buttons -->
                                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                                    <a href="{{ route('articles.index') }}" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none">
                                        Batal
                                    </a>
                                    <button type="submit" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 rounded-md shadow-sm focus:outline-none">
                                        Simpan Artikel
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quill.js JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Configure Quill options
            var quill = new Quill('#quill-editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['blockquote', 'code-block'],
                        ['clean']
                    ]
                }
            });

            // Bind submit action to set content
            var form = document.getElementById('article-form');
            if (form) {
                form.addEventListener('submit', function (e) {
                    var contentInput = document.getElementById('content-input');
                    // Check if editor has text, quill.getText() has a trailing \n by default
                    if (quill.getText().trim().length === 0) {
                        contentInput.value = '';
                    } else {
                        contentInput.value = quill.root.innerHTML;
                    }
                });
            }
        });
    </script>
</x-app-layout>
