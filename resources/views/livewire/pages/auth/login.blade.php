<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative">
    {{-- Header Section --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center relative z-10">
        <a href="/" wire:navigate class="inline-flex items-center space-x-2 group">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none group-hover:scale-110 transition-transform duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
            <span class="text-3xl font-black tracking-tighter text-gray-900 dark:text-white uppercase">MATH<span class="text-indigo-600">APP.</span></span>
        </a>
        <h2 class="mt-6 text-2xl font-black text-gray-900 dark:text-white tracking-tight italic">Selamat Datang Kembali</h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 font-medium">
            Belum punya akun? 
            <a href="{{ route('register') }}" wire:navigate class="font-black text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition border-b-2 border-transparent hover:border-indigo-500">
                Daftar sekarang gratis
            </a>
        </p>
    </div>

    {{-- Form Section --}}
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        {{-- Efek Glow di belakang Card (Hanya muncul di Dark Mode) --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[2.5rem] blur opacity-0 dark:opacity-20 transition duration-1000"></div>
        
        <div class="relative bg-white dark:bg-gray-900 py-10 px-6 shadow-2xl shadow-indigo-100 dark:shadow-none sm:rounded-[2.5rem] sm:px-10 border border-gray-100 dark:border-gray-800 transition-all duration-300">
            <x-auth-session-status class="mb-4 text-center font-bold text-emerald-600" :status="session('status')" />

            <form wire:submit="login" class="space-y-6">
                {{-- Email Field --}}
                <div>
                    <label for="email" class="block text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Alamat Email</label>
                    <div class="mt-1">
                        <input wire:model="form.email" id="email" type="email" required autofocus 
                            class="appearance-none block w-full px-4 py-4 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="nama@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                </div>

                {{-- Password Field --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <div class="text-xs">
                                <a href="{{ route('password.request') }}" wire:navigate class="font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">
                                    Lupa sandi?
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="mt-1">
                        <input wire:model="form.password" id="password" type="password" required 
                            class="appearance-none block w-full px-4 py-4 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" 
                        class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800 transition duration-150 ease-in-out cursor-pointer">
                    <label for="remember" class="ms-3 block text-sm font-bold text-gray-500 dark:text-gray-400 cursor-pointer">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                {{-- Submit Button --}}
                <div>
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-4 rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none text-sm font-black text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 focus:ring-indigo-500 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest">
                        MASUK KE DASHBOARD
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>