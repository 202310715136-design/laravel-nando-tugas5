<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    // Nama tabel (optional, karena sudah otomatis "genres")
    protected $table = 'genres';

    // Primary key (optional, default = id)
    protected $primaryKey = 'id';

    // Kolom yang boleh diisi (WAJIB untuk create)
    protected $fillable = [
        'name'
    ];

    // Aktifkan timestamps (default true, tapi biar jelas)
    public $timestamps = true;
}