<?php

namespace App\Mail;

use App\Models\SoftwareInventory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * This class defines how the expiration alert email is structured
 * It handles the subject, from address, and which view file to use
 */
class SoftwareExpirationAlert extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Constructor - runs when the email is created
     * $alertType: '30_days', '15_days', '7_days', '1_day', or 'expired'
     */
    public function __construct(
        public SoftwareInventory $software,
        public string $alertType
    ) {}

    /**
     * Define the email envelope (subject, from address, etc.)
     * This is what the recipient sees in their inbox
     */
    public function envelope(): Envelope
    {
        // Change the subject based on alert type
        $subject = match($this->alertType) {
            '30_days' => 'SOFTWARE LICENSE ALERT: 30 Days to Expiration',
            '15_days' => 'SOFTWARE LICENSE ALERT: 15 Days to Expiration',
            '7_days' => 'SOFTWARE LICENSE ALERT: 1 Week to Expiration',
            '1_day' => 'SOFTWARE LICENSE ALERT: Expires Tomorrow',
            'expired' => '⚠️ SOFTWARE LICENSE EXPIRED - IMMEDIATE ACTION REQUIRED',
            default => 'Software License Alert',
        };

        return new Envelope(
            from: 'yabubakar@contecglobal.com',  // Your email address
            subject: $subject,  // The email subject line
        );
    }

    /**
     * Define the email body (which view file to use)
     * The 'with' array passes data to the email template
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.software-expiration-alert',  // The template file
            with: [
                'software' => $this->software,  // The software license object
                'alertType' => $this->alertType,  // The type of alert
                'daysRemaining' => $this->software->getDaysRemainingAttribute(),  // Days until expiry
            ],
        );
    }
}