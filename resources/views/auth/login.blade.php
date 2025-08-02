<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/logo.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}" />

    @include('dashboard.layouts.link')


    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body class="leading-default m-0 bg-white text-start font-sans text-base font-normal text-slate-500 antialiased">

    {{-- LINK DASHBOARD DIPINDAHKAN KE SINI DENGAN POSISI ABSOLUT --}}
    <div class="absolute top-0 left-0 z-10 p-4"> {{-- Atur padding sesuai selera (p-4, p-6, dll) --}}
        <a href="{{ url('/') }}" class="text-sm font-semibold text-blue-600 hover:underline">
            Dashboard
        </a>
    </div>

    <main class="mt-0 transition-all duration-200 ease-in-out">
        <section>
            {{-- Container utama dengan padding agar card tidak menempel tepi --}}
            <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-cover bg-center p-6">
                {{-- <span class="absolute top-0 left-0 h-full w-full bg-center bg-cover bg-gradient-to-tl from-blue-500 to-violet-500 opacity-60"></span> --}} {{-- Latar belakang gradien opsional --}}
                <div class="z-1 container"> {{-- z-1 agar card bisa dibawah link dashboard jika perlu --}}
                    <div class="-mx-3 flex flex-wrap justify-center">
                        <div class="md:flex-0 mx-auto flex w-full max-w-full shrink-0 flex-col px-3 md:w-7/12 lg:mx-0 lg:w-5/12 xl:w-4/12">
                            <div class="lg:py4 relative flex min-w-0 flex-col break-words rounded-2xl border-0 bg-white bg-clip-border shadow-xl dark:bg-gray-950">
                                <div class="mb-0 p-6 pb-0">
                                    {{-- Hapus link dashboard dari sini --}}
                                    {{-- <div class="mb-4 text-right">
                                        <a href="{{ url('/') }}" class="text-sm font-semibold text-blue-600 hover:underline">
                                            Dashboard
                                        </a>
                                    </div> --}}

                                    <h4 class="font-bold">Login</h4>
                                    <p class="mb-0">Enter your email and password to sign in</p>
                                </div>
                                <div class="flex-auto p-6">

                                    <x-auth-session-status class="mb-4" :status="session('status')" />

                                    {{-- Form Login --}}
                                    <form role="form" method="POST" action="{{ route('login') }}">
                                        @csrf

                                        {{-- Input Email --}}
                                        <div class="mb-4">
                                            <x-text-input id="email"
                                                            name="email"
                                                            type="email"
                                                            :value="old('email')"
                                                            required
                                                            autofocus
                                                            autocomplete="username"
                                                            placeholder="{{ __('Email') }}"
                                                            class="focus:shadow-primary-outline dark:bg-gray-950 dark:placeholder:text-white/80 dark:text-white/80 leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding p-3 text-sm font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-fuchsia-300 focus:outline-none" />
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                        </div>

                                        {{-- Input Password --}}
                                        <div class="mb-4">
                                            <x-text-input id="password"
                                                            name="password"
                                                            type="password"
                                                            required
                                                            autocomplete="current-password"
                                                            placeholder="{{ __('Password') }}"
                                                            class="focus:shadow-primary-outline dark:bg-gray-950 dark:placeholder:text-white/80 dark:text-white/80 leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding p-3 text-sm font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-fuchsia-300 focus:outline-none" />
                                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                        </div>

                                        {{-- Remember Me --}}
                                        <div class="min-h-6 mb-0.5 flex items-center text-left">
                                            <input id="remember_me" name="remember" type="checkbox" class="checkbox checkbox-sm rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"/>
                                            <label class="ml-2 cursor-pointer select-none text-sm font-normal text-slate-700 dark:text-gray-300" for="remember_me">{{ __('Remember me') }}</label>
                                        </div>

                                        {{-- Tombol Login --}}
                                        <div class="text-center">
                                            <button type="submit" class="active:opacity-85 hover:shadow-xs tracking-tight-rem bg-150 bg-x-25 mb-0 mt-6 inline-block w-full cursor-pointer rounded-lg border-0 bg-blue-500 px-16 py-3.5 text-center align-middle text-sm font-bold leading-normal text-white shadow-md transition-all ease-in hover:-translate-y-px">
                                                {{ __('Log in') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                {{-- Footer Card (jika ada) --}}
                                {{-- <div class="border-black/12.5 rounded-b-2xl border-t-0 border-solid p-6 px-1 pt-0 text-center sm:px-6">...</div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('dashboard.layouts.script')
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>