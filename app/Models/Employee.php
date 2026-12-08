<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'email',
        'jabatan',
        'tim',
        'status',
    ];

    public function reports()
    {
        return $this->belongsToMany(Report::class, 'report_employee');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
