<?php

namespace App\Http\Controllers;

use App\Models\TicketEmailLog;
use Illuminate\Http\Request;

class TicketEmailLogController extends Controller
{
    /**
     * Mostrar historial de correos electrónicos.
     */
    public function index(Request $request)
    {
        $query = TicketEmailLog::with('ticket');

        // Filtrar por estado.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrar por tipo de destinatario.
        if ($request->filled('recipient_type')) {
            $query->where('recipient_type', $request->recipient_type);
        }

        // Filtrar por categoría de correo.
        if ($request->filled('email_category')) {
            $query->where('email_category', $request->email_category);
        }

        // Buscar por destinatario, correo, asunto o folio.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('ticket', function ($ticketQuery) use ($search) {
                        $ticketQuery->where(
                            'ticket_number',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Estadísticas generales.
        $totalEnviados = TicketEmailLog::where('status', 'sent')->count();

        $totalFallidos = TicketEmailLog::where('status', 'failed')->count();

        $totalPendientes = TicketEmailLog::where('status', 'pending')->count();

        // Obtener registros paginados.
        $emailLogs = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('emails.history.index', compact(
            'emailLogs',
            'totalEnviados',
            'totalFallidos',
            'totalPendientes'
        ));
    }
}