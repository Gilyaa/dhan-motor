@extends('layouts.pimpinan')

@section('page_title', 'Dashboard Pimpinan')

@section('content')
<div
    id="chart-data"
    data-penjualan-bulan='@json($penjualanPerBulan)'
    data-status-penjualan='@json($statusPenjualan)'
    data-penjualan-merek='@json($penjualanPerMerek)'
></div>

<div class="space-y-6">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Total Mobil</p>
            <h3 class="mt-3 text-3xl font-bold text-slate-900">{{ $totalMobil }}</h3>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Total Penjualan</p>
            <h3 class="mt-3 text-3xl font-bold text-slate-900">{{ $totalPenjualan }}</h3>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Total Omzet</p>
            <h3 class="mt-3 text-3xl font-bold text-slate-900">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h3 class="mb-4 text-lg font-bold text-slate-900">Penjualan Per Bulan</h3>
            <canvas id="penjualanPerBulanChart" height="120"></canvas>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h3 class="mb-4 text-lg font-bold text-slate-900">Status Penjualan</h3>
            <canvas id="statusPenjualanChart" height="120"></canvas>
        </div>
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h3 class="mb-4 text-lg font-bold text-slate-900">Penjualan per Merek Mobil</h3>
        <canvas id="penjualanPerMerekChart" height="110"></canvas>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Mobil Terbaru</h3>
                <a href="{{ route('pimpinan.mobil.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    Lihat Semua
                </a>
            </div>

            <div class="space-y-4">
                @forelse($mobilTerbaru as $mobil)
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $mobil->merek }} {{ $mobil->tipe }}</p>
                            <p class="text-sm text-slate-500">{{ $mobil->tahun }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-slate-800">Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}</p>
                            <p class="text-sm text-slate-500">{{ ucfirst($mobil->status) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data mobil.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Penjualan Terbaru</h3>
                <a href="{{ route('pimpinan.penjualan.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    Lihat Semua
                </a>
            </div>

            <div class="space-y-4">
                @forelse($penjualanTerbaru as $penjualan)
                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-slate-800">{{ $penjualan->kode_penjualan }}</p>
                            <p class="text-sm text-slate-500">{{ $penjualan->tanggal_penjualan }}</p>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">
                            {{ $penjualan->mobil->merek ?? '-' }} {{ $penjualan->mobil->tipe ?? '' }} - {{ $penjualan->pelanggan->nama ?? '-' }}
                        </p>
                        <p class="mt-2 font-semibold text-emerald-700">
                            Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
<div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <form action="{{ route('pimpinan.dashboard') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-5">
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal Awal</label>
            <input type="date" name="start_date" value="{{ $startDate }}"
                class="w-full rounded-xl border border-slate-300 px-4 py-2 focus:border-emerald-500 focus:outline-none">
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}"
                class="w-full rounded-xl border border-slate-300 px-4 py-2 focus:border-emerald-500 focus:outline-none">
        </div>

        <div class="flex items-end">
            <button type="submit"
                class="w-full rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                Filter
            </button>
        </div>

        <div class="flex items-end">
            <a href="{{ route('pimpinan.laporan.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="w-full rounded-xl bg-rose-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-rose-700">
                Download PDF
            </a>
        </div>

        <div class="flex items-end">
            <a href="{{ route('pimpinan.laporan.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="w-full rounded-xl bg-emerald-800 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-emerald-900">
                Download Excel / CSV
            </a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartDataElement = document.getElementById('chart-data');

    const rawPenjualanPerBulan = JSON.parse(chartDataElement.dataset.penjualanBulan || '[]');
    const rawStatusPenjualan = JSON.parse(chartDataElement.dataset.statusPenjualan || '[]');
    const rawPenjualanPerMerek = JSON.parse(chartDataElement.dataset.penjualanMerek || '[]');

    const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const dataPenjualanPerBulan = new Array(12).fill(0);

    rawPenjualanPerBulan.forEach(function(item) {
        dataPenjualanPerBulan[item.bulan - 1] = item.total;
    });

    new Chart(document.getElementById('penjualanPerBulanChart'), {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Jumlah Penjualan',
                data: dataPenjualanPerBulan,
                backgroundColor: '#059669',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('statusPenjualanChart'), {
        type: 'pie',
        data: {
            labels: rawStatusPenjualan.map(function(item) {
                return item.status;
            }),
            datasets: [{
                data: rawStatusPenjualan.map(function(item) {
                    return item.total;
                }),
                backgroundColor: ['#f59e0b', '#10b981', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    new Chart(document.getElementById('penjualanPerMerekChart'), {
        type: 'bar',
        data: {
            labels: rawPenjualanPerMerek.map(function(item) {
                return item.merek;
            }),
            datasets: [{
                label: 'Jumlah Terjual',
                data: rawPenjualanPerMerek.map(function(item) {
                    return item.total;
                }),
                backgroundColor: '#0f766e',
                borderRadius: 8
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection