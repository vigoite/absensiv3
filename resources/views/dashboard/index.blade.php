@extends("dashboard.layouts.main")

@section("container")
    {{-- Kontainer Judul Dashboard --}}
    <div class="mb-6 px-3 py-4">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            Dashboard
        </h1>
    </div>

    <div>
        <div class="-mx-3 flex flex-wrap lg:gap-y-3">
            {{-- Card Jam Masuk Kerja --}}
            <div class="mb-6 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                <div class="dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600" style="min-height: 150px;">
                    <div class="flex-auto p-4">
                        <div class="-mx-3 flex flex-row">
                            <div class="w-2/3 max-w-full flex-none px-3">
                                <div>
                                    <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Jam Masuk Kerja</p>
                                    <h5 class="mb-2 font-bold dark:text-white">10:00 WIB</h5>
                                </div>
                            </div>
                            <div class="basis-1/3 px-3 text-right">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Jam Pulang Kerja --}}
            <div class="mb-6 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                <div class="dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600" style="min-height: 150px;">
                    <div class="flex-auto p-4">
                        <div class="-mx-3 flex flex-row">
                            <div class="w-2/3 max-w-full flex-none px-3">
                                <div>
                                    <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Jam Pulang Kerja</p>
                                    <h5 class="mb-2 font-bold dark:text-white">16:00 WIB</h5>
                                </div>
                            </div>
                            <div class="basis-1/3 px-3 text-right">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Masuk Kerja Hari Ini --}}
            <div class="mb-6 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                <div class="dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600" style="min-height: 150px;">
                    <div class="flex-auto p-4">
                        <div class="-mx-3 flex flex-row">
                            <div class="w-2/3 max-w-full flex-none px-3">
                                <div>
                                    <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Masuk Kerja Hari Ini</p>
                                    <h5 class="mb-2 font-bold dark:text-white">{{ $presensiHariIni != null ? date("H:i:s", strtotime($presensiHariIni->jam_masuk)) . " WIB" : "Belum Presensi" }}</h5>
                                    <p class="mb-0 dark:text-white dark:opacity-60">
                                        @if ($presensiHariIni != null)
                                            @if (date("H:i:s", strtotime($presensiHariIni->jam_masuk)) < date_create("10:00:00")->format("H:i:s"))
                                                <span class="text-sm font-bold leading-normal text-emerald-500 dark:text-emerald-300">Anda Datang Lebih Awal</span>
                                            @elseif (date("H:i:s", strtotime($presensiHariIni->jam_masuk)) > date_create("10:00:00")->format("H:i:s"))
                                                <span class="text-sm font-bold leading-normal text-red-600 dark:text-red-300">Anda Datang Terlambat</span>
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="basis-1/3 px-3 text-right">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Pulang Kerja Hari Ini --}}
            <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:w-1/4">
                {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                <div class="dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600" style="min-height: 150px;">
                    <div class="flex-auto p-4">
                        <div class="-mx-3 flex flex-row">
                            <div class="w-2/3 max-w-full flex-none px-3">
                                <div>
                                    <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Pulang Kerja Hari Ini</p>
                                    <h5 class="mb-2 font-bold dark:text-white">{{ $presensiHariIni != null && $presensiHariIni->jam_keluar != null ? date("H:i:s", strtotime($presensiHariIni->jam_keluar)) . " WIB" : "Belum Presensi" }}</h5>
                                    <p class="mb-0 dark:text-white dark:opacity-60">
                                        @if ($presensiHariIni != null && $presensiHariIni->jam_keluar != null)
                                            @if (date("H:i:s", strtotime($presensiHariIni->jam_keluar)) < date_create("16:00:00")->format("H:i:s"))
                                                <span class="text-sm font-bold leading-normal text-red-600 dark:text-red-300">Anda Pulang Lebih Awal</span>
                                            @elseif (date("H:i:s", strtotime($presensiHariIni->jam_keluar)) > date_create("16:00:00")->format("H:i:s"))
                                                <span class="text-sm font-bold leading-normal text-emerald-500 dark:text-emerald-300">Anda Pulang Lebih Lama</span>
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="basis-1/3 px-3 text-right">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="-mx-3 mt-6 flex flex-wrap">
            <div class="mb-6 mt-0 w-full max-w-full px-3">
                {{-- Kontainer Utama Riwayat Presensi --}}
                {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                <div class="dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600">
                    <div class="rounded-t-4 mb-0 p-4 pb-0">
                        <div class="flex justify-between">
                            <h6 class="mb-2 dark:text-white">Riwayat Presensi Bulan <span class="font-bold">{{ date("F") }}</span></h6>
                        </div>
                    </div>

                    <div class="mb-5 flex flex-wrap">
                        {{-- Card Hadir --}}
                        <div class="mb-3 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                             {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                            <div class="dark:bg-slate-900 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600">
                                <div class="flex-auto p-4">
                                    <div class="-mx-3 flex flex-row">
                                        <div class="w-2/3 max-w-full flex-none px-3">
                                            <div>
                                                <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Hadir</p>
                                                <h5 class="mb-2 font-bold dark:text-white">{{ $rekapPresensi->jml_kehadiran }}</h5>
                                            </div>
                                        </div>
                                        <div class="basis-1/3 px-3 text-right">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Sakit --}}
                        <div class="mb-3 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                             {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                            <div class="dark:bg-slate-900 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600">
                                <div class="flex-auto p-4">
                                    <div class="-mx-3 flex flex-row">
                                        <div class="w-2/3 max-w-full flex-none px-3">
                                            <div>
                                                <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Sakit</p>
                                                <h5 class="mb-2 font-bold dark:text-white">{{ $rekapPengajuanPresensi->jml_sakit }}</h5>
                                            </div>
                                        </div>
                                        <div class="basis-1/3 px-3 text-right">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Izin --}}
                         <div class="mb-3 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                             {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                            <div class="dark:bg-slate-900 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600">
                                <div class="flex-auto p-4">
                                    <div class="-mx-3 flex flex-row">
                                        <div class="w-2/3 max-w-full flex-none px-3">
                                            <div>
                                                <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Izin</p>
                                                <h5 class="mb-2 font-bold dark:text-white">{{ $rekapPengajuanPresensi->jml_izin }}</h5>
                                            </div>
                                        </div>
                                        <div class="basis-1/3 px-3 text-right">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Terlambat --}}
                        <div class="mb-3 w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
                            {{-- Menggunakan border-2 untuk stroke lebih tebal --}}
                            <div class="dark:bg-slate-900 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-2 border-gray-300 bg-white bg-clip-border shadow-xl dark:border-gray-600">
                                <div class="flex-auto p-4">
                                    <div class="-mx-3 flex flex-row">
                                        <div class="w-2/3 max-w-full flex-none px-3">
                                            <div>
                                                <p class="mb-0 font-sans text-sm font-semibold uppercase leading-normal dark:text-white dark:opacity-60">Terlambat</p>
                                                <h5 class="mb-2 font-bold dark:text-white">{{ $rekapPresensi->jml_terlambat ? $rekapPresensi->jml_terlambat : 0 }}</h5>
                                            </div>
                                        </div>
                                        <div class="basis-1/3 px-3 text-right">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection