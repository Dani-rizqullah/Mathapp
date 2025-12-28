<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-black text-3xl text-gray-800 dark:text-white leading-tight">
                    {{ __('Laporan Progres') }}
                </h2>
                <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm font-medium">Pantau pencapaian belajar dan skor kuis kamu di sini.</p>
            </div>
            
            <div class="flex gap-3">
                <div class="bg-indigo-50 dark:bg-indigo-900/20 px-4 py-2 rounded-2xl border border-indigo-100 dark:border-indigo-800/50">
                    <span class="block text-xs font-bold text-indigo-500 uppercase italic text-[10px]">Rata-rata Skor</span>
                    <span class="text-xl font-black text-indigo-700 dark:text-indigo-400">
                        {{ number_format($results->avg('score') ?? 0, 1) }}
                    </span>
                </div>
                <div class="bg-orange-50 dark:bg-orange-900/20 px-4 py-2 rounded-2xl border border-orange-100 dark:border-orange-800/50">
                    <span class="block text-xs font-bold text-orange-500 uppercase italic text-[10px]">Total Kuis</span>
                    <span class="text-xl font-black text-orange-700 dark:text-orange-400">{{ $results->count() }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-2xl shadow-gray-200/50 dark:shadow-none rounded-[2.5rem] overflow-hidden border border-gray-100 dark:border-gray-700">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                                <th class="px-8 py-6 text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Topik Pembelajaran</th>
                                <th class="px-8 py-6 text-xs font-black text-gray-400 uppercase tracking-[0.2em] text-center">Analisis Skor</th>
                                <th class="px-8 py-6 text-xs font-black text-gray-400 uppercase tracking-[0.2em] text-center">Status Pencapaian</th>
                                <th class="px-8 py-6 text-xs font-black text-gray-400 uppercase tracking-[0.2em] text-right">Waktu Selesai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                            @forelse($results as $result)
                                <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-all duration-300 group">
                                    <td class="px-8 py-7">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center font-black text-gray-400 group-hover:bg-indigo-500 group-hover:text-white transition-all">
                                                {{ substr($result->topic->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-900 dark:text-white text-lg group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                                    {{ $result->topic->name }}
                                                </div>
                                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">
                                                    Akurasi: {{ $result->total_correct }}/{{ $result->total_questions }} Benar
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-7">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="text-3xl font-black {{ $result->score >= 75 ? 'text-emerald-500' : 'text-rose-500' }}">
                                                {{ $result->score }}
                                            </span>
                                            <div class="w-20 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                                <div class="h-full {{ $result->score >= 75 ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $result->score }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-7 text-center">
                                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-widest border transition-all {{ $result->level_color }}">
                                            <span class="w-2 h-2 rounded-full bg-current animate-pulse"></span>
                                            {{ $result->level_name }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-7 text-right">
                                        <div class="text-gray-900 dark:text-gray-200 font-bold text-sm">
                                            {{ $result->created_at->translatedFormat('d F Y') }}
                                        </div>
                                        <div class="text-[10px] text-gray-400 font-bold uppercase italic tracking-tighter">
                                            {{ $result->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-32 text-center">
                                        <div class="flex flex-col items-center justify-center gap-4">
                                            <div class="w-20 h-20 bg-gray-50 dark:bg-gray-900 rounded-full flex items-center justify-center">
                                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-gray-400 italic font-medium">Belum ada riwayat kuis yang tersimpan.</p>
                                            <a href="{{ route('dashboard') }}" class="mt-2 text-indigo-600 font-bold hover:underline">Mulai Kuis Sekarang →</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-6 justify-center bg-gray-50 dark:bg-gray-800/50 p-6 rounded-3xl border border-dashed border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400">
                    <span class="w-3 h-3 rounded-full bg-indigo-500"></span> Master (90-100)
                </div>
                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Unggul (75-89)
                </div>
                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400">
                    <span class="w-3 h-3 rounded-full bg-amber-500"></span> Cukup (60-74)
                </div>
                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400">
                    <span class="w-3 h-3 rounded-full bg-rose-500"></span> Remedial (< 60)
                </div>
            </div>
        </div>
    </div>
</x-app-layout>