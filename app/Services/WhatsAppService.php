<?php

namespace App\Services;

class WhatsAppService
{
    public function send($to, $message)
    {
        // Mock implementation: replace with real gateway integration
        $payload = ['to'=>$to,'message'=>$message,'sent_at'=>now()];
        // e.g. use Http::withToken(config('services.whatsapp.key'))->post(...)
        // For now we just log to storage/logs/laravel.log
        logger('whatsapp.mock', $payload);
        return true;
    }
}
