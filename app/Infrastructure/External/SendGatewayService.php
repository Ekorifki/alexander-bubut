<?php

namespace App\Infrastructure\External;

class SendGatewayService
{
    /**
     * Simulates sending Work Order tracking QR/link via external WhatsApp Send Gateway API (SRS FR-010).
     *
     * @return array{sent: bool, message: string}
     */
    public function sendTrackingNotification(string $phone, string $woId, string $trackingUrl, bool $simulateFailure = false): array
    {
        if ($simulateFailure) {
            return [
                'sent' => false,
                'message' => 'Send Gateway API gagal/timeout. Data WO & QR tetap tersimpan aman — unduh QR atau salin tautan manual.',
            ];
        }

        return [
            'sent' => true,
            'message' => "Terkirim via Send Gateway API ke {$phone}.",
        ];
    }
}
