<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * Get unread notifications count and recent messages
     */
    public function getUnreadNotifications(): JsonResponse
    {
        $unreadMessages = ContactMessage::whereNull('read_at')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'name' => $message->name,
                    'subject' => $message->subject,
                    'created_at' => $message->created_at->diffForHumans(),
                    'url' => route('admin.contact-messages.show', $message->id),
                ];
            });

        $unreadCount = ContactMessage::whereNull('read_at')->count();

        return response()->json([
            'count' => $unreadCount,
            'messages' => $unreadMessages,
        ]);
    }
}
