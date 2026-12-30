<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['jabatan'])]
class Jabatan extends Model
{
    /**
     * Daftar pegawai yang memiliki jabatan ini.
     *
     * @return HasMany<Pegawai, $this>
     */
    public function pegawais(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'id_jabatan');
    }
}
