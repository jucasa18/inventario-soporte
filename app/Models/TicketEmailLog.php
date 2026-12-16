<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketEmailLog extends Model
{
    protected $fillable = [
        'ticket_id',
        'recipient_name',
        'recipient_email',
        'recipient_type',
        'subject',
        'status',
        'error_message',
        'sent_at',
        'email_category',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    /**
     * Ticket relacionado con el correo.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}