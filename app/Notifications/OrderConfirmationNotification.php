<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;
use App\Notifications\Channels\WhatsAppConnectChannel;

class OrderConfirmationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $order;

    /**
     * Create a new notification instance.
     *
     * @param \App\Models\Order $order
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  object  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', WhatsAppConnectChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  object  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('orders.show', $this->order->id);

        return (new MailMessage)
            ->subject('Confirmation de votre commande #' . $this->order->id)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Merci pour votre commande ! Nous avons bien reçu votre commande et nous la préparons pour l\'expédition.')
            ->line('**Récapitulatif de la commande :**')
            ->line('- **Numéro de commande :** ' . $this->order->id)
            ->line('- **Date de la commande :** ' . $this->order->created_at->format('d/m/Y'))
            ->line('- **Montant Total :** ' . number_format($this->order->total_amount, 0, ',', ' ') . ' FCFA')
            ->action('Voir ma commande', $url)
            ->line('Vous recevrez une autre notification lorsque votre commande sera expédiée.')
            ->line('Merci de votre confiance.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'amount' => $this->order->total_amount,
            'message' => 'Votre commande #' . $this->order->id . ' a été confirmée.',
        ];
    }

    /**
     * Get the WhatsApp representation of the notification.
     *
     * @param  object  $notifiable
     * @return array<string, mixed>
     */
    public function toWhatsApp(object $notifiable): array
    {
        return [
            'template_name' => 'order_confirmation', // Nom du template WhatsApp pré-approuvé
            'language_code' => 'fr',
            'components' => [
                [
                    'type' => 'body',
                    'parameters' => [
                        ['type' => 'text', 'text' => $notifiable->name],
                        ['type' => 'text', 'text' => $this->order->id],
                        ['type' => 'text', 'text' => number_format($this->order->total_amount, 0, ',', ' ') . ' FCFA'],
                    ],
                ],
                [
                    'type' => 'button',
                    'sub_type' => 'url',
                    'index' => 0,
                    'parameters' => [
                        ['type' => 'text', 'text' => route('orders.show', $this->order->id)],
                    ],
                ],
            ],
        ];
    }
}
