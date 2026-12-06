<?php

namespace App\Services;

use App\Models\Control\PersonalAccessToken;
use App\Models\User;
use Illuminate\Support\Str;

class JwtService
{
    /**
     * Masa berlaku default JWT dalam detik (24 jam).
     */
    public function getTtlSeconds(): int
    {
        return (int) env('JWT_TTL', 86400);
    }

    /**
     * Ambil secret key HMAC-SHA256 untuk penandatanganan JWT.
     */
    protected function getSecret(): string
    {
        $secret = (string) (env('JWT_SECRET') ?: config('app.key'));

        if (str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        return $secret;
    }

    /**
     * Base64URL encode (RFC 7519).
     */
    protected function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Base64URL decode (RFC 7519).
     */
    protected function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }

    /**
     * Terbitkan JWT (HS256) yang ditandatangani secara kriptografis dan tercatat di sid_control.
     */
    public function issue(User $user): string
    {
        $now = time();
        $ttl = $this->getTtlSeconds();
        $expiresAtTimestamp = $now + $ttl;
        $jti = (string) Str::uuid();

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'iss' => config('app.url', 'http://localhost'),
            'sub' => (string) $user->id,
            'id_user' => $user->id_user ?? $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'role' => $user->role,
            'tenant_id' => $user->tenant_id,
            'jti' => $jti,
            'iat' => $now,
            'exp' => $expiresAtTimestamp,
        ];

        $encodedHeader = $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES));
        $signingInput = $encodedHeader . '.' . $encodedPayload;

        $signature = hash_hmac('sha256', $signingInput, $this->getSecret(), true);
        $encodedSignature = $this->base64UrlEncode($signature);

        $jwt = $signingInput . '.' . $encodedSignature;

        // Simpan hash JWT ke tabel personal_access_tokens di sid_control agar dapat dicabut saat logout
        $user->tokens()->create([
            'name' => 'jwt:' . $jti,
            'token' => hash('sha256', $jwt),
            'abilities' => ['*'],
            'expires_at' => now()->addSeconds($ttl),
        ]);

        return $jwt;
    }

    /**
     * Verifikasi struktur, tanda tangan HMAC-SHA256, kedaluwarsa, dan status pencabutan JWT.
     */
    public function verify(string $jwt): ?array
    {
        $parts = explode('.', trim($jwt));
        if (count($parts) !== 3) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        $headerJson = $this->base64UrlDecode($encodedHeader);
        $payloadJson = $this->base64UrlDecode($encodedPayload);
        $signature = $this->base64UrlDecode($encodedSignature);

        if ($headerJson === false || $payloadJson === false || $signature === false) {
            return null;
        }

        $header = json_decode($headerJson, true);
        $payload = json_decode($payloadJson, true);

        if (!is_array($header) || !is_array($payload)) {
            return null;
        }

        if (($header['alg'] ?? '') !== 'HS256' || ($header['typ'] ?? 'JWT') !== 'JWT') {
            return null;
        }

        $expectedSignature = hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $this->getSecret(), true);
        if (!hash_equals($expectedSignature, $signature)) {
            return null;
        }

        if (empty($payload['sub']) || empty($payload['exp']) || (int) $payload['exp'] < time()) {
            return null;
        }

        return $payload;
    }

    /**
     * Resolve User pemilik JWT yang valid (tanda tangan sah & belum dicabut oleh logout).
     */
    public function resolveUser(string $jwt): ?User
    {
        $payload = $this->verify($jwt);
        if (!$payload) {
            return null;
        }

        $tokenRecord = PersonalAccessToken::where('token', hash('sha256', trim($jwt)))->first();
        if (!$tokenRecord) {
            return null;
        }

        if ($tokenRecord->expires_at && $tokenRecord->expires_at->isPast()) {
            return null;
        }

        $user = $tokenRecord->tokenable;
        if (!$user instanceof User) {
            return null;
        }

        $tokenRecord->forceFill(['last_used_at' => now()])->saveQuietly();

        return $user;
    }

    /**
     * Cabut JWT saat logout.
     */
    public function revoke(string $jwt): ?User
    {
        $tokenRecord = PersonalAccessToken::where('token', hash('sha256', trim($jwt)))->first();
        if (!$tokenRecord) {
            return null;
        }

        $user = $tokenRecord->tokenable instanceof User ? $tokenRecord->tokenable : null;
        $tokenRecord->delete();

        return $user;
    }
}
