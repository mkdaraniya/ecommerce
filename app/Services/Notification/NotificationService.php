<?php

namespace App\Services\Notification;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function send(User $user, string $type, string $title, string $message, array $data = []): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'is_read' => false,
        ]);
    }

    public function sendEmail(User $user, $mailable): void
    {
        Mail::to($user->email)->queue($mailable);
    }

    public function markAsRead(Notification $notification): Notification
    {
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return $notification;
    }

    public function markAllAsRead(User $user): void
    {
        $user->notifications()->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getUnreadCount(User $user): int
    {
        return $user->notifications()->where('is_read', false)->count();
    }

    public function getNotifications(User $user, int $limit = 20): LengthAwarePaginator
    {
        return $user->notifications()
            ->latest()
            ->paginate($limit);
    }

    public function getUnreadNotifications(User $user, int $limit = 10): LengthAwarePaginator
    {
        return $user->notifications()
            ->where('is_read', false)
            ->latest()
            ->paginate($limit);
    }

    public function deleteNotification(Notification $notification): void
    {
        $notification->delete();
    }

    public function clearAll(User $user): void
    {
        $user->notifications()->delete();
    }

    public function sendBulk(array $userIds, string $type, string $title, string $message, array $data = []): void
    {
        $notifications = [];
        $now = now();

        foreach ($userIds as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => json_encode($data),
                'is_read' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Notification::insert($notifications);
    }

    public function sendToAllUsers(string $type, string $title, string $message, array $data = []): void
    {
        $userIds = User::where('status', true)->pluck('id')->toArray();
        $this->sendBulk($userIds, $type, $title, $message, $data);
    }

    public function sendToAllVendors(string $type, string $title, string $message, array $data = []): void
    {
        $userIds = User::whereHas('vendor')->where('status', true)->pluck('id')->toArray();
        $this->sendBulk($userIds, $type, $title, $message, $data);
    }
}
