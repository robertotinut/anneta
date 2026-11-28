<?php

namespace App\Support;

class Anneta
{
    /**
     * Get the configured WhatsApp link with optional custom pre-filled message.
     */
    public static function whatsappUrl(?string $message = null): string
    {
        $number = config('anneta.contact.whatsapp_number', '6281234567890');
        $defaultMsg = config('anneta.contact.whatsapp_default_message', 'Hello ANNETA Technologies, I would like to consult on software solutions for my business.');
        $text = rawurlencode($message ?? $defaultMsg);

        // Remove any non-numeric characters for the link
        $cleanNumber = preg_replace('/[^0-9]/', '', $number);

        return "https://wa.me/{$cleanNumber}?text={$text}";
    }

    /**
     * Get formatted display phone number.
     */
    public static function phoneDisplay(): string
    {
        return config('anneta.contact.phone_display', '+62 812-3456-7890');
    }

    /**
     * Get contact email.
     */
    public static function email(): string
    {
        return config('anneta.contact.email', 'hello@anneta.cloud');
    }

    /**
     * Get official website domain.
     */
    public static function website(): string
    {
        return config('anneta.website', 'anneta.cloud');
    }
}
