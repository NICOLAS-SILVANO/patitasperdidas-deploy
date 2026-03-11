<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoMascota extends Model
{
    protected $table = 'fotos_mascotas';

    public $timestamps = false;

    protected $fillable = [
        'mascota_id',
        'url_foto',
        'orden',
        'es_principal',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'es_principal' => 'boolean',
            'orden' => 'integer',
        ];
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }
}
