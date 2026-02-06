<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fix SSL certificate issue untuk Laragon/Windows
        // Disable SSL verification untuk development SMTP
        if (config('mail.default') === 'smtp') {
            try {
                $transport = Mail::getSwiftMailer()->getTransport();
                if (method_exists($transport, 'setStreamOptions')) {
                    $transport->setStreamOptions([
                        'ssl' => [
                            'allow_self_signed' => true,
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                        ],
                    ]);
                }
            } catch (\Exception $e) {
                // Ignore jika transport belum ter-resolve
            }
        }
    }
}
