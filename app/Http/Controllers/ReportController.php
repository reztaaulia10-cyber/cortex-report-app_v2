<?php

namespace App\Http\Controllers;

use App\Exports\ReportsExport;
use App\Models\Employee;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::with(['creator', 'employees'])
            ->when($request->ring, fn ($query, $ring) => $query->where('ring', $ring))
            ->when($request->search, fn ($query, $search) => $query->where('judul', 'like', "%{$search}%"))
            ->when($request->dari, fn ($query, $dari) => $query->whereDate('tanggal', '>=', $dari))
            ->when($request->sampai, fn ($query, $sampai) => $query->whereDate('tanggal', '<=', $sampai))
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $employees = Employee::aktif()->orderBy('tim')->orderBy('nama')->get();

        return view('reports.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $report = Report::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        $report->employees()->sync($request->input('employees', []));
        $this->syncActivities($report, $request->input('activities', []));

        return redirect()->route('reports.index')->with('success', 'Summary report berhasil disimpan.');
    }

    public function show(Report $report)
    {
        $report->load(['employees', 'activities', 'creator']);

        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        $report->load(['employees', 'activities']);
        $employees = Employee::aktif()->orderBy('tim')->orderBy('nama')->get();

        return view('reports.edit', compact('report', 'employees'));
    }

    public function update(Request $request, Report $report)
    {
        $validated = $this->validated($request);

        $report->update($validated);
        $report->employees()->sync($request->input('employees', []));
        $this->syncActivities($report, $request->input('activities', []));

        return redirect()->route('reports.index')->with('success', 'Summary report berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Summary report berhasil dihapus.');
    }

    public function exportPdf(Report $report)
    {
        $report->load(['employees', 'activities', 'creator']);

        $pdf = Pdf::loadView('reports.pdf', compact('report'));

        return $pdf->download('summary-report-'.$report->ring.'-'.$report->tanggal->format('Ymd').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new ReportsExport($request->only(['ring', 'dari', 'sampai'])),
            'summary-report-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ring' => ['required', 'in:R1,R2,R3'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'total_agent_connected' => ['nullable', 'integer', 'min:0'],
            'total_agent_disconnected' => ['nullable', 'integer', 'min:0'],
            'total_agent_installed' => ['nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
            'employees' => ['nullable', 'array'],
            'employees.*' => ['exists:employees,id'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['nullable', 'string'],
        ]);
    }

    private function syncActivities(Report $report, array $activities): void
    {
        $report->activities()->delete();

        foreach (array_values(array_filter($activities)) as $index => $deskripsi) {
            $report->activities()->create([
                'deskripsi' => $deskripsi,
                'urutan' => $index,
            ]);
        }
    }
}
