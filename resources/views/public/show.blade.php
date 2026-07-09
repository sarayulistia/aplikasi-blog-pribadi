@extends('layouts.public')

@section('title', $article->title)
@section('meta_description', Str::limit(strip_tags($article->content), 150))

@section('styles')
<style>
    /* Premium rendering for rich text editor output */
    .blog-content h1 {
        font-size: 2.25rem;
        font-weight: 800;
        margin-top: 2rem;
        margin-bottom: 1rem;
        line-height: 1.25;
    }
    .blog-content h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-top: 1.75rem;
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }
    .blog-content h3 {
        font-size: 1.35rem;
        font-weight: 600;
        margin-top: 1.5rem;
        margin-bottom: 0.5rem;
    }
    .blog-content p {
        margin-top: 0;
        margin-bottom: 1.25rem;
        line-height: 1.8;
    }
    .blog-content ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .blog-content ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .blog-content li {
        margin-bottom: 0.5rem;
        line-height: 1.8;
    }
    .blog-content blockquote {
        border-left: 4px solid #6366f1;
        padding-left: 1rem;
        font-style: italic;
        color: #4b5563;
        margin: 1.5rem 0;
    }
    .dark .blog-content blockquote {
        color: #9ca3af;
    }
    .blog-content strong {
        font-weight: 700;
    }
    .blog-content pre {
        background-color: #f3f4f6;
        padding: 1rem;
        border-radius: 0.5rem;
        overflow-x: auto;
        font-family: monospace;
        margin-bottom: 1.25rem;
    }
    .dark .blog-content pre {
        background-color: #1e293b;
    }
</style>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <!-- Back Button -->
    <div class="mb-8">
        <a href="{{ route('public.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Beranda
        </a>
    </div>

    <!-- Article Header -->
    <header class="mb-8">
        <!-- Category & Date -->
        <div class="flex items-center space-x-3 mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400">
                {{ $article->category->name }}
            </span>
            <span class="text-sm text-slate-400 dark:text-slate-500">
                {{ $article->created_at->translatedFormat('d F Y') }}
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight mb-6">
            {{ $article->title }}
        </h1>

        <!-- Author Profile -->
        <div class="flex items-center space-x-3 pb-6 border-b border-slate-100 dark:border-slate-800">
            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 text-white flex items-center justify-center font-bold text-sm shadow-md">
                {{ strtoupper(substr($article->user->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $article->user->name }}</p>
                <p class="text-xs text-slate-400">Diterbitkan oleh Penulis</p>
            </div>
        </div>
    </header>

    <!-- Thumbnail Image -->
    @if($article->thumbnail)
        <div class="mb-10 rounded-3xl overflow-hidden shadow-lg aspect-[21/9] bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
        </div>
    @endif

    <!-- Article Content -->
    <article class="blog-content text-slate-700 dark:text-slate-300 text-base sm:text-lg leading-relaxed mb-16">
        {!! $article->content !!}
    </article>

    <!-- Comments Section (Bonus Feature) -->
    <section class="pt-10 border-t border-slate-100 dark:border-slate-800">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 flex items-center">
            <i class="fa-regular fa-comments mr-3 text-indigo-500"></i> Komentar ({{ $article->comments->count() }})
        </h2>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/50 rounded-2xl flex items-center space-x-3 text-emerald-800 dark:text-emerald-400">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Comment Form -->
        <div class="bg-white dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-sm mb-10">
            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-6">Tinggalkan Komentar</h3>
            <form action="{{ route('public.comment.store', $article->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Nama Anda</label>
                        <input type="text" name="name" id="name" required class="block w-full px-4 py-3 text-sm bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-100" placeholder="Contoh: Ahmad">
                        @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Email Anda</label>
                        <input type="email" name="email" id="email" required class="block w-full px-4 py-3 text-sm bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-100" placeholder="nama@email.com">
                        @error('email')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Komentar</label>
                    <textarea name="content" id="content" rows="4" required class="block w-full px-4 py-3 text-sm bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-100" placeholder="Tulis komentar Anda di sini..."></textarea>
                    @error('content')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-md shadow-indigo-100 dark:shadow-none transition-all">
                    Kirim Komentar <i class="fa-solid fa-paper-plane ml-2 text-xs"></i>
                </button>
            </form>
        </div>

        <!-- Comment List -->
        <div class="space-y-6">
            @if($article->comments->isEmpty())
                <div class="text-center py-10 bg-slate-50/50 dark:bg-slate-800/10 rounded-3xl border border-slate-100/50 dark:border-slate-800/50">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada komentar. Jadilah yang pertama memberikan tanggapan!</p>
                </div>
            @else
                @foreach($article->comments as $comment)
                    <div class="flex space-x-4 p-6 bg-white dark:bg-slate-800/20 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm transition-all">
                        <!-- Avatar -->
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr($comment->name, 0, 1)) }}
                            </div>
                        </div>
                        <!-- Content -->
                        <div class="flex-grow">
                            <div class="flex items-center justify-between mb-1.5 flex-wrap gap-1">
                                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $comment->name }}</h4>
                                <span class="text-xs text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                {{ $comment->content }}
                            </p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
</div>
@endsection
