<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row items-center gap-6 py-2">
            <div class="relative">
                <div
                    class="w-20 h-20 bg-gradient-to-tr from-indigo-600 to-purple-600 rounded-3xl flex items-center justify-center text-white text-3xl font-black shadow-xl shadow-indigo-200 dark:shadow-none rotate-3">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div
                    class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 border-4 border-white dark:border-gray-950 rounded-full">
                </div>
            </div>

            <div class="text-center md:text-left">
                <h2 class="font-black text-3xl text-gray-800 dark:text-white leading-tight">
                    Pengaturan Akun
                </h2>
                <p
                    class="text-indigo-600 dark:text-indigo-400 font-bold flex items-center justify-center md:justify-start gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z">
                        </path>
                    </svg>
                    Siswa Aktif MathApp
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 dark:bg-gray-950/50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-4 space-y-6">
                    <div
                        class="bg-white dark:bg-gray-800 p-8 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700">
                        <h4
                            class="font-black text-gray-900 dark:text-white uppercase text-xs tracking-widest mb-6 opacity-50">
                            Ringkasan Akun</h4>
                        <div class="space-y-4">
                            <div
                                class="flex justify-between items-center pb-4 border-b border-gray-50 dark:border-gray-700">
                                <span class="text-sm text-gray-500">Email Terverifikasi</span>
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase">Aktif</span>
                            </div>
                            <div
                                class="flex justify-between items-center pb-4 border-b border-gray-50 dark:border-gray-700">
                                <span class="text-sm text-gray-500">Mulai Bergabung</span>
                                <span
                                    class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ auth()->user()->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-indigo-600 to-purple-700 p-8 rounded-[2rem] text-white shadow-xl shadow-indigo-200 dark:shadow-none relative overflow-hidden">
                        <svg class="absolute -right-4 -bottom-4 w-32 h-32 opacity-10" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <h4 class="font-black text-white/70 uppercase text-[10px] tracking-widest mb-2">Tips Keamanan
                        </h4>
                        <p class="text-sm font-medium leading-relaxed">Gunakan kombinasi simbol dan angka pada kata
                            sandi Anda untuk keamanan maksimal.</p>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-10">
                    {{-- BARU: Form Update Tingkat Kelas --}}
                    <div
                        class="bg-white dark:bg-gray-800 shadow-xl shadow-gray-200/40 dark:shadow-none rounded-[3rem] overflow-hidden border border-gray-100 dark:border-gray-700">
                        <div class="p-8 md:p-12">
                            <div class="flex items-center gap-3 mb-10">
                                <span class="w-10 h-1 bg-green-500 rounded-full"></span>
                                <h3 class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tight">
                                    Level Kurikulum</h3>
                            </div>
                            <livewire:profile.update-grade-form />
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-10">
                        {{-- Form Info Profil --}}
                        <div
                            class="bg-white dark:bg-gray-800 shadow-xl shadow-gray-200/40 dark:shadow-none rounded-[3rem] overflow-hidden border border-gray-100 dark:border-gray-700">
                            <div class="p-8 md:p-12">
                                <div class="flex items-center gap-3 mb-10">
                                    <span class="w-10 h-1 bg-indigo-600 rounded-full"></span>
                                    <h3
                                        class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tight">
                                        Informasi Dasar</h3>
                                </div>
                                <livewire:profile.update-profile-information-form />
                            </div>
                        </div>

                        {{-- Form Password --}}
                        <div
                            class="bg-white dark:bg-gray-800 shadow-xl shadow-gray-200/40 dark:shadow-none rounded-[3rem] overflow-hidden border border-gray-100 dark:border-gray-700">
                            <div class="p-8 md:p-12">
                                <div class="flex items-center gap-3 mb-10">
                                    <span class="w-10 h-1 bg-purple-600 rounded-full"></span>
                                    <h3
                                        class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tight">
                                        Keamanan Kata Sandi</h3>
                                </div>
                                <livewire:profile.update-password-form />
                            </div>
                        </div>

                        {{-- Section Bahaya --}}
                        <div
                            class="p-8 md:p-12 bg-red-50/30 dark:bg-red-900/5 rounded-[3rem] border-2 border-dashed border-red-100 dark:border-red-900/20">
                            <div class="flex items-center gap-3 mb-6 text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                                <h3 class="text-xl font-black uppercase tracking-tight">Zona Berbahaya</h3>
                            </div>
                            <p class="text-sm text-gray-500 mb-8 max-w-lg">Menghapus akun akan menghilangkan seluruh
                                data pembelajaran, riwayat kuis, dan progres materi secara permanen.</p>
                            <livewire:profile.delete-user-form />
                        </div>
                    </div>
                </div>

            </div>
        </div>
</x-app-layout>