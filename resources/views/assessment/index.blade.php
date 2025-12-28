<x-app-layout>
    <div class="py-16 bg-gray-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">
            
            {{-- Header Section --}}
            <div class="mb-12 flex flex-col md:flex-row justify-between items-end gap-6">
                <div class="max-w-2xl">
                    <span class="text-indigo-600 dark:text-indigo-400 font-black text-xs uppercase tracking-[0.3em] mb-4 block">
                        Final Assessment
                    </span>
                    <h2 class="text-5xl font-black text-gray-900 dark:text-white tracking-tighter mb-4">
                        Uji Kompetensi
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 font-medium">
                        Uji pemahaman mendalammu pada setiap bab. Hasil dari ujian ini akan tercatat sebagai nilai rapor kompetensimu.
                    </p>
                </div>
                
                {{-- Legend/Info --}}
                <div class="hidden lg:flex gap-4">
                    <div class="flex items-center gap-2 text-xs font-bold text-gray-400 bg-white dark:bg-gray-900 px-4 py-2 rounded-full border border-gray-100 dark:border-gray-800">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span> Adaptive System
                    </div>
                    <div class="flex items-center gap-2 text-xs font-bold text-gray-400 bg-white dark:bg-gray-900 px-4 py-2 rounded-full border border-gray-100 dark:border-gray-800">
                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Time Limited
                    </div>
                </div>
            </div>

            {{-- Grid Assessment --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($topics as $topic)
                    <div class="group relative bg-white dark:bg-gray-900 rounded-[3rem] border border-gray-100 dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500">
                        
                        {{-- Background Decor --}}
                        <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-10 transition-opacity">
                            <svg class="w-32 h-32 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>

                        <div class="p-10 relative z-10">
                            {{-- Topic Info --}}
                            <div class="mb-8">
                                <span class="px-4 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100 dark:border-indigo-800">
                                    {{ $topic->questions_count }} Soal Tersedia
                                </span>
                                <h3 class="text-3xl font-black text-gray-900 dark:text-white mt-4 tracking-tight group-hover:text-indigo-600 transition-colors">
                                    {{ $topic->name }}
                                </h3>
                            </div>

                            {{-- Stats Row --}}
                            <div class="grid grid-cols-2 gap-4 mb-10">
                                <div class="bg-gray-50 dark:bg-gray-800/50 p-4 rounded-2xl border border-gray-100 dark:border-gray-700">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Status</p>
                                    @php
                                        // Contoh logika status (sesuaikan dengan database kamu nanti)
                                        $hasResult = $topic->quizResults->where('user_id', auth()->id())->first();
                                    @endphp
                                    @if($hasResult)
                                        <p class="text-sm font-bold text-green-600 dark:text-green-400 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                            Selesai
                                        </p>
                                    @else
                                        <p class="text-sm font-bold text-orange-500 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9V5a1 1 0 112 0v4h3a1 1 0 110 2h-4a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                                            Belum Diambil
                                        </p>
                                    @endif
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-800/50 p-4 rounded-2xl border border-gray-100 dark:border-gray-700">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nilai Tertinggi</p>
                                    <p class="text-sm font-bold text-gray-900 dark:text-white">
                                        {{ $hasResult ? $hasResult->score : '--' }} <span class="text-xs text-gray-400">/ 100</span>
                                    </p>
                                </div>
                            </div>

                            {{-- Action Button --}}
                            <div class="flex items-center gap-4">
                                <a href="{{ route('pre-test.show', $topic->id) }}" 
                                   class="flex-1 inline-flex justify-center items-center px-8 py-5 bg-indigo-600 text-white font-black text-sm rounded-[1.5rem] hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-200 dark:hover:shadow-none transition-all duration-300">
                                    MULAI UJIAN
                                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                                
                                {{-- Button Review (Hanya muncul jika sudah pernah ujian) --}}
                                @if($hasResult)
                                    <a href="#" class="p-5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-[1.5rem] hover:bg-gray-50 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Progress Bar (Hanya muncul jika sudah ada nilai) --}}
                        @if($hasResult)
                            <div class="h-1.5 w-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full bg-green-500 transition-all duration-1000" style="width: {{ $hasResult->score }}%"></div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Info Section --}}
            <div class="mt-16 p-8 bg-indigo-50 dark:bg-indigo-900/20 rounded-[2.5rem] border border-indigo-100 dark:border-indigo-800/50 flex flex-col md:flex-row items-center gap-6">
                <div class="w-16 h-16 bg-white dark:bg-gray-900 rounded-2xl flex items-center justify-center text-indigo-600 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h4 class="font-black text-gray-900 dark:text-white uppercase tracking-tight">Aturan Ujian</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Ujian menggunakan sistem adaptif (soal menyesuaikan kemampuanmu). Pastikan koneksi internet stabil sebelum menekan tombol mulai.</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>