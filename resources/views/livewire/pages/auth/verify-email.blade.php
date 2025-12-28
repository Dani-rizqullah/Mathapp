<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative">
    {{-- Header Section --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center relative z-10 px-4">
        <a href="/" wire:navigate class="inline-flex items-center space-x-2 group">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none group-hover:scale-110 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <span class="text-3xl font-black tracking-tighter text-gray-900 dark:text-white uppercase">MATH<span class="text-indigo-600">APP.</span></span>
        </a>
        <h2 class="mt-6 text-2xl font-black text-gray-900 dark:text-white tracking-tight italic">Verifikasi Email Anda</h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 font-medium px-4 leading-relaxed italic">
            Satu langkah lagi untuk mulai belajar!
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        {{-- Glow effect --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[2.5rem] blur opacity-0 dark:opacity-20 transition duration-1000"></div>

        <div class="relative bg-white dark:bg-gray-900 py-10 px-6 shadow-2xl shadow-indigo-100 dark:shadow-none sm:rounded-[2.5rem] sm:px-10 border border-gray-100 dark:border-gray-800 transition-all duration-300 text-center">
            
            {{-- Envelope Icon Visual --}}
            <div class="mb-8 flex justify-center">
                <div class="relative group">
                    <div class="absolute inset-0 bg-indigo-200 dark:bg-indigo-600 rounded-full blur-xl opacity-50 group-hover:opacity-80 transition-opacity"></div>
                    <div class="relative bg-indigo-50 dark:bg-indigo-900/30 p-6 rounded-full border border-indigo-100 dark:border-indigo-800">
                        <svg class="w-12 h-12 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="mb-8 text-sm text-gray-600 dark:text-gray-400 leading-relaxed font-medium">
                {{ __('Terima kasih telah mendaftar! Sebelum memulai, silakan klik tautan yang kami kirimkan ke email Anda. Belum menerima email?') }}
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-8 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 font-bold text-xs text-emerald-700 dark:text-emerald-400 animate-pulse uppercase tracking-wider">
                    {{ __('Tautan baru telah dikirimkan!') }}
                </div>
            @endif

            <div class="flex flex-col space-y-5 items-center">
                {{-- Resend Button --}}
                <button wire:click="sendVerification" 
                    class="w-full flex justify-center py-4 px-4 rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none text-sm font-black text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 focus:ring-indigo-500 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest">
                    {{ __('KIRIM ULANG EMAIL') }}
                </button>

                {{-- Logout Link --}}
                <button wire:click="logout" type="submit" 
                    class="text-xs font-black text-gray-400 dark:text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all uppercase tracking-widest flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    {{ __('Keluar Akun') }}
                </button>
            </div>
        </div>

        <p class="mt-12 text-center text-[10px] text-gray-400 dark:text-gray-600 uppercase tracking-[0.3em] font-black italic">
            MathApp Security Infrastructure
        </p>
    </div>
</div>