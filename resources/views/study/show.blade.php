<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <p class="text-sm font-black text-indigo-600 dark:text-indigo-400 mb-1 uppercase tracking-[0.2em]">
                    Materi Pembelajaran</p>
                <h2 class="font-black text-3xl text-gray-800 dark:text-white leading-tight tracking-tight">
                    {{ $topic->name }}
                </h2>
            </div>
            <a href="{{ route('study.index') }}"
                class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl font-bold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-300">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    {{-- KaTeX untuk Rumus Matematika --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js"></script>

    <div class="py-12 bg-gray-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">

                {{-- SIDEBAR: Daftar Sub-bab --}}
                <div class="w-full lg:w-1/4">
                    <div class="bg-white dark:bg-gray-900 rounded-[2.5rem] p-6 shadow-sm border border-gray-100 dark:border-gray-800 sticky top-24">
                        <h3 class="font-black text-gray-900 dark:text-white mb-6 uppercase text-[10px] tracking-[0.2em] opacity-50 flex items-center gap-2">
                            <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                            Kurikulum Bab
                        </h3>
                        <div class="space-y-3">
                            @forelse($allMaterials as $item)
                                <a href="{{ route('study.show', [$topic->id, $item->order]) }}"
                                    class="group flex items-center p-4 rounded-2xl text-sm font-bold transition-all duration-300 {{ optional($currentContent)->id == $item->id ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-200 dark:shadow-none translate-x-2' : 'text-gray-500 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-gray-800 hover:text-indigo-600' }}">
                                    <span class="mr-3 text-xs opacity-40 group-hover:opacity-100">{{ sprintf('%02d', $item->order) }}</span>
                                    <span class="line-clamp-1">{{ $item->title }}</span>
                                </a>
                            @empty
                                <p class="text-xs text-gray-400 italic p-4 text-center border border-dashed border-gray-200 dark:border-gray-800 rounded-2xl">
                                    Daftar materi kosong</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- KONTEN UTAMA --}}
                <div class="w-full lg:w-3/4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)"
                    x-show="show" x-transition:enter="transition ease-out duration-700">

                    @if($currentContent)
                        <div class="bg-white dark:bg-gray-900 shadow-2xl rounded-[3rem] overflow-hidden border border-gray-100 dark:border-gray-800">

                            {{-- Media Section --}}
                            <div class="relative overflow-hidden">
                                
                                {{-- 1. JIKA VIDEO YOUTUBE --}}
                                @if($currentContent->content_type == 'video')
                                    <div class="aspect-video bg-black group relative">
                                        @php
                                            $url = $currentContent->content_url;
                                            $embedUrl = str_replace(['watch?v=', 'youtu.be/'], ['embed/', 'youtube.com/embed/'], $url);
                                            $embedUrl = explode('&', $embedUrl)[0];
                                        @endphp
                                        <iframe class="w-full h-full" src="{{ $embedUrl }}?rel=0&modestbranding=1"
                                            frameborder="0" allowfullscreen></iframe>
                                    </div>

                                {{-- 2. JIKA PDF (GOOGLE DRIVE) --}}
                                @elseif($currentContent->content_type == 'pdf')
                                    <div class="bg-gray-100 dark:bg-gray-800 p-6 md:p-10">
                                        @php
                                            $url = $currentContent->content_url;
                                            $embedUrl = $url;
                                            if (str_contains($url, 'drive.google.com')) {
                                                $embedUrl = str_replace(['/view', '/edit'], '/preview', $url);
                                            }
                                        @endphp
                                        <div class="flex items-center justify-between mb-4 px-4">
                                            <h4 class="text-sm font-black text-indigo-600 uppercase tracking-widest">Dokumen Materi (PDF)</h4>
                                            <a href="{{ $url }}" target="_blank"
                                                class="text-xs font-bold text-gray-500 hover:text-indigo-600 flex items-center gap-2">
                                                Buka di Tab Baru
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="rounded-3xl overflow-hidden shadow-2xl border border-gray-200 dark:border-gray-700 bg-white">
                                            <iframe src="{{ $embedUrl }}" class="w-full h-[600px]" frameborder="0" allow="autoplay"></iframe>
                                        </div>
                                    </div>

                                {{-- 3. JIKA AUDIO (DIPERBAIKI) --}}
                                @elseif($currentContent->content_type == 'audio')
                                    <div class="bg-indigo-50 dark:bg-gray-800/50 p-10 text-center">
                                        <div class="max-w-xl mx-auto">
                                            {{-- Animasi Visualizer --}}
                                            <div class="flex justify-center items-end gap-1 mb-6 h-8">
                                                @for ($i = 0; $i < 10; $i++)
                                                    <div class="w-1.5 bg-indigo-500 rounded-full animate-pulse" style="height: {{ rand(30, 100) }}%; animation-delay: {{ $i * 0.1 }}s"></div>
                                                @endfor
                                            </div>

                                            <h4 class="text-sm font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-widest mb-6">Pemutar Materi Audio</h4>

                                            <div class="bg-white dark:bg-gray-900 p-4 rounded-2xl shadow-xl">
                                                <audio controls class="w-full">
                                                    @if(Str::startsWith($currentContent->content_url, ['http://', 'https://']))
                                                        <source src="{{ $currentContent->content_url }}" type="audio/mpeg">
                                                    @else
                                                        <source src="{{ asset('storage/' . $currentContent->content_url) }}" type="audio/mpeg">
                                                    @endif
                                                    Browser kamu tidak mendukung pemutar audio.
                                                </audio>
                                            </div>
                                        </div>
                                    </div>

                                {{-- 4. JIKA VISUAL --}}
                                @elseif($currentContent->content_type == 'visual')
                                    <div class="bg-gray-100 dark:bg-gray-800 p-8 text-center">
                                        <img src="{{ $currentContent->content_url }}"
                                            class="max-w-full h-auto rounded-[2rem] shadow-2xl mx-auto border-4 border-white dark:border-gray-700">
                                    </div>
                                @endif
                            </div>

                            {{-- Text Section --}}
                            <div class="p-10 md:p-16">
                                <nav class="flex items-center space-x-2 mb-8 text-[10px] font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400">
                                    <span>Materi {{ $currentContent->order }}</span>
                                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                    <span class="text-gray-400">Bab {{ $topic->sort_order ?? '1' }}</span>
                                </nav>

                                <h1 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-10 tracking-tight leading-[1.1]">
                                    {{ $currentContent->title }}
                                </h1>

                                <div id="math-content" class="prose prose-lg prose-indigo dark:prose-invert max-w-none 
                                        prose-headings:text-gray-900 dark:prose-headings:text-white prose-headings:font-black
                                        prose-p:text-gray-700 dark:prose-p:text-gray-300 prose-p:leading-relaxed
                                        prose-ul:list-disc prose-ul:pl-5 prose-ol:list-decimal prose-ol:pl-5
                                        prose-strong:text-indigo-600 dark:prose-strong:text-indigo-400
                                        prose-img:rounded-3xl">
                                    {!! $currentContent->description !!}
                                </div>

                                {{-- NAVIGASI MATERI --}}
                                <div class="mt-20 pt-10 border-t border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row justify-between items-center gap-8">
                                    @if($prevContent)
                                        <a href="{{ route('study.show', [$topic->id, $prevContent->order]) }}"
                                            class="group flex flex-col items-start transition-transform active:scale-95">
                                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 group-hover:text-indigo-600 transition-colors mb-2">← Materi Sebelumnya</span>
                                            <span class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 transition-colors">{{ $prevContent->title }}</span>
                                        </a>
                                    @else
                                        <div></div>
                                    @endif

                                    @if($nextContent)
                                        <a href="{{ route('study.show', [$topic->id, $nextContent->order]) }}"
                                            class="w-full sm:w-auto px-10 py-5 bg-indigo-600 text-white rounded-[2rem] font-black hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-200 transition-all duration-300 flex items-center justify-center gap-3 active:scale-95">
                                            Materi Berikutnya
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>
                                        </a>
                                    @else
                                        <a href="{{ route('quiz.show', $topic->id) }}"
                                            class="w-full sm:w-auto px-10 py-5 bg-green-500 text-white rounded-[2rem] font-black hover:bg-green-600 hover:shadow-2xl hover:shadow-green-200 transition-all duration-300 flex items-center justify-center gap-3 active:scale-95 shadow-lg">
                                            Uji Kompetensi Sekarang
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Empty State --}}
                        <div class="bg-white dark:bg-gray-900 shadow-2xl rounded-[3rem] p-20 text-center border-2 border-dashed border-gray-100 dark:border-gray-800">
                            <div class="w-20 h-20 bg-indigo-50 dark:bg-indigo-900/20 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-black text-gray-900 dark:text-white mb-2 tracking-tight">Materi Belum Tersedia</h3>
                            <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto leading-relaxed">
                                Administrator sedang menyiapkan konten edukasi terbaik untuk bab
                                <strong>{{ $topic->name }}</strong> ini.
                            </p>
                            <a href="{{ route('study.index') }}"
                                class="mt-8 inline-flex items-center px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition-colors">
                                Kembali ke Daftar Bab
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const mathContent = document.getElementById('math-content');
            if (mathContent) {
                renderMathInElement(mathContent, {
                    delimiters: [
                        { left: '$$', right: '$$', display: true },
                        { left: '$', right: '$', display: false },
                        { left: '\\(', right: '\\)', display: false },
                        { left: '\\[', right: '\\]', display: true }
                    ],
                    throwOnError: false
                });
            }
        });
    </script>
</x-app-layout>