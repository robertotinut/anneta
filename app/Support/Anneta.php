<?php

namespace App\Support;

class Anneta
{
    /**
     * Get the configured WhatsApp link with optional custom pre-filled message.
     */
    public static function whatsappUrl(?string $message = null): string
    {
        $number = config('anneta.contact.whatsapp_number', '6285854543488');

        if ($message === null) {
            $defaultMsg = app()->getLocale() === 'id'
                ? 'Halo ANNETA Technologies, saya ingin berkonsultasi mengenai solusi software untuk bisnis saya.'
                : config('anneta.contact.whatsapp_default_message', 'Hello ANNETA Technologies, I would like to consult on software solutions for my business.');
        } else {
            $defaultMsg = $message;
        }

        $text = rawurlencode($defaultMsg);

        // Remove any non-numeric characters for the link and ensure standard 62 prefix
        $cleanNumber = preg_replace('/[^0-9]/', '', (string) $number);
        if (str_starts_with($cleanNumber, '0')) {
            $cleanNumber = '62'.substr($cleanNumber, 1);
        }

        return "https://wa.me/{$cleanNumber}?text={$text}";
    }

    /**
     * Get formatted display phone number.
     */
    public static function phoneDisplay(): string
    {
        return config('anneta.contact.phone_display', '+62 858-5454-3488');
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
