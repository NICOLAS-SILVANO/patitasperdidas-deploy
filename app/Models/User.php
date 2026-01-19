<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'usuarios';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_usuario';

    /**
     * The attributes that should be used for timestamps.
     *
     * @var array
     */
    const CREATED_AT = 'fecha_registro';

    const UPDATED_AT = 'fecha_actualizacion';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombres',
        'apellidos',
        'correo_electronico',
        'contrasena',
        'id_google',
        'id_facebook',
        'curp',
        'codigo_postal',
        'foto_perfil',
        'avatar_url',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'correo_verificado_en' => 'datetime',
            'contrasena' => 'hashed',
            'fecha_registro' => 'datetime',
            'fecha_actualizacion' => 'datetime',
        ];
    }

    /**
     * Get the name attribute (for backwards compatibility).
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return $this->nombres.' '.$this->apellidos;
    }

    /**
     * Get the email attribute (for backwards compatibility).
     *
     * @return string
     */
    public function getEmailAttribute()
    {
        return $this->correo_electronico;
    }
}
