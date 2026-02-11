<?php
class JWT {

    public static function generate($payload) {
        $secret = Config::get('JWT_SECRET');
        $expiry = Config::get('JWT_EXPIRY', 3600);

      
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        
        $payload['iat'] = time();
        $payload['exp'] = time() + $expiry;

      
        $headerEncoded = self::base64UrlEncode(json_encode($header));
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));

   
        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
        $signatureEncoded = self::base64UrlEncode($signature);

   
        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }

     public static function validate($token) {
    $secret = Config::get('JWT_SECRET');

    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return ['status' => false, 'message' => 'Invalid token'];
    }

    list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;

    $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
    $signatureCheck = self::base64UrlEncode($signature);

    if (!hash_equals($signatureCheck, $signatureEncoded)) {
        return ['status' => false, 'message' => 'Invalid signature'];
    }

    $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);

    if (isset($payload['exp']) && $payload['exp'] < time()) {
        return ['status' => false, 'message' => 'Token expired'];
    }

    return ['status' => true, 'data' => $payload];
}


    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }


    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function extractToken() {
        $headers = getallheaders();
        
        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
            
           
            if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }
}