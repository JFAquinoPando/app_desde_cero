<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'municipal_area_id',
        'recipient_email',
        'delivery_status',
        'sent_at',
        'error_message',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function municipalArea(): BelongsTo
    {
        return $this->belongsTo(MunicipalArea::class);
    }
}
