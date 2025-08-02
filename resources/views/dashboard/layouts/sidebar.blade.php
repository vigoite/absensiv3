<nav class="dark:bg-slate-850 ease-nav-brand z-990 fixed top-0 left-0 right-0 flex items-center justify-between bg-white px-6 py-3 shadow-xl dark:shadow-none rounded-b-2xl border-0 antialiased transition duration-200"> 
    <div class="flex items-center space-x-4">
        <a href="{{ route('staff.dashboard') }}" class="flex items-center space-x-2 text-sm text-slate-700 dark:text-white">
            <img src="{{ asset('img/logo.png') }}" class="ease-nav-brand inline h-8 w-auto max-w-full transition-all duration-200 dark:hidden" alt="main_logo" />
            <img src="{{ asset('img/logo.png') }}" class="ease-nav-brand hidden h-8 w-auto max-w-full transition-all duration-200 dark:inline" alt="main_logo" />
            <span class="ease-nav-brand font-semibold transition-all duration-200">Hadirfkip</span>
        </a>
    </div>

<ul class="flex space-x-24 mb-0 pl-0">
        <li>
            <a class="flex items-center px-3 py-2 text-sm transition-colors dark:text-white dark:opacity-80 {{ Request::routeIs(['staff.dashboard']) ? 'rounded-lg font text-slate-700 bg-blue-500/13' : '' }}" href="{{ route('staff.dashboard') }}">
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a class="flex items-center px-3 py-2 text-sm transition-colors dark:text-white dark:opacity-80 {{ Request::routeIs(['staff.presensi']) ? 'rounded-lg font text-slate-700 bg-blue-500/13' : '' }}" href="{{ route('staff.presensi') }}">
                <span>Presensi</span>
            </a>
        </li>

        <li>
            <a class="flex items-center px-3 py-2 text-sm transition-colors dark:text-white dark:opacity-80 {{ Request::routeIs(['staff.history']) ? 'rounded-lg font text-slate-700 bg-blue-500/13' : '' }}" href="{{ route('staff.history') }}">
                <span>History</span>
            </a>
        </li>

        <li>
            <a class="flex items-center px-3 py-2 text-sm transition-colors dark:text-white dark:opacity-80 {{ Request::routeIs(['staff.izin', 'staff.izin.create']) ? 'rounded-lg font text-slate-700 bg-blue-500/13' : '' }}" href="{{ route('staff.izin') }}">
                <span>Izin</span>
            </a>
        </li>

        <li>
            <a class="flex items-center px-3 py-2 text-sm transition-colors dark:text-white dark:opacity-80 {{ Request::routeIs(['staff.profile']) ? 'rounded-lg font text-slate-700 bg-blue-500/13' : '' }}" href="{{ route('staff.profile') }}">
                <span>Profile</span>
            </a>
        </li>
    </ul>

    <form method="POST" action="{{ route('logout.auth') }}" class="flex items-center">
        @csrf
        <button type="submit" class="flex items-center px-3 py-2 text-sm transition-colors dark:text-white dark:opacity-80">
            <span>Logout</span>
        </button>
    </form>
</nav>
