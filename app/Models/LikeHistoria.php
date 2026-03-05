<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LikeHistoria extends Model
{
    protected $table = 'likes_historias';

    public $timestamps = false;

    protected $fillable = [
        'historia_id',
        'usuario_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function historia(): BelongsTo
    {
        return $this->belongsTo(HistoriaFeliz::class, 'historia_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
