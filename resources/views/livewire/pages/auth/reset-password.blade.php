<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative">
    {{-- Header Section --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center relative z-10 px-4">
        <a href="/" wire:navigate class="inline-flex items-center space-x-2 group">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none group-hover:scale-110 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
            </div>
            <span class="text-3xl font-black tracking-tighter text-gray-900 dark:text-white uppercase">MATH<span class="text-indigo-600">APP.</span></span>
        </a>
        <h2 class="mt-6 text-2xl font-black text-gray-900 dark:text-white tracking-tight italic">Atur Ulang Kata Sandi</h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 font-medium leading-relaxed">
            Silakan masukkan kata sandi baru Anda di bawah ini untuk mengamankan kembali akun Anda.
        </p>
    </div>

    {{-- Form Section --}}
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        {{-- Glow Effect (Dark Mode Only) --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[2.5rem] blur opacity-0 dark:opacity-20 transition duration-1000"></div>

        <div class="relative bg-white dark:bg-gray-900 py-10 px-6 shadow-2xl shadow-indigo-100 dark:shadow-none sm:rounded-[2.5rem] sm:px-10 border border-gray-100 dark:border-gray-800 transition-all duration-300">
            
            <form wire:submit="resetPassword" class="space-y-6">
                {{-- Email Input (Read-only-ish vibe) --}}
                <div>
                    <label for="email" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Alamat Email</label>
                    <div class="mt-1">
                        <input wire:model="email" id="email" type="email" required autofocus 
                            class="appearance-none block w-full px-4 py-4 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="nama@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password Input --}}
                <div>
                    <label for="password" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Kata Sandi Baru</label>
                    <div class="mt-1">
                        <input wire:model="password" id="password" type="password" required 
                            class="appearance-none block w-full px-4 py-4 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Password Confirmation --}}
                <div>
                    <label for="password_confirmation" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Konfirmasi Kata Sandi</label>
                    <div class="mt-1">
                        <input wire:model="password_confirmation" id="password_confirmation" type="password" required 
                            class="appearance-none block w-full px-4 py-4 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-4 rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none text-sm font-black text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 focus:ring-indigo-500 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest">
                        SIMPAN PERUBAHAN
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Footer Security Note --}}
    <div class="mt-12 text-center">
        <p class="text-[10px] font-black text-gray-400 dark:text-gray-600 uppercase tracking-[0.2em] flex items-center justify-center gap-2">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Sistem Keamanan Berlapis MathApp
        </p>
    </div>
</div>