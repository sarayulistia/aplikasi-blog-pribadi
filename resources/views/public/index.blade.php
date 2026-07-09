@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden bg-gradient-to-b from-indigo-50/50 via-white to-transparent dark:from-indigo-950/20 dark:via-slate-900 dark:to-transparent py-16 sm:py-24 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 mb-4 animate-pulse">
            <i class="fa-solid fa-sparkles mr-1.5 animate-spin"></i> Selamat Datang di MyBlog
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-6">
            Eksplorasi Ide, <span class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 bg-clip-text text-transparent">Wawasan & Cerita</span>
        </h1>
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-slate-600 dark:text-slate-400">
            Temukan artikel mendalam tentang teknologi, pendidikan, gaya hidup, kuliner, dan tulisan menarik lainnya yang dikurasi oleh para penulis kami.
        </p>

        <!-- Search Bar -->
        <div class="max-w-xl mx-auto mt-10">
            <form action="{{ route('public.index') }}" method="GET" class="relative flex items-center">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel berdasarkan judul..." class="block w-full py-4 pl-12 pr-24 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-100 transition-all">
                    <div class="absolute inset-y-0 right-0 pr-2 flex items-center">
                        <button type="submit" class="h-10 px-6 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-all shadow-md shadow-indigo-200 dark:shadow-none">
                            Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar: Categories Filter -->
        <div class="lg:col-span-1">
            <div class="sticky top-24 bg-white dark:bg-slate-800/50 dark:backdrop-blur-sm border border-slate-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm transition-all">
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider mb-4 flex items-center">
                    <i class="fa-solid fa-list-ul mr-2 text-indigo-500"></i> Kategori
                </h3>
                <div class="space-y-1.5">
                    <a href="{{ route('public.index', request()->only('search')) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ !request('category') ? 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                        <span>Semua Kategori</span>
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
                    
                    @foreach($categories as $cat)
                        <a href="{{ route('public.index', array_merge(request()->only('search'), ['category' => $cat->slug])) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request('category') === $cat->slug ? 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                            <span class="truncate">{{ $cat->name }}</span>
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </a>
                    @endforeach
                </div>

                @if(request('category') || request('search'))
                    <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700">
                        <a href="{{ route('public.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-950/20 dark:text-red-400 rounded-xl transition-all">
                            <i class="fa-solid fa-xmark mr-1.5"></i> Bersihkan Filter
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Article List -->
        <div class="lg:col-span-3">
            @if(request('category') || request('search'))
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-500 dark:text-slate-400">
                        Menampilkan hasil pencarian untuk: 
                        @if(request('search'))
                            <span class="text-slate-800 dark:text-slate-200">"{{ request('search') }}"</span>
                        @endif
                        @if(request('category'))
                            @if(request('search')) dan @endif
                            kategori <span class="text-slate-800 dark:text-slate-200">"{{ $categories->firstWhere('slug', request('category'))->name ?? request('category') }}"</span>
                        @endif
                    </h2>
                    <span class="text-xs bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full text-slate-600 dark:text-slate-400 font-medium">
                        {{ $articles->total() }} Artikel ditemukan
                    </span>
                </div>
            @endif

            @if($articles->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center bg-white dark:bg-slate-800/30 rounded-3xl border border-slate-100 dark:border-slate-800">
                    <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 dark:text-slate-500 mb-4">
                        <i class="fa-solid fa-newspaper text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-1">Tidak ada artikel</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs">
                        Maaf, tidak ada artikel yang cocok dengan filter atau kata kunci pencarian Anda saat ini.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($articles as $art)
                        <article class="group bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-800 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:border-indigo-100 dark:hover:border-indigo-900 transition-all duration-300 flex flex-col h-full">
                            <!-- Thumbnail -->
                            <div class="relative aspect-video w-full overflow-hidden bg-slate-100 dark:bg-slate-900">
                                @if($art->thumbnail)
                                    <img src="{{ asset('storage/' . $art->thumbnail) }}" alt="{{ $art->title }}" class="object-cover w-full h-full transform group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-indigo-500/10 via-purple-500/10 to-pink-500/10 text-indigo-500 dark:text-indigo-400">
                                        <i class="fa-solid fa-image text-3xl opacity-40 mb-2"></i>
                                        <span class="text-xs font-semibold uppercase tracking-wider opacity-60">No Thumbnail</span>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 dark:bg-slate-900/90 text-indigo-600 dark:text-indigo-400 shadow-sm backdrop-blur-sm">
                                        {{ $art->category->name }}
                                    </span>
                                </div>
                            </div>

                            <!-- Body -->
                            <div class="p-6 flex flex-col flex-grow">
                                <span class="text-xs text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider mb-2 block">
                                    {{ $art->created_at->translatedFormat('d M Y') }}
                                </span>
                                
                                <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-3 line-clamp-2 leading-tight group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    <a href="{{ route('public.show', $art->slug) }}">
                                        {{ $art->title }}
                                    </a>
                                </h3>

                                <div class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3 mb-6 flex-grow">
                                    {!! strip_tags($art->content) !!}
                                </div>

                                <!-- Author & Action -->
                                <div class="flex items-center justify-between pt-4 border-t border-slate-50 dark:border-slate-700/50 mt-auto">
                                    <div class="flex items-center space-x-2.5">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-xs">
                                            {{ strtoupper(substr($art->user->name, 0, 2)) }}
                                        </div>
                                        <div class="text-xs">
                                            <p class="font-bold text-slate-700 dark:text-slate-300">{{ $art->user->name }}</p>
                                            <p class="text-slate-400">Penulis</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('public.show', $art->slug) }}" class="inline-flex items-center text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 group/btn">
                                        Selengkapnya <i class="fa-solid fa-arrow-right ml-1 transform group-hover/btn:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
