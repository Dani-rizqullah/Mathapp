<div class="py-12 bg-gray-50 dark:bg-gray-950 min-h-screen" 
     x-data="{ 
        timeLeft: @entangle('timer'),
        init() {
            setInterval(() => {
                if (this.timeLeft > 0) this.timeLeft--;
                else if (this.timeLeft === 0) {
                    $wire.submitAnswer(null);
                    this.timeLeft = -1;
                }
            }, 1000);
        }
     }" 
     @timer-updated.window="timeLeft = $event.detail.time">
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(!$isFinished)
            @if($currentQuestion)
                {{-- Container Soal --}}
                <div class="bg-white dark:bg-gray-900 shadow-2xl rounded-[3rem] overflow-hidden border border-gray-100 dark:border-gray-800 transition-all">
                    
                    {{-- Header Stats --}}
                    <div class="p-8 md:p-10 border-b border-gray-50 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50 backdrop-blur-sm">
                        <div class="flex justify-between items-center">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black uppercase text-indigo-500 tracking-[0.2em] mb-1">Progress</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-3xl font-black dark:text-white">{{ $questionCount + 1 }}</span>
                                    <span class="text-gray-400 font-bold">/ {{ $maxQuestions }}</span>
                                </div>
                            </div>

                            <div class="hidden md:block">
                                <div class="flex flex-col items-center">
                                    <div class="px-6 py-2 bg-white dark:bg-gray-800 shadow-sm border border-gray-100 dark:border-gray-700 rounded-2xl text-xs font-black uppercase tracking-widest text-gray-600 dark:text-gray-300">
                                        Level {{ $level }}
                                    </div>
                                    <div class="flex gap-1 mt-2">
                                        @for($i=1; $i<=3; $i++)
                                            <div class="w-2 h-2 rounded-full {{ $level >= $i ? 'bg-indigo-500' : 'bg-gray-200 dark:bg-gray-700' }}"></div>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col items-end">
                                <span class="text-[10px] font-black uppercase text-red-500 tracking-[0.2em] mb-1">Timer</span>
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-red-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-2xl font-mono font-black text-red-500" x-text="timeLeft + 's'"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 md:p-14">
                        <div class="mb-12">
                            <div class="text-2xl md:text-4xl font-black text-gray-900 dark:text-white leading-[1.3] tracking-tight">
                                {!! $currentQuestion->question_text !!}
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            @foreach($currentQuestion->options as $key => $value)
                                <button wire:click="submitAnswer('{{ $key }}')" 
                                        class="group relative flex items-center p-6 text-left bg-white dark:bg-gray-800 border-2 border-gray-100 dark:border-gray-800 rounded-[2rem] hover:border-indigo-500 hover:shadow-xl transition-all duration-300 transform active:scale-[0.98]">
                                    <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center rounded-2xl bg-gray-50 dark:bg-gray-700 group-hover:bg-indigo-600 group-hover:text-white font-black text-gray-400 transition-all text-lg">
                                        {{ $key }}
                                    </div>
                                    <span class="ml-6 text-xl font-bold text-gray-700 dark:text-gray-200 group-hover:text-indigo-600 transition-colors">{{ $value }}</span>
                                    <div class="absolute right-8 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                                        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center p-20 bg-white dark:bg-gray-900 rounded-[3rem] shadow-xl">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mb-4"></div>
                    <p class="text-gray-500 font-bold animate-pulse uppercase tracking-widest text-xs">Mempersiapkan Soal...</p>
                </div>
            @endif
        @else
            {{-- BAGIAN HASIL --}}
            <div class="bg-white dark:bg-gray-900 shadow-2xl rounded-[3rem] overflow-hidden border border-gray-100 dark:border-gray-800">
                <div class="p-10 md:p-16 text-center bg-gradient-to-b from-indigo-50/50 to-white dark:from-indigo-950/20 dark:to-gray-900">
                    <div class="inline-flex p-6 bg-green-100 dark:bg-green-900/30 rounded-[2rem] mb-6 text-green-600">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-5xl font-black dark:text-white mb-4 tracking-tighter italic">Latihan Selesai!</h2>
                    
                    <div class="flex justify-center gap-8 mt-8">
                        <div class="text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-1">Skor Akhir</p>
                            <p class="text-4xl font-black text-indigo-600">{{ number_format($finalScore, 0) }}</p>
                        </div>
                        <div class="w-px h-12 bg-gray-200 dark:bg-gray-700"></div>
                        <div class="text-center">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-1">Benar</p>
                            <p class="text-4xl font-black text-green-600">{{ $totalCorrect }}<span class="text-lg text-gray-300">/{{ $maxQuestions }}</span></p>
                        </div>
                    </div>
                </div>

                <div class="p-8 md:p-14">
                    <h3 class="text-2xl font-black dark:text-white mb-8 flex items-center gap-3 italic">
                        <span class="w-8 h-1 bg-indigo-600 rounded-full"></span>
                        Analisis Jawaban
                    </h3>
                    
                    <div class="space-y-8 max-h-[600px] overflow-y-auto pr-4 custom-scrollbar">
                        @foreach($history as $item)
                            <div class="relative p-8 rounded-[2.5rem] border-2 {{ $item['is_correct'] ? 'border-green-100 bg-green-50/30 dark:border-green-900/10' : 'border-red-100 bg-red-50/30 dark:border-red-900/10' }}">
                                <div class="flex justify-between items-center mb-6">
                                    <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-white dark:bg-gray-800 {{ $item['is_correct'] ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $item['is_correct'] ? '✓ Benar' : '✕ Salah' }}
                                    </span>
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Soal #{{ $item['no'] }} • Level {{ $item['level'] }}</span>
                                </div>

                                <div class="text-2xl mb-8 dark:text-white font-bold leading-relaxed tracking-tight">{!! $item['pertanyaan'] !!}</div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-5 rounded-3xl bg-white dark:bg-gray-800 border {{ $item['is_correct'] ? 'border-green-200' : 'border-red-200' }}">
                                        <p class="text-[10px] font-black text-gray-400 uppercase mb-2">Jawaban Kamu</p>
                                        <p class="text-lg font-bold {{ $item['is_correct'] ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $item['jawaban_siswa'] }}
                                            @if(isset($item['pilihan'][$item['jawaban_siswa']]))
                                                <span class="text-sm font-medium opacity-60">. {{ $item['pilihan'][$item['jawaban_siswa']] }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="p-5 rounded-3xl bg-indigo-600 text-white shadow-lg">
                                        <p class="text-[10px] font-black opacity-60 uppercase mb-2">Jawaban Benar</p>
                                        <p class="text-lg font-bold uppercase">
                                            {{ $item['jawaban_benar'] }}
                                            @if(isset($item['pilihan'][$item['jawaban_benar']]))
                                                <span class="text-sm font-medium opacity-80">. {{ $item['pilihan'][$item['jawaban_benar']] }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-14 flex flex-col md:flex-row gap-4 justify-center">
                        <button onclick="window.location.reload()" class="px-12 py-5 bg-indigo-600 text-white rounded-[2rem] font-black hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
                            ULANGI LATIHAN
                        </button>
                        <a href="{{ route('study.index') }}" class="px-12 py-5 bg-gray-100 dark:bg-gray-800 dark:text-white rounded-[2rem] font-black text-center hover:bg-gray-200 transition-all">
                            LANJUT BELAJAR
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; }
    </style>
</div>