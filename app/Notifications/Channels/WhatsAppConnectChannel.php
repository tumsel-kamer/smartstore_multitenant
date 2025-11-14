<?php

namespace App\Notifications\Channels;

use App\Models\User;
use Illuminate\Notifications\Notification;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class WhatsAppConnectChannel
{
    protected $http;

    public function __construct(Client $http)
    {
        $this->http = $http;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  mixed  $notification
     * @return void
     */
    public function send($notifiable, $notification)
    {
        if (! $to = $notifiable->routeNotificationFor('whatsapp')) {
            return;
        }

        $message = method_exists($notification, 'toWhatsApp') ? $notification->toWhatsApp($notifiable) : [];

        // Assurez-vous que le numéro de téléphone est au format international sans '+'
        $phoneNumber = preg_replace('/[^0-9]/', '', $to);

        $response = $this->http->post('https://api.whatsappconnect.com/v1/messages', [
            'headers' => [
                'Authorization' => 'Bearer ' . config('services.whatsapp_connect.api_key'),
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'to' => $phoneNumber,
                'type' => 'template',
                'template' => [
                    'name' => $message['template_name'],
                    'language' => [
                        'code' => $message['language_code'] ?? 'fr',
                    ],
                    'components' => $message['components'] ?? [],
                ],
            ],
        ]);

        // Vous pouvez ajouter une logique de journalisation ou de gestion des erreurs ici
        if ($response->getStatusCode() !== 200) {
            Log::error('Failed to send WhatsApp message: ' . $response->getBody());
        }
    }
}
