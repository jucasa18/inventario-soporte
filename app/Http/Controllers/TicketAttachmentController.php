<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Storage;

class TicketAttachmentController extends Controller
{
    public function download(Ticket $ticket, string $filename)
    {
        $user = auth()->user();

        $hasAccess =
            $user->role?->slug === 'administrador'
            || $user->role?->slug === 'supervisor'
            || (
                $user->role?->slug === 'tecnico-soporte'
                && $ticket->assigned_to === $user->id
            )
            || (
                $user->role?->slug === 'empleado'
                && $user->employee_id === $ticket->employee_id
            );

        abort_unless(
            $hasAccess,
            403,
            'No tienes permiso para consultar esta evidencia.'
        );

        $path = "tickets/{$ticket->id}/{$filename}";

        $exists = $ticket->comments()
            ->whereNotNull('attachments')
            ->get()
            ->contains(function ($comment) use ($path) {
                return collect($comment->attachments ?? [])
                    ->contains('path', $path);
            });

        abort_unless(
            $exists && Storage::disk('local')->exists($path),
            404,
            'El archivo solicitado no existe.'
        );

        return Storage::disk('local')->download($path);
    }
}