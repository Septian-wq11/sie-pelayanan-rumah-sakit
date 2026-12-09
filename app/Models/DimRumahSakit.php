<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DimRumahSakit extends Model
{
    protected $table = 'dim_rumah_sakits';

    protected $primaryKey = 'provider_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'provider_id',
        'provider_name',
        'provider_street_address',
        'provider_city',
        'provider_state',
        'provider_zip_code',
        'hrr_description',
    ];

    public function factPelayanan(): HasMany
    {
        return $this->hasMany(FactPelayananInpatient::class, 'provider_id', 'provider_id');
    }
}
