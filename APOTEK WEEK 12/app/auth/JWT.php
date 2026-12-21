<?php
class JWT {
    private static function enc(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    private static function dec(string $data): string|false {
        $pad = strlen($data) % 4;
        if ($pad) $data .= str_repeat('=', 4 - $pad);
        return base64_decode(strtr($data, '-_', '+/'), true);
    }
    private static function secret(): string {
        return getenv('JWT_SECRET') ?: 'APOTIK_SEHAT_DEV_SECRET_GANTI_DI_PRODUKSI_2026';
    }
    public static function encode(array $payload): string {
        $head = self::enc(json_encode(['typ'=>'JWT','alg'=>'HS256']));
        $body = self::enc(json_encode($payload, JSON_UNESCAPED_SLASHES));
        $sig = self::enc(hash_hmac('sha256', "$head.$body", self::secret(), true));
        return "$head.$body.$sig";
    }
    public static function decode(string $token): array|false {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;
        [$head,$body,$sig] = $parts;
        $header = json_decode(self::dec($head) ?: '', true);
        $payload = json_decode(self::dec($body) ?: '', true);
        $provided = self::dec($sig);
        if (!is_array($header) || ($header['alg'] ?? '') !== 'HS256' || !is_array($payload) || $provided === false) return false;
        $expected = hash_hmac('sha256', "$head.$body", self::secret(), true);
        if (!hash_equals($expected, $provided)) return false;
        if (!isset($payload['exp']) || (int)$payload['exp'] < time()) return false;
        return $payload;
    }
    public static function bearerToken(): ?string {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if (!$header && function_exists('getallheaders')) {
            $headers = getallheaders();
            $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }
        return preg_match('/^Bearer\s+(.+)$/i', trim($header), $m) ? trim($m[1]) : null;
    }
}
