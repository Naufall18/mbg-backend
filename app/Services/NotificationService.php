<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Create in-app notification
     */
    public function create(int $userId, string $title, string $message, string $type = 'general', ?array $data = null): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
        ]);
    }

    /**
     * Send notification to multiple users
     */
    public function notifyMany(array $userIds, string $title, string $message, string $type = 'general', ?array $data = null): void
    {
        foreach ($userIds as $userId) {
            $this->create($userId, $title, $message, $type, $data);
        }
    }

    /**
     * Notify all admins
     */
    public function notifyAdmins(string $title, string $message, string $type = 'general', ?array $data = null): void
    {
        $adminIds = User::where('role', 'admin')->pluck('id')->toArray();
        $this->notifyMany($adminIds, $title, $message, $type, $data);
    }

    /**
     * Send WhatsApp notification via Fonnte
     */
    public function sendWhatsApp(string $phone, string $message): bool
    {
        $token = config('services.fonnte.token');

        if (empty($token) || empty($phone)) {
            Log::warning('Fonnte: Token or phone number is empty, skipping WA notification.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $phone,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info("Fonnte: WA sent to {$phone}");
                return true;
            }

            Log::error("Fonnte: Failed to send WA to {$phone}", [
                'response' => $response->body(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error("Fonnte: Exception sending WA to {$phone}", [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Send notification + WhatsApp
     */
    public function notifyWithWA(User $user, string $title, string $message, string $type = 'general', ?array $data = null): void
    {
        $this->create($user->id, $title, $message, $type, $data);

        if ($user->phone) {
            $this->sendWhatsApp($user->phone, "{$title}\n\n{$message}");
        }
    }
}
