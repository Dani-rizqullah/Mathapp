<x-app-layout>
    <div class="py-16 bg-gray-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-6xl mx-auto px-6">
            
            {{-- Header Section --}}
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-indigo-600 dark:text-indigo-400 font-black text-xs uppercase tracking-[0.3em] mb-4 block">
                    Learning Journey
                </span>
                <h2 class="text-5xl font-black text-gray-900 dark:text-white tracking-tighter mb-4">
                    Materi Pembelajaran
                </h2>
                <p class="text-gray-500 dark:text-gray-400 font-medium">
                    Kuasai setiap bab dengan materi terstruktur. Fokus pada 4 bab utama untuk hasil belajar maksimal.
                </p>
            </div>

            {{-- Filter Bar --}}
            <div class="max-w-3xl mx-auto mb-16">
                <div class="bg-white dark:bg-gray-900 p-2 rounded-[2rem] shadow-xl shadow-gray-200/50 dark:shadow-none flex flex-col sm:flex-row gap-2 border border-gray-100 dark:border-gray-800">
                    {{-- Search --}}
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" id="topicSearch" placeholder="Cari materi di halaman ini..." 
                            class="block w-full pl-14 pr-6 py-4 bg-transparent border-none rounded-2xl text-sm font-bold text-gray-900 dark:text-white focus:ring-0 outline-none">
                    </div>

                    <div class="hidden sm:block w-px h-8 bg-gray-100 dark:bg-gray-800 self-center"></div>

                    {{-- Grade Select --}}
                    <div class="relative sm:w-48">
                        <select id="gradeFilter" 
                            class="block w-full py-4 px-8 bg-transparent border-none rounded-2xl text-sm font-black text-indigo-600 dark:text-indigo-400 focus:ring-0 appearance-none cursor-pointer outline-none text-center">
                            <option value="all">Semua Kelas</option>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-indigo-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grid Topics --}}
            <div id="topicsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-10">
                @forelse($topics as $topic)
                    <div class="topic-card group bg-white dark:bg-gray-900 rounded-[2.5rem] border border-gray-100 dark:border-gray-800 hover:border-indigo-500/30 transition-all duration-500 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-indigo-500/5"
                        data-search-content="{{ strtolower($topic->name . ' ' . ($topic->description ?? '')) }}" 
                        data-grade="{{ $topic->grade_level }}">
                        
                        <div class="p-10 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-8">
                                <div class="bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border border-indigo-100/50 dark:border-indigo-500/20">
                                    Kelas {{ $topic->grade_level }}
                                </div>
                                <div class="text-gray-300 dark:text-gray-700 font-black text-4xl">
                                    {{ sprintf('%02d', ($topics->currentPage() - 1) * $topics->perPage() + $loop->iteration) }}
                                </div>
                            </div>

                            <h3 class="text-3xl font-black text-gray-900 dark:text-white mb-4 tracking-tight group-hover:text-indigo-600 transition-colors">
                                {{ $topic->name }}
                            </h3>
                            
                            <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed font-medium mb-10">
                                {{ $topic->description ?? 'Pelajari konsep ' . $topic->name . ' dengan metode interaktif.' }}
                            </p>

                            <div class="mt-auto flex items-center justify-between gap-4">
                                <div class="flex items-center text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full mr-2"></span>
                                    {{ $topic->materials_count ?? 0 }} Materi
                                </div>
                                <a href="{{ route('study.show', $topic->id) }}" 
                                    class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 dark:shadow-none">
                                    Buka Bab
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-white dark:bg-gray-900 rounded-[3rem] border border-dashed border-gray-200 dark:border-gray-800">
                        <p class="text-gray-400 font-bold text-lg">Materi belum tersedia.</p>
                    </div>
                @endforelse
            </div>

            {{-- FIXED & IMPROVED PAGINATION --}}
            @if ($topics->hasPages())
                <div class="mt-20 flex flex-col items-center gap-6">
                    {{-- Status Info --}}
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 dark:text-gray-500">
                        Halaman <span class="text-indigo-600 dark:text-indigo-400">{{ $topics->currentPage() }}</span> dari {{ $topics->lastPage() }}
                    </p>

                    {{-- Pagination Bar --}}
                    <nav class="inline-flex items-center p-2 bg-white dark:bg-gray-900 rounded-full shadow-2xl shadow-indigo-100 dark:shadow-none border border-gray-100 dark:border-gray-800" role="navigation">
                        {{-- Previous Page Link --}}
                        @if ($topics->onFirstPage())
                            <span class="w-12 h-12 flex items-center justify-center text-gray-300 dark:text-gray-700 cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        @else
                            <a href="{{ $topics->previousPageUrl() }}" class="w-12 h-12 flex items-center justify-center text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-full transition-all duration-300 group">
                                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </a>
                        @endif

                        {{-- Page Numbers (Desktop) --}}
                        <div class="hidden sm:flex items-center px-2 gap-1">
                            @foreach ($topics->getUrlRange(1, $topics->lastPage()) as $page => $url)
                                @if ($page == $topics->currentPage())
                                    <span class="w-12 h-12 flex items-center justify-center bg-indigo-600 text-white font-black rounded-full shadow-lg shadow-indigo-200 dark:shadow-none transition-all scale-110 z-10">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-12 h-12 flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-full transition-all duration-300">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        </div>

                        {{-- Next Page Link --}}
                        @if ($topics->hasMorePages())
                            <a href="{{ $topics->nextPageUrl() }}" class="w-12 h-12 flex items-center justify-center text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-full transition-all duration-300 group">
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <span class="w-12 h-12 flex items-center justify-center text-gray-300 dark:text-gray-700 cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif

            {{-- Empty Result --}}
            <div id="emptySearch" class="hidden text-center py-20 bg-white dark:bg-gray-900 rounded-[3rem] border border-dashed border-gray-200 dark:border-gray-800">
                <p class="text-gray-400 font-bold">Materi tidak ditemukan di halaman ini.</p>
            </div>
        </div>
    </div>

    {{-- Script tetap sama --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('topicSearch');
            const gradeFilter = document.getElementById('gradeFilter');
            const cards = document.querySelectorAll('.topic-card');
            const emptyState = document.getElementById('emptySearch');
            const grid = document.getElementById('topicsGrid');

            function filter() {
                const query = searchInput.value.toLowerCase().trim();
                const grade = gradeFilter.value;
                let found = 0;

                cards.forEach(card => {
                    const content = card.getAttribute('data-search-content');
                    const cardGrade = card.getAttribute('data-grade');
                    const matchSearch = content.includes(query);
                    const matchGrade = grade === 'all' || cardGrade === grade;

                    if (matchSearch && matchGrade) {
                        card.style.display = 'block';
                        found++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                grid.style.display = found > 0 ? 'grid' : 'none';
                emptyState.classList.toggle('hidden', found > 0);
            }

            searchInput.addEventListener('input', filter);
            gradeFilter.addEventListener('change', filter);
        });
    </script>
</x-app-layout>