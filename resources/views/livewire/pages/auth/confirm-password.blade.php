<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative">
    {{-- Header Section --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center relative z-10">
        <div class="inline-flex items-center space-x-2 mb-4 group">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none group-hover:rotate-12 transition-transform duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 11v5m0 0v5m0-5h5m-5 0H7m11-1a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <span class="text-3xl font-black tracking-tighter text-gray-900 dark:text-white uppercase">MATH<span class="text-indigo-600">APP.</span></span>
        </div>
        <h2 class="text-2xl font-black text-gray-900 dark:text-white tracking-tight italic">Konfirmasi Keamanan</h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 font-medium px-8 leading-relaxed">
            Ini adalah area aman. Silakan masukkan kata sandi Anda sebelum melanjutkan.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        {{-- Glow Effect --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[2.5rem] blur opacity-0 dark:opacity-20 transition duration-1000"></div>

        <div class="relative bg-white dark:bg-gray-900 py-10 px-6 shadow-2xl shadow-indigo-100 dark:shadow-none sm:rounded-[2.5rem] sm:px-10 border border-gray-100 dark:border-gray-800 transition-all duration-300">
            
            {{-- Shield Icon Visual --}}
            <div class="mb-8 flex justify-center">
                <div class="bg-indigo-50 dark:bg-indigo-900/30 p-5 rounded-3xl border border-indigo-100 dark:border-indigo-800 group transition-all duration-500 hover:bg-indigo-600">
                    <svg class="w-10 h-10 text-indigo-600 dark:text-indigo-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
            </div>

            <form wire:submit="confirmPassword" class="space-y-6">
                <div>
                    <label for="password" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Kata Sandi</label>
                    <div class="mt-1">
                        <input wire:model="password" id="password" type="password" required 
                            class="appearance-none block w-full px-4 py-4 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-4 rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none text-sm font-black text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 focus:ring-indigo-500 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest">
                        {{ __('Konfirmasi') }}
                    </button>
                </div>
            </form>
        </div>
        
        <div class="mt-8 text-center">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-black text-gray-400 dark:text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all group">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Batal dan Kembali
            </a>
        </div>
    </div>
</div>