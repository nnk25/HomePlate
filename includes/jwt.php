<?php
class JWT {
    private static $secret_key = "secretkey";
    private static $encrypt = ['HS256'];
    private static $aud = null;

    public static function encode($payload) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode($payload);
        
        $headerEncoded = self::base64urlEncode($header);
        $payloadEncoded = self::base64urlEncode($payload);
        
        $data = $headerEncoded . "." . $payloadEncoded;
        $signature = hash_hmac('sha256', $data, self::$secret_key, true);
        $signatureEncoded = self::base64urlEncode($signature);
        
        return $data . "." . $signatureEncoded;
    }
    
    public static function decode($token) {
        $tokenParts = explode('.', $token);
        if(count($tokenParts) != 3) {
            return false;
        }
        
        $header = base64_decode($tokenParts[0]);
        $payload = base64_decode($tokenParts[1]);
        $signatureProvided = $tokenParts[2];
        
        $base64UrlHeader = self::base64urlEncode($header);
        $base64UrlPayload = self::base64urlEncode($payload);
        
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secret_key, true);
        $base64UrlSignature = self::base64urlEncode($signature);
        
        if ($base64UrlSignature === $signatureProvided) {
            return json_decode($payload, true);
        } else {
            return false;
        }
    }
    
    private static function base64urlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}