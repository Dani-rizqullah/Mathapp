<section>
    <form wire:submit="updateGrade" class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach(['10', '11', '12'] as $grade)
                <label class="relative group">
                    <input type="radio" wire:model="grade_level" value="{{ $grade }}" class="peer hidden">
                    
                    <div class="cursor-pointer p-6 text-center rounded-[2rem] border-2 border-gray-100 dark:border-gray-700 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-900/20 transition-all duration-300 group-hover:border-indigo-200">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 peer-checked:text-indigo-600 dark:peer-checked:text-indigo-400">Tingkat</p>
                        <p class="text-3xl font-black text-gray-900 dark:text-white mt-1">Kelas {{ $grade }}</p>
                        
                        <div class="absolute top-4 right-4 opacity-0 peer-checked:opacity-100 transition-opacity">
                            <div class="w-6 h-6 bg-indigo-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                        </div>
                    </div>
                </label>
            @endforeach
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex items-center px-8 py-4 bg-indigo-600 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-indigo-200 dark:shadow-none">
                Simpan Perubahan
            </button>

            <x-action-message class="text-sm font-bold text-green-600 dark:text-green-400" on="grade-updated">
                {{ __('Berhasil di simpan') }}
            </x-action-message>

           
        </div>
    </form>
</section>