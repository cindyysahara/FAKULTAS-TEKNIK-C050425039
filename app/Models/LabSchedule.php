<?php

namespace App\Models;

use Database\Factories\LabScheduleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['laboratory_id', 'activity', 'borrower', 'date', 'start_time', 'end_time', 'status'])]
class LabSchedule extends Model
{
    /** @use HasFactory<LabScheduleFactory> */
    use HasFactory;

    public const STATUS_TERJADWAL = 'terjadwal';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_BATAL = 'batal';

    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }

    /**
     * Jadwal batal diabaikan saat pengecekan bentrok maupun tampilan aktif.
     *
     * @param Builder<LabSchedule> $query
     * @return Builder<LabSchedule>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_BATAL);
    }

    /**
     * @param Builder<LabSchedule> $query
     * @return Builder<LabSchedule>
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_TERJADWAL)
            ->where('date', '>=', now()->toDateString());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}
