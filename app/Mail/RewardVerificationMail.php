<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RewardVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $username;
    public $rewardName;
    public $verificationCode;
    public $claimId;

    /**
     * Create a new message instance.
     */
    public function __construct($username, $rewardName, $verificationCode, $claimId)
    {
        $this->username = $username;
        $this->rewardName = $rewardName;
        $this->verificationCode = $verificationCode;
        $this->claimId = $claimId;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reward Claim Verification Code - Secure Lost & Found System',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.reward-verification',
            with: [
                'username' => $this->username,
                'rewardName' => $this->rewardName,
                'verificationCode' => $this->verificationCode,
                'claimId' => $this->claimId,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}