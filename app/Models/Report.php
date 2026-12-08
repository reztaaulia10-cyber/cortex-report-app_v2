<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'ring',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'total_agent_connected',
        'total_agent_disconnected',
        'total_agent_installed',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function activities()
    {
        return $this->hasMany(ReportActivity::class)->orderBy('urutan');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'report_employee');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeRing($query, string $ring)
    {
        return $query->where('ring', $ring);
    }

    public function getTotalAgentAttribute(): int
    {
        return $this->total_agent_connected + $this->total_agent_disconnected;
    }
}
