<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportActivity extends Model
{
    protected $fillable = [
        'report_id',
        'deskripsi',
        'urutan',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
