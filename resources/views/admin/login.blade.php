<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Halaman login Panel Admin Sinar Utama Niaga Agro.">
    <title>Login Admin — Sinar Utama Niaga Agro</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-brand-950 font-sans text-slate-800 antialiased">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        {{-- Latar pertanian --}}
        <div
            class="absolute inset-0 scale-105 bg-cover bg-center"
            style="background-image: url('{{ asset('images/hero-padi.jpg') }}');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-br from-brand-950/95 via-brand-900/80 to-emerald-950/75" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 top-0 size-[28rem] rounded-full bg-brand-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-24 size-[30rem] rounded-full bg-sun-400/10 blur-3xl" aria-hidden="true"></div>

        <main class="relative z-10 mx-auto flex w-full max-w-6xl flex-1 flex-col items-center justify-center gap-10 px-4 py-10 sm:px-6 lg:flex-row lg:gap-16 lg:py-16">
            {{-- Branding --}}
            <section class="w-full max-w-xl text-center lg:text-left">
                <div class="inline-flex items-center gap-3 rounded-2xl bg-white/95 px-4 py-2.5 shadow-xl shadow-black/20 backdrop-blur">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Sinar Utama Niaga Agro" class="h-10 w-auto object-contain">
                </div>

                {{-- <span class="mt-6 inline-flex items-center gap-2 rounded-full border border-sun-200/70 bg-gradient-to-r from-sun-200 via-sun-300 to-sun-500 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-brand-950 shadow-lg shadow-sun-400/30">
                    <span class="size-1.5 rounded-full bg-brand-800"></span>
                    Panel Admin
                </span> --}}

                <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">
                    Kelola Bisnis Anda di Sini.
                </h1>
                <p class="mt-4 text-base leading-relaxed text-brand-100/90 sm:text-lg">
                    Pantau produk, stok, order, customer, hingga pengiriman dengan mudah dan rapi — bersama Sinar Utama Niaga Agro.
                </p>

            </section>

            {{-- Kartu login --}}
            <section class="w-full max-w-md">
                <div class="rounded-3xl border border-white/30 bg-white/95 p-7 shadow-2xl shadow-black/40 backdrop-blur-xl sm:p-9">
                    <div>
                       
                        <h2 class="mt-5 text-2xl font-bold tracking-tight text-slate-900">Masuk Panel Admin</h2>
                        <p class="mt-1.5 text-sm text-slate-500">Silakan masukkan username dan password Anda untuk melanjutkan.</p>
                    </div>

                    @if (session('status'))
                        <div class="mt-5 rounded-2xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-5 shrink-0" aria-hidden="true">
                                <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-5" novalidate>
                        @csrf

                        <div>
                            <label for="username" class="mb-2 block text-sm font-semibold text-slate-800">Username</label>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                    <path d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                <input
                                    id="username"
                                    name="username"
                                    type="text"
                                    value="{{ old('username') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    maxlength="100"
                                    placeholder="Masukkan username"
                                    class="w-full rounded-2xl border bg-slate-50 py-3.5 pl-12 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 {{ $errors->has('username') ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-slate-200 focus:border-brand-500 focus:ring-brand-500/15' }}"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-800">Password</label>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                    <path d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="w-full rounded-2xl border bg-slate-50 py-3.5 pl-12 pr-12 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 {{ $errors->has('password') ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-slate-200 focus:border-brand-500 focus:ring-brand-500/15' }}"
                                >
                                <button
                                    type="button"
                                    id="toggle-password"
                                    class="absolute right-3 top-1/2 inline-flex size-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500/30"
                                    aria-label="Tampilkan password"
                                    aria-pressed="false"
                                >
                                    <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
                                        <path d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z" />
                                        <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="hidden size-5" aria-hidden="true">
                                        <path d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label for="remember" class="flex cursor-pointer select-none items-center gap-2.5 text-sm font-medium text-slate-600">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="size-4 rounded border-slate-300 accent-brand-600"
                            >
                            Ingat saya di perangkat ini
                        </label>

                        <button
                            type="submit"
                            class="group inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-brand-700 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/30 transition hover:from-brand-700 hover:to-brand-800 hover:shadow-xl hover:shadow-brand-700/30 focus:outline-none focus:ring-4 focus:ring-brand-500/25 active:scale-[0.99]"
                        >
                            Masuk ke Panel Admin
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition group-hover:translate-x-0.5" aria-hidden="true">
                                <path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    <div class="mt-6 flex flex-col-reverse items-center justify-between gap-3 border-t border-slate-100 pt-5 text-xs text-slate-500 sm:flex-row">
                      
                        <span>&copy; {{ date('Y') }} Sinar Utama Niaga Agro</span>
                    </div>
                </div>

                <p class="mt-4 text-center text-xs font-medium text-brand-100/75">
                    Akses terbatas untuk administrator yang berwenang.
                </p>
            </section>
        </main>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('toggle-password');
            const password = document.getElementById('password');
            const iconEye = document.getElementById('icon-eye');
            const iconEyeOff = document.getElementById('icon-eye-off');

            if (!toggle || !password) {
                return;
            }

            toggle.addEventListener('click', function () {
                const isHidden = password.type === 'password';
                password.type = isHidden ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                iconEye.classList.toggle('hidden', isHidden);
                iconEyeOff.classList.toggle('hidden', !isHidden);
            });
        })();
    </script>
</body>
</html>
