<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __("Dashboard") }}
        </h2>
    </x-slot>

    <div class="px-5 pt-5">
        <div class="w-full flex flex-wrap xl:flex-nowrap justify-center gap-3">
            <div class="card card-side shadow-xl bg-white text-gray-800 px-3 w-full md:w-1/4 lg:w-1/5">
                <div class="flex items-center">
                    <i class="ri-user-3-line text-5xl md:text-3xl lg:text-5xl"></i>
                    <div class="card-body">
                        <h2 class="card-title md:text-base">{{ $totalstaff }}</h2>
                        <p class="text-lg md:text-sm">Total Staff</p>
                    </div>
                </div>
            </div>
            <div class="card card-side shadow-xl bg-white text-gray-800 px-3 w-full md:w-1/4 lg:w-1/5">
                <div class="flex items-center">
                    <i class="ri-check-double-line text-5xl md:text-3xl lg:text-5xl"></i>
                    <div class="card-body">
                        <h2 class="card-title md:text-base">{{ $rekapPresensi->jml_kehadiran }}</h2>
                        <p class="text-lg md:text-sm">Staff Hadir</p>
                    </div>
                </div>
            </div>
            <div class="card card-side shadow-xl bg-white text-gray-800 px-3 w-full md:w-1/4 lg:w-1/5">
                <div class="flex items-center">
                    <i class="ri-heart-pulse-line text-5xl md:text-3xl lg:text-5xl"></i>
                    <div class="card-body">
                        <h2 class="card-title md:text-base">{{ $rekapPengajuanPresensi->jml_sakit }}</h2>
                        <p class="text-lg md:text-sm">Staff Sakit</p>
                    </div>
                </div>
            </div>
            <div class="card card-side shadow-xl bg-white text-gray-800 px-3 w-full md:w-1/4 lg:w-1/5">
                <div class="flex items-center">
                    <i class="ri-file-list-3-line text-5xl md:text-3xl lg:text-5xl"></i>
                    <div class="card-body">
                        <h2 class="card-title md:text-base">{{ $rekapPengajuanPresensi->jml_izin }}</h2>
                        <p class="text-lg md:text-sm">Staff Izin</p>
                    </div>
                </div>
            </div>
            <div class="card card-side shadow-xl bg-white text-gray-800 px-3 w-full md:w-1/4 lg:w-1/5">
                <div class="flex items-center">
                    <i class="ri-alarm-warning-line text-5xl md:text-3xl lg:text-5xl"></i>
                    <div class="card-body">
                        <h2 class="card-title md:text-base">{{ $rekapPresensi->jml_terlambat }}</h2>
                        <p class="text-lg md:text-sm">Staff Terlambat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-5 pt-5">
        <h3 class="text-lg font-semibold mb-4">Data Staff Chart</h3>
        <div class="max-w-xs mx-auto bg-white p-4 rounded shadow">
            <canvas id="staffDonutChart" width="250" height="250"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('staffDonutChart').getContext('2d');
        const staffDonutChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Sakit', 'Izin', 'Terlambat', 'Tidak Hadir'],
                datasets: [{
                    label: 'Staff Data',
                    data: [
                        {{ $rekapPresensi->jml_kehadiran }},
                        {{ $rekapPengajuanPresensi->jml_sakit }},
                        {{ $rekapPengajuanPresensi->jml_izin }},
                        {{ $rekapPresensi->jml_terlambat }},
                        {{ $totalstaff - $rekapPresensi->jml_kehadiran - $rekapPengajuanPresensi->jml_sakit - $rekapPengajuanPresensi->jml_izin - $rekapPresensi->jml_terlambat }}
                    ],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.7)',    // green for hadir
                        'rgba(239, 68, 68, 0.7)',    // red for sakit
                        'rgba(234, 179, 8, 0.7)',    // yellow for izin
                        'rgba(245, 158, 11, 0.7)',   // orange for terlambat
                        'rgba(107, 114, 128, 0.7)'   // gray for tidak hadir
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(239, 68, 68, 1)',
                        'rgba(234, 179, 8, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(107, 114, 128, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: false,
                    }
                }
            }
        });
    </script>
</x-app-layout>
