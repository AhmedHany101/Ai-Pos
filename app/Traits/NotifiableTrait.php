<?php

namespace App\Traits\Api;

use App\Models\UserNotification;

trait NotifiableTrait
{
    /**
     * Save notification in the database
     */
    public function saveNotification($userId, $title, $body, $type, $data = [])
    {
        return UserNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'data' => json_encode($data), // Store as JSON
            'is_read' => false, // Default to unread
        ]);
    }
}
