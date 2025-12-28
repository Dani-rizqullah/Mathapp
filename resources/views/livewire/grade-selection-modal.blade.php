<div>
    @if($showModal)
    <div class="fixed inset-0 z-[99] flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-lg" 
         x-data="{ show: true }" 
         x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
        
        <div class="bg-white dark:bg-gray-800 rounded-[3rem] max-w-2xl w-full p-10 shadow-2xl border border-gray-100 dark:border-gray-700 text-center">
            
            <div class="mb-8">
                <div class="w-20 h-20 bg-indigo-100 dark:bg-indigo-900/50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-2">Pilih Tingkat Kelas</h2>
                <p class="text-gray-500 dark:text-gray-400 font-medium">Sesuaikan materi MathApp dengan jenjang pendidikanmu saat ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach(['10', '11', '12'] as $level)
                <button wire:click="setGrade('{{ $level }}')" 
                        class="group relative p-6 bg-gray-50 dark:bg-gray-900 border-2 border-transparent hover:border-indigo-600 rounded-[2rem] transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <span class="block text-3xl font-black text-gray-400 group-hover:text-indigo-600 transition-colors">{{ $level }}</span>
                    <span class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mt-1">SMA</span>
                </button>
                @endforeach
            </div>

            <p class="mt-8 text-xs text-gray-400 italic">Kamu bisa mengubah pilihan ini nanti di pengaturan profil.</p>
        </div>
    </div>
    @endif
</div>