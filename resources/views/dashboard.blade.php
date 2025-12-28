<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-black text-3xl text-gray-800 dark:text-white leading-tight tracking-tight">
                {{ __('Dashboard Utama') }}
            </h2>
            <div class="hidden md:flex items-center gap-2 bg-white dark:bg-gray-900 px-4 py-2 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                <span class="text-xs font-black text-gray-500 uppercase tracking-tighter">Sesi Aktif: {{ now()->translatedFormat('d M Y') }}</span>
            </div>
        </div>
    </x-slot>

    <livewire:grade-selection-modal />

    <div class="py-12 bg-[#f8fafc] dark:bg-gray-950 min-h-screen relative overflow-hidden">
        {{-- Background Decoration --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none opacity-50 dark:opacity-20">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-200 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-200 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">

            {{-- Welcome Banner --}}
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-[3.5rem] blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative bg-white dark:bg-gray-900 rounded-[3rem] p-8 md:p-12 mb-10 border border-gray-100 dark:border-gray-800 overflow-hidden shadow-2xl shadow-indigo-100 dark:shadow-none">
                    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-indigo-50/50 dark:from-indigo-900/10 to-transparent"></div>
                    
                    <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-12">
                        <div class="text-center lg:text-left flex-1">
                            <div class="inline-flex items-center gap-2 bg-indigo-50 dark:bg-indigo-900/30 px-4 py-2 rounded-full mb-6">
                                <span class="flex h-2 w-2 rounded-full bg-indigo-600"></span>
                                <p class="text-indigo-600 dark:text-indigo-400 font-black uppercase tracking-[0.2em] text-[10px]">Academic Progress</p>
                            </div>
                            
                            <h3 class="text-4xl md:text-6xl font-black mb-6 leading-[1.1] text-gray-900 dark:text-white">
                                Halo, <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 italic">{{ explode(' ', auth()->user()->name)[0] }}!</span> 👋
                            </h3>
                            
                            <p class="text-gray-500 dark:text-gray-400 mb-10 max-w-lg font-medium text-lg leading-relaxed">
                                Siap menaklukkan tantangan hari ini? Materi <span class="text-indigo-600 dark:text-indigo-400 font-bold underline decoration-2 underline-offset-4 italic">Kelas {{ auth()->user()->grade_level ?? '...' }}</span> sudah disesuaikan untukmu.
                            </p>

                            <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                                <a href="{{ route('study.index') }}"
                                    class="group/btn relative inline-flex items-center justify-center px-8 py-4 font-black text-white transition-all duration-200 bg-indigo-600 rounded-2xl hover:bg-indigo-700 shadow-xl shadow-indigo-200 dark:shadow-none active:scale-95">
                                    <span class="relative">LANJUT BELAJAR</span>
                                    <svg class="w-5 h-5 ml-2 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                                <a href="{{ route('progress.report') }}"
                                    class="bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 px-8 py-4 rounded-2xl font-black text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition-all border border-transparent hover:border-gray-300 dark:hover:border-gray-600">
                                    RIWAYAT KUIS
                                </a>
                            </div>
                        </div>

                        <div class="hidden lg:flex flex-1 justify-center relative">
                            <div class="relative w-72 h-72 animate-bounce-slow">
                                <div class="absolute inset-0 bg-indigo-600 rounded-[3rem] rotate-12 opacity-10 blur-xl"></div>
                                <div class="relative bg-white dark:bg-gray-800 p-8 rounded-[3rem] shadow-2xl border border-gray-100 dark:border-gray-700">
                                    <div class="flex flex-col gap-4">
                                        <div class="h-4 w-1/2 bg-gray-100 dark:bg-gray-700 rounded-full"></div>
                                        <div class="h-4 w-full bg-indigo-50 dark:bg-indigo-900/50 rounded-full"></div>
                                        <div class="h-4 w-3/4 bg-gray-100 dark:bg-gray-700 rounded-full"></div>
                                        <div class="mt-4 p-4 bg-indigo-600 rounded-2xl text-center">
                                            <span class="text-white font-black text-2xl tracking-tighter">{{ number_format($stats['rata_rata'], 0) }}%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute -top-4 -right-4 w-12 h-12 bg-purple-600 rounded-2xl shadow-lg flex items-center justify-center text-white animate-pulse">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats Cards Dinamis --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                @php
                    $cardThemes = [
                        [
                            'label' => 'Materi Tersedia',
                            'sublabel' => 'Kelas ' . (auth()->user()->grade_level ?? '-'),
                            'value' => $stats['total_materi'],
                            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253',
                            'color' => 'blue'
                        ],
                        [
                            'label' => 'Kuis Selesai',
                            'sublabel' => 'Total Riwayat',
                            'value' => $stats['kuis_selesai'],
                            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                            'color' => 'emerald'
                        ],
                        [
                            'label' => 'Rata-rata Skor',
                            'sublabel' => 'Performa Belajar',
                            'value' => number_format($stats['rata_rata'], 0) . '%',
                            'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
                            'color' => 'orange'
                        ],
                    ];
                @endphp

                @foreach($cardThemes as $card)
                    <div class="group bg-white dark:bg-gray-900 p-8 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-800 hover:shadow-2xl hover:shadow-{{ $card['color'] }}-100 dark:hover:shadow-none hover:-translate-y-2 transition-all duration-500">
                        <div class="flex items-center gap-6">
                            <div class="p-5 bg-{{ $card['color'] }}-50 dark:bg-{{ $card['color'] }}-900/20 rounded-[1.5rem] text-{{ $card['color'] }}-600 group-hover:bg-{{ $card['color'] }}-600 group-hover:text-white transition-all duration-500 shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $card['icon'] }}"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-1">{{ $card['label'] }}</p>
                                <h4 class="text-4xl font-black dark:text-white tracking-tighter">{{ $card['value'] }}</h4>
                                <p class="text-[9px] font-bold text-{{ $card['color'] }}-500/70 dark:text-{{ $card['color'] }}-400/50 uppercase italic">{{ $card['sublabel'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Bagian Materi Terbaru --}}
            <div class="mt-16">
                <div class="flex items-center justify-between mb-8 px-2">
                    <div>
                        <h3 class="text-2xl font-black text-gray-900 dark:text-white uppercase tracking-tight">Materi Terbaru</h3>
                        <p class="text-sm text-gray-400 font-medium italic">Berdasarkan Kelas {{ auth()->user()->grade_level }} Anda</p>
                    </div>
                    <a href="{{ route('study.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-indigo-600 dark:text-indigo-400 hover:gap-3 transition-all uppercase tracking-widest bg-indigo-50 dark:bg-indigo-900/20 px-4 py-2 rounded-xl">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-5">
                    @forelse($recentMaterials as $material)
                        <a href="{{ route('study.index') }}" class="group bg-white dark:bg-gray-900 p-6 rounded-[2.5rem] border border-gray-100 dark:border-gray-800 hover:border-indigo-500 dark:hover:border-indigo-500 transition-all duration-300 flex items-center justify-between shadow-sm hover:shadow-xl hover:shadow-indigo-500/5">
                            <div class="flex items-center gap-6">
                                <div class="w-14 h-14 rounded-[1.2rem] bg-gray-50 dark:bg-gray-800 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                    @if($material->content_type === 'video')
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132A1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 transition-colors text-lg">{{ $material->title }}</h4>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest">{{ $material->topic->name ?? 'Umum' }}</span>
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                        <span class="text-[10px] text-indigo-500 font-bold uppercase tracking-widest">{{ $material->content_type }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="hidden sm:flex items-center gap-4">
                                <span class="text-[10px] font-black text-gray-300 dark:text-gray-600 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Buka Sekarang</span>
                                <div class="w-10 h-10 rounded-full border border-gray-100 dark:border-gray-800 flex items-center justify-center text-gray-300 group-hover:text-indigo-500 group-hover:border-indigo-500 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="bg-white/50 dark:bg-gray-900/50 p-12 rounded-[2.5rem] border border-dashed border-gray-200 dark:border-gray-800 text-center">
                            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-gray-500 dark:text-gray-400 font-medium italic">Belum ada materi terbaru untuk kelas Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <style>
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(-3%) rotate(0deg); }
            50% { transform: translateY(0) rotate(2deg); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 6s infinite ease-in-out;
        }
    </style>
</x-app-layout>