<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendTestMail()
    {
        $details = [
            'title' => 'Test d’envoi d’email avec Mailtrap',
            'body' => 'Ceci est un email de test envoyé depuis Laravel.'
        ];

        Mail::send('mail.test', $details, function ($message) {
            $message->to('contact@bestcomputer.cm')
                    ->subject('Email de test via Mailtrap');
        });

        return '✅ Email de test envoyé (vérifie ton inbox Mailtrap)';
    }
}
