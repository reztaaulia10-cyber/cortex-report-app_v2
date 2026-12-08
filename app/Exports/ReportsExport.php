<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;


class ReportsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function collection(): Collection
    {
        return Report::with('creator')
            ->when($this->filters['ring'] ?? null, fn ($q, $ring) => $q->where('ring', $ring))
            ->when($this->filters['dari'] ?? null, fn ($q, $dari) => $q->whereDate('tanggal', '>=', $dari))
            ->when($this->filters['sampai'] ?? null, fn ($q, $sampai) => $q->whereDate('tanggal', '<=', $sampai))
            ->orderBy('tanggal')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal', 'Ring', 'Judul', 'Waktu Mulai', 'Waktu Selesai',
            'Total Connected', 'Total Disconnected', 'Total Installed', 'Dibuat Oleh',
        ];
    }

    public function map($report): array
    {
        return [
            $report->tanggal->format('d/m/Y'),
            $report->ring,
            $report->judul,
            $report->waktu_mulai,
            $report->waktu_selesai,
            $report->total_agent_connected,
            $report->total_agent_disconnected,
            $report->total_agent_installed,
            $report->creator->name ?? '-',
        ];
    }
}
