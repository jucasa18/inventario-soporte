<?php

namespace App\Services;

use App\Models\TicketEmailLog;
use App\Models\User;

class AccountEmailLogger
{
    public function record(
        User $user,
        string $subject,
        string $category,
        string $status,
        ?string $errorMessage = null
    ): void {
        TicketEmailLog::create([
            'ticket_id' => null,
            'recipient_name' => $user->name,
            'recipient_email' => $user->email,
            'recipient_type' => 'usuario',
            'subject' => $subject,
            'status' => $status,
            'error_message' => $errorMessage,
            'sent_at' => $status === 'sent' ? now() : null,
            'email_category' => $category,
        ]);
    }
}