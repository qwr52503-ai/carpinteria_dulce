<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $authPasswordName = 'contrasena';

    protected $rememberTokenName = '';

    protected $fillable = [
        'nombre',
        'apellidos',
        'correo',
        'contrasena',
        'rol',
        'fecha_registro',
    ];

    protected $hidden = [
        'contrasena',
    ];

    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
            'contrasena' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    public function getAuthPassword(): ?string
    {
        return $this->contrasena;
    }

    public function getEmailForPasswordReset(): string
    {
        return (string) $this->correo;
    }

    public function getEmailForVerification(): string
    {
        return (string) $this->correo;
    }

    public function routeNotificationForMail(): string
    {
        return (string) $this->correo;
    }

    public function cliente(): HasOne
    {
        return $this->hasOne(Cliente::class, 'usuario_id', 'id_usuario');
    }
}
