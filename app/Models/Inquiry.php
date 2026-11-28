<?php

namespace App\Models;

use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'company',
        'whatsapp',
        'service',
        'budget',
        'message',
        'locale',
        'status',
        'ip_address',
        'user_agent',
        'notes',
    ];

    /**
     * Scope a query to only include new unread inquiries.
     *
     * @param  Builder<Inquiry>  $query
     * @return Builder<Inquiry>
     */
    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }

    /**
     * Scope a query to filter by status.
     *
     * @param  Builder<Inquiry>  $query
     * @return Builder<Inquiry>
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (empty($status) || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Get sanitized international WhatsApp phone number for direct contact link.
     */
    public function getCleanWhatsappAttribute(): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $this->whatsapp);

        if (str_starts_with($clean, '0')) {
            $clean = '62'.substr($clean, 1);
        }

        return $clean;
    }

    /**
     * Get quick direct reply WhatsApp link for admin to click.
     */
    public function getWhatsappChatUrlAttribute(): string
    {
        $clean = $this->clean_whatsapp;
        $name = rawurlencode($this->name);

        if ($this->locale === 'id') {
            $text = rawurlencode("Halo {$this->name}, kami dari ANNETA Technologies. Terima kasih telah menghubungi kami mengenai kebutuhan {$this->service}. Kami siap berdiskusi lebih lanjut.");
        } else {
            $text = rawurlencode("Hello {$this->name}, this is ANNETA Technologies. Thank you for your inquiry regarding {$this->service}. We would be glad to discuss your project requirements.");
        }

        return "https://wa.me/{$clean}?text={$text}";
    }
}
