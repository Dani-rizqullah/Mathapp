<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MathApp - Platform Pembelajaran Matematika Adaptif</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Glassmorphism yang adaptif terhadap tema */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .dark .glass {
            background: rgba(15, 23, 42, 0.8);
        }

        /* Dot Pattern yang menyesuaikan warna tema */
        .bg-pattern {
            background-color: transparent;
            background-image: radial-gradient(#4f46e5 0.5px, transparent 0.5px);
            background-size: 32px 32px;
        }

        .dark .bg-pattern {
            background-image: radial-gradient(#6366f1 0.5px, transparent 0.5px);
        }
    </style>
</head>

<body class="antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 font-['Figtree'] transition-colors duration-300">

    {{-- Overlay Pattern --}}
    <div class="fixed inset-0 bg-pattern opacity-[0.03] dark:opacity-[0.05] pointer-events-none"></div>

    {{-- Navigation --}}
    <nav class="fixed w-full z-50 top-0 glass border-b border-gray-100 dark:border-gray-800 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="text-2xl font-black tracking-tighter text-gray-900 dark:text-white uppercase">MATH<span class="text-indigo-600">APP.</span></span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Fitur</a>
                    <a href="#about" class="text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Tentang</a>
                    
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 rounded-xl bg-gray-900 dark:bg-white dark:text-gray-900 text-sm font-bold text-white hover:opacity-90 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-900 dark:text-white hover:text-indigo-600 transition">Masuk</a>
                            <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-sm font-bold text-white hover:bg-indigo-500 transition shadow-lg shadow-indigo-200 dark:shadow-none">Daftar</a>
                        @endauth
                    @endif

                    <button id="theme-toggle" class="p-2.5 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-300 mr-2">
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path>
                        </svg>
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                    </button>
                </div>

                {{-- Mobile Menu Button --}}
                <div class="md:hidden flex items-center">
                    <button class="text-gray-600 dark:text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800 mb-8 animate-bounce">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-600"></span>
                    <span class="text-sm font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider">Level Up Your Math Skills</span>
                </div>

                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-gray-900 dark:text-white tracking-tight mb-8">
                    Belajar Lebih <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 italic">Personal.</span>
                </h1>

                <p class="max-w-2xl mx-auto text-lg md:text-xl text-gray-600 dark:text-gray-400 leading-relaxed mb-12 font-medium">
                    Platform belajar cerdas yang memahami kecepatan belajarmu. Hadapi tantangan matematika sesuai kemampuanmu hari ini.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-5 rounded-2xl bg-indigo-600 text-white font-black text-lg shadow-2xl shadow-indigo-300 dark:shadow-none hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-300">
                        Mulai Sekarang — Gratis
                    </a>
                    <a href="#features" class="w-full sm:w-auto px-10 py-5 rounded-2xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-800 font-bold text-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                        Pelajari Fitur
                    </a>
                </div>

                {{-- Dashboard Preview --}}
                <div class="mt-20 relative max-w-5xl mx-auto group">
                    <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[3rem] blur-2xl opacity-10 dark:opacity-30 group-hover:opacity-20 transition duration-1000"></div>

                    <div class="relative bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-[2rem] shadow-2xl overflow-hidden p-2">
                        {{-- Baris Header ala Browser --}}
                        <div class="flex items-center gap-2 px-6 py-3 bg-gray-50/50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-800">
                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                            </div>
                            <div class="mx-auto hidden sm:block bg-white dark:bg-gray-900 px-4 py-1 rounded-lg text-[10px] text-gray-400 border border-gray-100 dark:border-gray-800 font-bold tracking-wider uppercase">
                                app.mathapp.web.id/dashboard
                            </div>
                        </div>

                        {{-- Gambar Preview Asli --}}
                        <div class="relative rounded-b-[1.5rem] overflow-hidden">
                            <img src="{{ asset('images/preview.png') }}" alt="MathApp Dashboard Preview" class="w-full h-auto object-cover transform group-hover:scale-[1.01] transition duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/10 to-transparent pointer-events-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-24 bg-white dark:bg-gray-950 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-16 text-center">
                <h2 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white mb-4 italic uppercase tracking-tighter">Mengapa Memilih MathApp?</h2>
                <div class="h-1.5 w-20 bg-indigo-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group p-10 rounded-[2rem] bg-gray-50 dark:bg-gray-900 border border-transparent hover:border-indigo-100 dark:hover:border-indigo-900 transition-all duration-500 shadow-sm">
                    <div class="w-16 h-16 bg-white dark:bg-gray-800 rounded-2xl shadow-sm flex items-center justify-center mb-8 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 text-indigo-600 font-black">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 tracking-tight">AI Adaptive Learning</h3>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed font-medium">Sistem cerdas yang mengatur tingkat kesulitan soal berdasarkan riwayat jawabanmu secara otomatis.</p>
                </div>

                <div class="group p-10 rounded-[2rem] bg-gray-50 dark:bg-gray-900 border border-transparent hover:border-purple-100 dark:hover:border-purple-900 transition-all duration-500 shadow-sm">
                    <div class="w-16 h-16 bg-white dark:bg-gray-800 rounded-2xl shadow-sm flex items-center justify-center mb-8 group-hover:bg-purple-600 group-hover:text-white transition-all duration-500 text-purple-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 tracking-tight">Analitik Mendalam</h3>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed font-medium">Visualisasi progres belajar per bab dengan data akurat untuk membantu evaluasi harianmu.</p>
                </div>

                <div class="group p-10 rounded-[2rem] bg-gray-50 dark:bg-gray-900 border border-transparent hover:border-blue-100 dark:hover:border-blue-900 transition-all duration-500 shadow-sm">
                    <div class="w-16 h-16 bg-white dark:bg-gray-800 rounded-2xl shadow-sm flex items-center justify-center mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 tracking-tight">Aksesibilitas Tinggi</h3>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed font-medium">Belajar kapan saja dan di mana saja. Dukungan format materi beragam mulai dari teks hingga video.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section id="about" class="py-24 bg-gray-50 dark:bg-gray-900/30 relative overflow-hidden">
        {{-- Background Decorations --}}
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                {{-- Column 1: Mockup/Visual --}}
                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[3rem] blur opacity-10 group-hover:opacity-20 transition duration-700"></div>
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border border-white dark:border-gray-800 bg-white dark:bg-gray-800 p-8">
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/50"></div>
                                <div class="h-4 w-1/2 bg-gray-100 dark:bg-gray-700 rounded-full"></div>
                            </div>
                            <div class="space-y-3">
                                <div class="h-3 w-full bg-gray-50 dark:bg-gray-700/50 rounded-full"></div>
                                <div class="h-3 w-full bg-gray-50 dark:bg-gray-700/50 rounded-full"></div>
                                <div class="h-3 w-3/4 bg-gray-50 dark:bg-gray-700/50 rounded-full"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-4">
                                <div class="h-20 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800"></div>
                                <div class="h-20 rounded-2xl bg-purple-50 dark:bg-purple-900/20 border border-purple-100 dark:border-purple-800"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Column 2: Text --}}
                <div>
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-indigo-100 dark:bg-indigo-900/50 border border-indigo-200 dark:border-indigo-800 mb-6">
                        <span class="flex h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                        <span class="text-[10px] font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-[0.2em]">Misi Kami</span>
                    </div>

                    <h2 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white mb-6 leading-tight tracking-tighter uppercase">
                        Merevolusi Cara Siswa Menguasai <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 italic">Matematika.</span>
                    </h2>

                    <p class="text-lg text-gray-600 dark:text-gray-400 mb-10 leading-relaxed font-medium">
                        MathApp lahir dari visi untuk menghilangkan ketakutan terhadap matematika. Kami menggunakan teknologi adaptif untuk memastikan setiap siswa mendapatkan tantangan yang tepat pada waktu yang tepat.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="p-6 rounded-3xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-xl transition-all duration-300 group/item">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 mb-4 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h4 class="font-bold text-gray-900 dark:text-white mb-1">Kurikulum Adaptif</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed italic">Materi yang menyesuaikan otomatis dengan tingkat pemahamanmu.</p>
                        </div>

                        <div class="p-6 rounded-3xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-xl transition-all duration-300 group/item">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 mb-4 group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <h4 class="font-bold text-gray-900 dark:text-white mb-1">Terjamin & Aman</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed italic">Materi disusun oleh pendidik profesional sesuai standar kurikulum.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Call to Action Section --}}
    <section class="py-24 bg-white dark:bg-gray-950 text-center relative z-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-indigo-600 rounded-[3rem] p-12 md:p-20 text-white relative overflow-hidden shadow-2xl shadow-indigo-300 dark:shadow-none">
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-5xl font-black mb-6 tracking-tight uppercase italic leading-[1.2]">Siap menjadi Master <br> Matematika berikutnya?</h2>
                    <p class="text-indigo-100 mb-10 text-lg font-medium opacity-90 max-w-xl mx-auto">Gabung dengan ribuan siswa lainnya dan rasakan cara belajar yang lebih cerdas, cepat, dan menyenangkan.</p>
                    <a href="{{ route('register') }}" class="inline-block bg-white text-indigo-600 px-10 py-5 rounded-2xl font-black text-lg shadow-xl hover:bg-indigo-50 transition active:scale-95 uppercase tracking-widest">
                        Daftar Sekarang Gratis
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-50 dark:bg-gray-950 border-t border-gray-100 dark:border-gray-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xl font-black tracking-tighter text-gray-400 dark:text-gray-600">MATH<span class="text-indigo-400/50 dark:text-indigo-900">APP.</span></span>
            <p class="mt-4 text-gray-500 dark:text-gray-500 text-sm font-medium">&copy; 2025 MathApp Project. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        const themeToggleBtn = document.getElementById('theme-toggle');

        // Cek tema awal (dari localStorage atau sistem)
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            themeToggleDarkIcon.classList.remove('hidden');
        }

        // Event Klik Tombol
        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
</body>

</html>