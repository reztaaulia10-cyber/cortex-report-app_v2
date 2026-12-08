<?php

namespace App\Http\Controllers;

use App\Exports\EmployeesExport;
use App\Models\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($request->tim, fn ($query, $tim) => $query->where('tim', $tim))
            ->orderBy('tim')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'tim' => ['required', 'in:PSI,AVIRO,Lainnya'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Engineer berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'tim' => ['required', 'in:PSI,AVIRO,Lainnya'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Engineer berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Engineer berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new EmployeesExport, 'daftar-employee-'.now()->format('Ymd-His').'.xlsx');
    }
}
