<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportRun extends Model
{
    use HasUlids;

    protected $primaryKey = 'report_run_id';

    protected $fillable = [
        'user_id',
        'period',
        'reference_date',
        'period_start',
        'period_end',
        'metrics',
        'breakdown',
    ];

    protected function casts(): array
    {
        return [
            'reference_date' => 'date',
            'period_start' => 'date',
            'period_end' => 'date',
            'metrics' => 'array',
            'breakdown' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
