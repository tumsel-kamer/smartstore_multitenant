<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalActionAlert extends Notification implements ShouldQueue
{
    use Queueable;

    protected $data;

    /**
     * Create a new notification instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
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
        $action = $this->data['action'] ?? 'unknown';
        $userName = $this->data['user_name'] ?? 'N/A';
        $resourceType = $this->data['resource_type'] ?? 'N/A';
        $resourceId = $this->data['resource_id'] ?? 'N/A';
        $ipAddress = $this->data['ip_address'] ?? 'N/A';
        $timestamp = $this->data['timestamp'] ?? now();

        return (new MailMessage)
                    ->error()
                    ->subject('Alerte d\'Action Critique: ' . strtoupper($action))
                    ->greeting('Cher administrateur,')
                    ->line('Une action critique a été détectée dans le système SmartStore.')
                    ->line('**Détails de l\'action:**')
                    ->line('- **Utilisateur:** ' . $userName . ' (ID: ' . ($this->data['user_id'] ?? 'N/A') . ')')
                    ->line('- **Action:** ' . strtoupper($action))
                    ->line('- **Type de ressource:** ' . ucfirst($resourceType))
                    ->line('- **ID de ressource:** ' . $resourceId)
                    ->line('- **Adresse IP:** ' . $ipAddress)
                    ->line('- **Heure:** ' . $timestamp)
                    ->line('Si vous n\'êtes pas à l\'origine de cette action, veuillez enquêter immédiatement.')
                    ->line('Cordialement,')
                    ->salutation('L\'équipe SmartStore');
    }
}   
