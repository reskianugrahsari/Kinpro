<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class MasterPpk extends Model
{
    protected $table = 'master_ppk';
    protected $guarded = [];

    public function getNamaAttribute()
    {
        return $this->attributes['nama_ppk'] ?? ($this->attributes['nama'] ?? '');
    }

    public function getNipAttribute()
    {
        return $this->attributes['nip_ppk'] ?? ($this->attributes['nip'] ?? '');
    }

    public function setNamaAttribute($value)
    {
        $col = Schema::hasColumn($this->getTable(), 'nama_ppk') ? 'nama_ppk' : 'nama';
        $this->attributes[$col] = $value;
    }

    public function setNipAttribute($value)
    {
        $col = Schema::hasColumn($this->getTable(), 'nip_ppk') ? 'nip_ppk' : 'nip';
        $this->attributes[$col] = $value;
    }
}
