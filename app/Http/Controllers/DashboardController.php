<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $rings = ['R1', 'R2', 'R3'];
        $summary = [];

        foreach ($rings as $ring) {
            $latest = Report::ring($ring)->latest('tanggal')->first();

            $summary[$ring] = [
                'total_installed' => $latest->total_agent_installed ?? 0,
                // 'total_installed' => (int) Report::ring($ring)->sum('total_agent_installed'),
                'total_connected' => $latest->total_agent_connected ?? 0,
                'total_disconnected' => $latest->total_agent_disconnected ?? 0,
                'jumlah_report' => Report::ring($ring)->count(),
                'update_terakhir' => $latest->tanggal ?? null,
            ];
        }

        $grandTotalInstalled = array_sum(array_column($summary, 'total_installed'));
        $grandTotalConnected = array_sum(array_column($summary, 'total_connected'));
        $grandTotalDisconnected = array_sum(array_column($summary, 'total_disconnected'));

        $riwayat = Report::orderBy('tanggal')
            ->get(['ring', 'tanggal', 'total_agent_installed', 'total_agent_connected', 'total_agent_disconnected']);

        $trendLabels = $riwayat->pluck('tanggal')
            ->map(fn ($tanggal) => $tanggal->format('d/m/Y'))
            ->unique()
            ->values();

        $trendDatasets = [];
        foreach ($rings as $ring) {
            $perTanggal = $riwayat->where('ring', $ring)->keyBy(fn ($r) => $r->tanggal->format('d/m/Y'));

            $trendDatasets[$ring] = $trendLabels
                ->map(fn ($label) => optional($perTanggal->get($label))->total_agent_installed ?? null)
                ->values();
        }

        $reportTerbaru = Report::with('creator')->latest('tanggal')->take(6)->get();

        return view('dashboard.index', compact(
            'summary',
            'grandTotalInstalled',
            'grandTotalConnected',
            'grandTotalDisconnected',
            'trendLabels',
            'trendDatasets',
            'reportTerbaru'
        ));
    }
}
