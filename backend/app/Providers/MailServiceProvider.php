<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Events\MessageSending;
use App\Mail\Transports\CustomSmtpTransport;

class MailServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Set environment variables untuk mencegah SwiftMailer menggunakan certificate bundle XAMPP
        // Set certificate bundle ke Laragon atau null
        if (config('mail.default') === 'smtp') {
            // Set certificate bundle ke Laragon jika ada, atau null untuk disable
            $laragonCertPath = 'C:\laragon\etc\ssl\cacert.pem';
            if (file_exists($laragonCertPath)) {
                putenv('SSL_CERT_FILE=' . $laragonCertPath);
                putenv('CURL_CA_BUNDLE=' . $laragonCertPath);
            } else {
                // Jika tidak ada, set ke null untuk disable verification
                putenv('SSL_CERT_FILE=');
                putenv('CURL_CA_BUNDLE=');
            }
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Fix SSL certificate issue untuk Laragon/Windows
        // Completely disable SSL verification untuk development SMTP
        if (config('mail.default') === 'smtp') {
            // Override SMTP transport dengan CustomSmtpTransport yang disable SSL verification
            $this->app->resolving(MailManager::class, function ($mailManager) {
                $mailManager->extend('smtp', function ($config) {
                    // Gunakan CustomSmtpTransport yang sudah disable SSL verification
                    $transport = new CustomSmtpTransport(
                        $config['host'] ?? 'smtp.gmail.com',
                        $config['port'] ?? 587,
                        $config['encryption'] ?? 'tls'
                    );
                    
                    $transport->setUsername($config['username'] ?? '');
                    $transport->setPassword($config['password'] ?? '');
                    
                    // Set stream options lagi untuk memastikan
                    $transport->setStreamOptions([
                        'ssl' => [
                            'allow_self_signed' => true,
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'cafile' => null,
                            'capath' => null,
                            'CN_match' => null,
                            'disable_compression' => true,
                        ],
                    ]);
                    
                    return new \Illuminate\Mail\Transport\SmtpTransport($transport);
                });
            });
            
            // CustomSmtpTransport sudah handle SSL options di semua level
            // Tidak perlu event listener lagi karena sudah di-handle di transport level
        }
    }
}
