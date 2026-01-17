<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $guarded = ['id'];

    public function matakuliahs()
    {
        return $this->hasMany(Matakuliah::class, 'prodi_id');
    }
}
