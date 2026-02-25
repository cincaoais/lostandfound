<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginOtpNotification extends Notification
{
    use Queueable;

    protected $otpCode;

    /**
     * Create a new notification instance.
     */
    public function __construct($otpCode)
    {
        $this->otpCode = $otpCode;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Your Login OTP Code - Lost and Found System')
                    ->greeting('Hello ' . $notifiable->username . '!')
                    ->line('Your One-Time Password (OTP) for login is:')
                    ->line('**' . $this->otpCode . '**')
                    ->line('This OTP code will expire in 10 minutes.')
                    ->line('Please enter this code on the verification page to complete your login.')
                    ->line('If you did not attempt to login, please ignore this email or contact support immediately.')
                    ->action('Go to Login Page', url('/login'))
                    ->salutation('Best regards, Lost and Found System Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'otp_code' => $this->otpCode,
            'expires_at' => now()->addMinutes(10),
        ];
    }
}