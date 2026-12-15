<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\TicketEmailLog;
class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'created_by',
        'employee_id',
        'equipment_id',
        'category_id',
        'assigned_to',
        'title',
        'description',
        'priority',
        'status',
        'due_at',
        'first_response_at',
        'resolved_at',
        'closed_at',
        'resolution',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'first_response_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    // Usuario que creó el ticket.
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Empleado que reportó el problema.
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Equipo relacionado con el ticket.
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    // Categoría del ticket.
    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class);
    }

    // Técnico o usuario asignado.
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Comentarios del ticket.
    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class);
    }

    // Historial de movimientos del ticket.
    public function histories(): HasMany
    {
        return $this->hasMany(TicketHistory::class);
    }

        /**
     * Historial de notificaciones por correo del ticket.
     */
    public function emailLogs()
    {
        return $this->hasMany(TicketEmailLog::class);
    }
}