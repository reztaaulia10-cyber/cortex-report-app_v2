<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;

class EmployeesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection(): Collection
    {
        return Employee::orderBy('tim')->orderBy('nama')->get();
    }

    public function headings(): array
    {
        return ['Nama', 'Email', 'Jabatan', 'Tim', 'Status'];
    }

    public function map($employee): array
    {
        return [
            $employee->nama,
            $employee->email,
            $employee->jabatan,
            $employee->tim,
            ucfirst($employee->status),
        ];
    }
}
