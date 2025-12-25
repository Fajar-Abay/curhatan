<?php

namespace App\Services;

class MessageEncryptionService
{
    /**
     * Encrypt a message using AES-256-CBC
     * This is a simplified version. For production, consider using libsodium
     */
    public function encrypt(string $message, string $recipientPublicKey = null): array
    {
        // Generate a random encryption key
        $key = random_bytes(32); // 256 bits
        $iv = random_bytes(16);  // 128 bits for AES
        
        // Encrypt the message
        $encryptedMessage = openssl_encrypt(
            $message,
            'aes-256-cbc',
            $key,
            0,
            $iv
        );
        
        // Combine IV and encrypted message
        $encryptedData = base64_encode($iv . $encryptedMessage);
        
        // In a real implementation, you would encrypt the key with recipient's public key
        // For now, we'll just encode it
        $encryptedKey = base64_encode($key);
        
        return [
            'encrypted_message' => $encryptedData,
            'encrypted_key' => $encryptedKey,
        ];
    }

    /**
     * Decrypt a message
     */
    public function decrypt(string $encryptedData, string $encryptedKey): string
    {
        try {
            // Decode the key
            $key = base64_decode($encryptedKey);
            
            // Decode the encrypted data
            $data = base64_decode($encryptedData);
            
            // Extract IV (first 16 bytes)
            $iv = substr($data, 0, 16);
            $encryptedMessage = substr($data, 16);
            
            // Decrypt
            $decrypted = openssl_decrypt(
                $encryptedMessage,
                'aes-256-cbc',
                $key,
                0,
                $iv
            );
            
            return $decrypted ?: '[Decryption failed]';
        } catch (\Exception $e) {
            return '[Decryption error]';
        }
    }

    /**
     * Check if encryption is enabled (can be controlled via config)
     */
    public function isEnabled(): bool
    {
        return config('chat.encryption_enabled', true);
    }
}
