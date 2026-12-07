<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;

    private const LOCKOUT_SECONDS = 300; // 5 minutos

    public function registrar(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'regex:/^[\p{L}]+(?:\s+[\p{L}]+)*$/u'],
            'apellidos' => ['required', 'string', 'max:150', 'regex:/^[\p{L}]+(?:\s+[\p{L}]+)*$/u'],
            'correo' => ['required', 'string', 'email', 'max:150', 'unique:usuario,correo'],
            'contrasena' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
            'telefono' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'direccion' => ['required', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:100'],
        ], [
            'nombre.regex' => 'El nombre solo debe contener letras y espacios (sin números ni símbolos).',
            'apellidos.regex' => 'Los apellidos solo deben contener letras y espacios (sin números ni símbolos).',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'contrasena.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena.confirmed' => 'La confirmación de la contraseña no coincide.',
            'telefono.regex' => 'El teléfono debe contener exactamente 10 dígitos numéricos.',
            'direccion.required' => 'La dirección es obligatoria.',
            'ciudad.required' => 'La ciudad es obligatoria.',
        ]);

        $usuario = DB::transaction(function () use ($validated): Usuario {
            $usuario = Usuario::create([
                'nombre' => trim($validated['nombre']),
                'apellidos' => trim($validated['apellidos']),
                'correo' => mb_strtolower(trim($validated['correo'])),
                'contrasena' => $validated['contrasena'], // Hasheado automáticamente por cast 'hashed'
                'rol' => 'cliente',
            ]);

            Cliente::create([
                'usuario_id' => $usuario->id_usuario,
                'telefono' => $validated['telefono'],
                'direccion' => $validated['direccion'] ?? null,
                'ciudad' => $validated['ciudad'] ?? null,
            ]);

            return $usuario->load('cliente');
        });

        Auth::login($usuario);
        $request->session()->regenerate();
        $request->session()->put('last_activity_at', now()->timestamp);

        return response()->json([
            'message' => 'Registro completado exitosamente.',
            'usuario' => $usuario,
            'csrf_token' => csrf_token(),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'correo' => ['required', 'string', 'email'],
            'contrasena' => ['required', 'string'],
        ]);

        $correo = mb_strtolower(trim($validated['correo']));
        $throttleKey = 'login:'.$correo.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);

            return response()->json([
                'message' => "Demasiados intentos fallidos. Tu cuenta está bloqueada temporalmente por {$minutes} minuto(s) ({$seconds} segundos restantes).",
                'retry_after' => $seconds,
            ], 429);
        }

        if (! Auth::attempt(['correo' => $correo, 'password' => $validated['contrasena']])) {
            RateLimiter::hit($throttleKey, self::LOCKOUT_SECONDS);
            $remaining = RateLimiter::remaining($throttleKey, self::MAX_LOGIN_ATTEMPTS);

            $msg = $remaining > 0
                ? "Credenciales incorrectas. Te quedan {$remaining} intento(s) antes del bloqueo temporal de 5 minutos."
                : 'Credenciales incorrectas. Has alcanzado el límite de 5 intentos; espera 5 minutos para volver a intentar.';

            return response()->json([
                'message' => $msg,
                'intentos_restantes' => $remaining,
            ], 401);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put('last_activity_at', now()->timestamp);

        /** @var Usuario $usuario */
        $usuario = Auth::user()->load('cliente');

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'usuario' => $usuario,
            'csrf_token' => csrf_token(),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
            'csrf_token' => csrf_token(),
        ]);
    }

    public function usuario(Request $request): JsonResponse
    {
        /** @var Usuario|null $usuario */
        $usuario = $request->user();
        if ($usuario) {
            $usuario->load('cliente');
        }

        return response()->json([
            'autenticado' => $usuario !== null,
            'usuario' => $usuario,
            'csrf_token' => csrf_token(),
        ]);
    }
}
