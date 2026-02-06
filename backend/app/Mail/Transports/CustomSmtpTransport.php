<?php

namespace App\Mail\Transports;

use Swift_SmtpTransport;

class CustomSmtpTransport extends Swift_SmtpTransport
{
    /**
     * Create a new Custom SMTP Transport instance.
     * This transport completely disables SSL verification for development.
     */
    public function __construct($host = 'localhost', $port = 25, $encryption = null)
    {
        parent::__construct($host, $port, $encryption);
        
        // Completely disable SSL verification untuk development (Laragon/Windows)
        // Set stream options dengan semua opsi yang diperlukan
        $this->setStreamOptions([
            'ssl' => [
                'allow_self_signed' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
                'cafile' => null,
                'capath' => null,
                'CN_match' => null,
                'disable_compression' => true,
                'peer_name' => null,
            ],
        ]);
    }
    
    /**
     * Override start() to ensure SSL options are set before connection
     */
    public function start()
    {
        // Set stream options again before starting connection
        // Ini penting untuk memastikan SSL options di-set sebelum koneksi dibuat
        $this->setStreamOptions([
            'ssl' => [
                'allow_self_signed' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
                'cafile' => null,
                'capath' => null,
                'CN_match' => null,
                'disable_compression' => true,
                'peer_name' => null,
            ],
        ]);
        
        return parent::start();
    }
    
    /**
     * Override _establishSocketConnection untuk set SSL context sebelum koneksi
     * Ini adalah method internal SwiftMailer yang dipanggil saat membuat socket
     */
    protected function _establishSocketConnection()
    {
        // Set stream options sekali lagi sebelum membuat koneksi socket
        // Ini sangat penting karena SwiftMailer membuat stream context di sini
        $this->setStreamOptions([
            'ssl' => [
                'allow_self_signed' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
                'cafile' => null,
                'capath' => null,
                'CN_match' => null,
                'disable_compression' => true,
                'peer_name' => null,
            ],
        ]);
        
        // Panggil parent untuk membuat koneksi
        return parent::_establishSocketConnection();
    }
    
    /**
     * Override _getStreamContext untuk memastikan SSL context selalu di-set
     */
    protected function _getStreamContext()
    {
        // Set stream options sebelum membuat stream context
        $this->setStreamOptions([
            'ssl' => [
                'allow_self_signed' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
                'cafile' => null,
                'capath' => null,
                'CN_match' => null,
                'disable_compression' => true,
                'peer_name' => null,
            ],
        ]);
        
        // Panggil parent untuk mendapatkan stream context
        $context = parent::_getStreamContext();
        
        // Pastikan SSL options di-set di stream context
        if ($context) {
            $options = stream_context_get_options($context);
            if (!isset($options['ssl'])) {
                $options['ssl'] = [];
            }
            $options['ssl'] = array_merge($options['ssl'], [
                'allow_self_signed' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
                'cafile' => null,
                'capath' => null,
                'CN_match' => null,
                'disable_compression' => true,
                'peer_name' => null,
            ]);
            stream_context_set_option($context, $options);
        }
        
        return $context;
    }
}

