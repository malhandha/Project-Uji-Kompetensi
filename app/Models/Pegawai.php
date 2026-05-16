<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    //
/**     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'name',
        'pendidikan',
        'tanggal_lahir',
        'kelamin',
    ];

}
