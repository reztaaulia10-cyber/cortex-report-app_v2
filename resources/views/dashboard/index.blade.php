@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="row">
        @foreach ([['ring' => 'R1', 'color' => 'purple'], ['ring' => 'R2', 'color' => 'orange'], ['ring' => 'R3', 'color' => 'green']] as $item)
            @php $ring = $item['ring']; @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row align-items-center">
                            <div class="col-4 d-flex justify-content-start">
                                <div class="stats-icon {{ $item['color'] }}">
                                    <center>
                                        <i class="bi bi-hdd-network"></i>
                                    </center>
                                </div>
                            </div>
                            <div class="col-8">
                                <h6 class="text-muted font-semibold mb-1">Total Agent Installed &mdash; {{ $ring }}</h6>
                                <h4 class="font-extrabold mb-0">{{ number_format($summary[$ring]['total_installed']) }}</h4>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between text-muted small">
                            <span>Connected: <strong>{{ number_format($summary[$ring]['total_connected']) }}</strong></span>
                            <span>Disconnected: <strong>{{ number_format($summary[$ring]['total_disconnected']) }}</strong></span>
                        </div>
                        <a href="{{ route('reports.index', ['ring' => $ring]) }}" class="stretched-link small">Lihat report {{ $ring }} &rarr;</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <div class="stats-icon blue">
                                <center>
                                    <i class="bi bi-wifi justify-content-center"></i>
                                </center>
                            </div>
                        </div>
                        <div class="col-8">
                            <h6 class="text-muted font-semibold mb-1">Total Connected (semua ring)</h6>
                            <h4 class="font-extrabold mb-0">{{ number_format($grandTotalConnected) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row align-items-center">
                        <div class="col-4"><div class="stats-icon grey">
                            <center>
                                <i class="bi bi-wifi-off"></i>    
                            </center>
                            </div></div>
                        <div class="col-8">
                            <h6 class="text-muted font-semibold mb-1">Total Disconnected (semua ring)</h6>
                            <h4 class="font-extrabold mb-0">{{ number_format($grandTotalDisconnected) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row align-items-center">
                        <div class="col-4"><div class="stats-icon red">
                        <center><i class="bi bi-cpu"></i></center>
                        </div></div>
                        <div class="col-8">
                            <h6 class="text-muted font-semibold mb-1">Total Installed (semua ring)</h6>
                            <h4 class="font-extrabold mb-0">{{ number_format($grandTotalInstalled) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-bar-chart-fill me-1"></i> Perbandingan Total Installed per Ring</h4>
                </div>
                <div class="card-body">
                    <div id="chart-ring-comparison"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-graph-up me-1"></i> Tren Total Agent Installed</h4>
                </div>
                <div class="card-body">
                    <div id="chart-trend"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4><i class="bi bi-clock-history me-1"></i> Summary Report Terbaru</h4>
        </div>
        <div class="card-body px-0 py-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Ring</th>
                            <th>Judul</th>
                            <th>Total Installed</th>
                            <th>Dibuat Oleh</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reportTerbaru as $report)
                            <tr>
                                <td>{{ $report->tanggal->format('d/m/Y') }}</td>
                                <td><span class="badge bg-primary ring-badge">{{ $report->ring }}</span></td>
                                <td>{{ $report->judul }}</td>
                                <td>{{ number_format($report->total_agent_installed) }}</td>
                                <td>{{ $report->creator->name ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada summary report.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new ApexCharts(document.querySelector("#chart-ring-comparison"), {
            series: [{
                name: 'Total Installed',
                data: [
                    {{ $summary['R1']['total_installed'] }},
                    {{ $summary['R2']['total_installed'] }},
                    {{ $summary['R3']['total_installed'] }}
                ]
            }],
            chart: { type: 'bar', height: 280, toolbar: { show: false } },
            plotOptions: { bar: { distributed: true, borderRadius: 6, columnWidth: '45%' } },
            dataLabels: { enabled: false },
            legend: { show: false },
            colors: ['#696cff', '#ffb64d', '#2ed8b6'],
            xaxis: { categories: ['R1', 'R2', 'R3'] },
        }).render();

        new ApexCharts(document.querySelector("#chart-trend"), {
            series: [
                { name: 'R1', data: @json($trendDatasets['R1'] ?? []) },
                { name: 'R2', data: @json($trendDatasets['R2'] ?? []) },
                { name: 'R3', data: @json($trendDatasets['R3'] ?? []) },
            ],
            chart: { type: 'line', height: 280, toolbar: { show: false } },
            colors: ['#696cff', '#ffb64d', '#2ed8b6'],
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { categories: @json($trendLabels) },
        }).render();
    });
</script>
@endpush
