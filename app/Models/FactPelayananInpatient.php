<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactPelayananInpatient extends Model
{
    protected $table = 'fact_pelayanan_inpatients';

    protected $fillable = [
        'provider_id',
        'kode_drg',
        'total_discharges',
        'average_covered_charges',
        'average_total_payments',
        'average_medicare_payments',
        'total_tagihan_rs',
        'total_pembayaran_aktual',
        'selisih_tagihan',
    ];

    public function rumahSakit(): BelongsTo
    {
        return $this->belongsTo(DimRumahSakit::class, 'provider_id', 'provider_id');
    }

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(DimDiagnosis::class, 'kode_drg', 'kode_drg');
    }
}
