<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Mail\Events\MessageSending;
use App\Models\SystemSetting;

class MailTestingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(MessageSending::class, function (MessageSending $event) {
            try {
                if (!Schema::hasTable('system_settings')) {
                    return;
                }

                if (!SystemSetting::isMailTestingMode()) {
                    return;
                }

                $testEmail = SystemSetting::getMailTestingEmail();
                if (empty($testEmail)) {
                    return;
                }

                $message = $event->message;

                // Capture original recipients for the subject line
                $originalTo = array_map(fn ($addr) => $addr->getAddress(), $message->getTo());
                $originalToStr = implode(', ', $originalTo);

                // Use Symfony's getHeaders() to replace all recipients
                $headers = $message->getHeaders();

                // Remove existing To, CC, BCC headers and set new To
                $headers->remove('To');
                $headers->remove('Cc');
                $headers->remove('Bcc');
                $message->addTo($testEmail);

                // Prepend [TEST] and original recipient to subject
                $originalSubject = $message->getSubject();
                $message->subject("[TEST → {$originalToStr}] {$originalSubject}");
            } catch (\Exception $e) {
                // If anything fails, let the email send normally
                \Illuminate\Support\Facades\Log::warning('Mail testing interceptor error: ' . $e->getMessage());
            }
        });
    }
}
