<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewInquiryReceived extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Inquiry $inquiry) {}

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
            ->subject("[ANNETA] New Inquiry: {$this->inquiry->name} ({$this->inquiry->service})")
            ->greeting('Hello Administrator,')
            ->line('A new project inquiry has been received through the ANNETA landing page:')
            ->line("**Name:** {$this->inquiry->name}")
            ->line('**Company:** '.($this->inquiry->company ?: '-'))
            ->line("**WhatsApp / Phone:** {$this->inquiry->whatsapp}")
            ->line('**Service:** '.($this->inquiry->service ?: '-'))
            ->line('**Timeline:** '.($this->inquiry->budget ?: '-'))
            ->line("**Message:** {$this->inquiry->message}")
            ->action('View Inquiries Dashboard', url('/admin/inquiries'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'inquiry_id' => $this->inquiry->id,
            'name' => $this->inquiry->name,
            'company' => $this->inquiry->company,
            'whatsapp' => $this->inquiry->whatsapp,
            'service' => $this->inquiry->service,
        ];
    }
}
