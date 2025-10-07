<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Customer; // Importez le modèle Customer

class PaymentReminderNotification extends Notification
{
    use Queueable;

    protected $customer;

    /**
     * Create a new notification instance.
     *
     * @param \App\Models\Customer $customer
     */
    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail']; // Nous voulons envoyer cette notification par email
    }
    
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $currentBalance = number_format($this->customer->current_balance, 2, ',', ' ') . ' FCFA';

        return (new MailMessage)
                    ->subject('Rappel de paiement - Solde impayé')
                    ->greeting('Bonjour ' . $this->customer->name . ',')
                    ->line('Ceci est un rappel amical concernant votre solde impayé auprès de notre société.')
                    ->line('Votre solde actuel est de : **' . $currentBalance . '**.')
                    ->line('Nous vous serions reconnaissants de bien vouloir régler ce montant dans les plus brefs délais.')
                    ->action('Consulter mon compte', route('customers.show', $this->customer->id))
                    ->line('Si vous avez déjà effectué le paiement, veuillez ignorer ce message.')
                    ->line('Merci de votre confiance.');
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'customer_id' => $this->customer->id,
            'current_balance' => $this->customer->current_balance,
            'message' => 'Rappel de paiement envoyé au client.',                
        ];
    }
}
