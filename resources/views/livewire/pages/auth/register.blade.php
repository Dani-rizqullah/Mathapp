<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $secret_code = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Logika Pintu Rahasia
        $isAdmin = $this->secret_code === env('ADMIN_SECRET_CODE');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_admin' => $isAdmin,
        ]);

        event(new Registered($user));
        Auth::login($user);

        if ($isAdmin) {
            $this->redirect('/admin', navigate: true);
        } else {
            $this->redirect(route('dashboard', absolute: false), navigate: true);
        }
    }
}; ?>

<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative">
    {{-- Header Section --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center relative z-10 px-4">
        <a href="/" wire:navigate class="inline-flex items-center space-x-2 group">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-none group-hover:scale-110 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
            <span class="text-3xl font-black tracking-tighter text-gray-900 dark:text-white uppercase">MATH<span class="text-indigo-600">APP.</span></span>
        </a>
        <h2 class="mt-6 text-2xl font-black text-gray-900 dark:text-white tracking-tight italic">Buat Akun Baru</h2>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 font-medium">
            Sudah punya akun? 
            <a href="{{ route('login') }}" wire:navigate class="font-black text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition border-b-2 border-transparent hover:border-indigo-500">
                Masuk di sini
            </a>
        </p>
    </div>

    {{-- Form Section --}}
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        {{-- Glow effect --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[2.5rem] blur opacity-0 dark:opacity-20 transition duration-1000"></div>
        
        <div class="relative bg-white dark:bg-gray-900 py-10 px-6 shadow-2xl shadow-indigo-100 dark:shadow-none sm:rounded-[2.5rem] sm:px-10 border border-gray-100 dark:border-gray-800 transition-all duration-300">
            
            <form wire:submit="register" class="space-y-5">
                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input wire:model="name" id="name" type="text" required autofocus 
                        class="appearance-none block w-full px-4 py-3.5 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                        placeholder="Nama asli Anda">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Alamat Email</label>
                    <input wire:model="email" id="email" type="email" required 
                        class="appearance-none block w-full px-4 py-3.5 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                        placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Kata Sandi</label>
                        <input wire:model="password" id="password" type="password" required 
                            class="appearance-none block w-full px-4 py-3.5 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="••••••••">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2">Konfirmasi</label>
                        <input wire:model="password_confirmation" id="password_confirmation" type="password" required 
                            class="appearance-none block w-full px-4 py-3.5 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent sm:text-sm transition-all duration-200 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-white focus:bg-white dark:focus:bg-gray-800"
                            placeholder="••••••••">
                    </div>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1" />

                {{-- Admin Code Box --}}
                <div class="mt-4 p-5 bg-indigo-50 dark:bg-indigo-900/20 rounded-[1.5rem] border-2 border-dashed border-indigo-200 dark:border-indigo-800 transition-colors">
                    <label for="secret_code" class="block text-xs font-black text-indigo-900 dark:text-indigo-400 uppercase tracking-wide mb-2">Kode Akses Guru (Opsional)</label>
                    <input wire:model="secret_code" id="secret_code" type="text" 
                        class="block w-full px-4 py-2 border border-white dark:border-gray-800 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm transition-all duration-200 bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                        placeholder="Kode khusus Guru">
                    <p class="mt-3 text-[10px] text-indigo-500 dark:text-indigo-400/70 leading-relaxed italic">
                        <span class="font-black">INFO:</span> Isi hanya jika Anda seorang pendidik untuk mendapatkan akses panel kontrol. kode sudah di tetapkan oleh administrator sistem.
                    </p>
                </div>

                {{-- Submit --}}
                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center py-4 px-4 rounded-2xl shadow-xl shadow-indigo-100 dark:shadow-none text-sm font-black text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 focus:ring-indigo-500 transition-all duration-300 transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest">
                        DAFTAR SEKARANG
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>