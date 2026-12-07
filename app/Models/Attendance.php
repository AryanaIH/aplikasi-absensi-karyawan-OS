<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'site_id',
        'attendance_date',
        'clock_in_at',
        'clock_out_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'clock_in_at' => 'datetime',
            'clock_out_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Format total durasi kerja ketika jam masuk dan pulang tersedia.
     */
    public function workDuration(): ?string
    {
        if (! $this->clock_in_at || ! $this->clock_out_at) {
            return null;
        }

        $totalMinutes = (int) $this->clock_in_at->diffInMinutes($this->clock_out_at);
        $hours = intdiv($totalMinutes, 60);
        $minutes = $totalMinutes % 60;

        return sprintf('%dj %dm', $hours, $minutes);
    }

    public function statusLabel(): string
    {
        if ($this->clock_in_at && $this->clock_out_at) {
            return 'Selesai';
        }

        if ($this->clock_in_at) {
            return 'Sedang Bertugas';
        }

        return 'Belum Masuk';
    }
}
