<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Mail\Events\MessageSending;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Configure mail to prevent spam
        Event::listen(MessageSending::class, function (MessageSending $event) {
            $message = $event->message;
            $headers = $message->getHeaders();
            
            // Add priority header (normal priority to avoid spam detection)
            if (!$headers->has('X-Priority')) {
                $headers->addTextHeader('X-Priority', '3');
            }
            
            // Add organization header
            if (!$headers->has('Organization')) {
                $headers->addTextHeader('Organization', 'Pemerintah Desa Ciasmara');
            }
            
            // Add custom identifier
            if (!$headers->has('X-Mailer')) {
                $headers->addTextHeader('X-Mailer', 'SIAP SK Desa Ciasmara');
            }

            // Ensure proper content type
            if (!$headers->has('X-Entity-Ref-ID')) {
                $headers->addTextHeader('X-Entity-Ref-ID', uniqid('siapsk-'));
            }

            // Add List-Unsubscribe header (important for inbox placement)
            if (!$headers->has('List-Unsubscribe')) {
                $headers->addTextHeader('List-Unsubscribe', '<mailto:administrasi@siapsk-ciasmara.com?subject=unsubscribe>');
            }

            // Add precedence header
            if (!$headers->has('Precedence')) {
                $headers->addTextHeader('Precedence', 'bulk');
            }
        });
    }
}
