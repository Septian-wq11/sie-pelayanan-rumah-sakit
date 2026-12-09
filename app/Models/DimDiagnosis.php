<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DimDiagnosis extends Model
{
    protected $table = 'dim_diagnoses';

    protected $primaryKey = 'kode_drg';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_drg',
        'name_diagnosis',
        'keterangan_indonesia',
    ];

    public function factPelayanan(): HasMany
    {
        return $this->hasMany(FactPelayananInpatient::class, 'kode_drg', 'kode_drg');
    }
}
