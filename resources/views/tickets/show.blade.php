@extends('layouts.app')

@section('title', 'Detalle del ticket')

@section('content')

<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detalle del ticket</h2>
            <p class="text-muted mb-0">
                Folio: {{ $ticket->ticket_number }}
            </p>
        </div>

        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">
            Volver al listado
        </a>
        <a href="{{ route('tickets.pdf', $ticket) }}"
        class="btn btn-danger"
        target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Descargar comprobante PDF
        </a>
    </div>

    {{-- Información principal --}}
    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h4 class="fw-bold">{{ $ticket->title }}</h4>

                        <span class="badge bg-primary">
                            {{ config('tickets.statuses.'.$ticket->status, $ticket->status) }}
                        </span>
                    </div>

                    <h6 class="text-muted">Descripción del problema</h6>

                    <p class="mb-4" style="white-space: pre-line;">
                        {{ $ticket->description }}
                    </p>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Categoría</small>
                            <p class="fw-semibold">
                                {{ $ticket->category?->name ?? 'Sin categoría' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Prioridad</small>
                            <p class="fw-semibold">
                                {{ config('tickets.priorities.'.$ticket->priority, $ticket->priority) }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Fecha de registro</small>
                            <p class="fw-semibold">
                                {{ $ticket->created_at?->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Fecha límite de atención</small>
                            <p class="fw-semibold">
                                {{ $ticket->due_at?->format('d/m/Y H:i') ?? 'No definida' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Primera respuesta</small>
                            <p class="fw-semibold">
                                {{ $ticket->first_response_at?->format('d/m/Y H:i') ?? 'Pendiente' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Resolución</small>
                            <p class="fw-semibold">
                                {{ $ticket->resolution ?? 'Pendiente' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">

                      {{-- Evidencias y comentarios del ticket --}}
                            <hr>

                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-paperclip me-1"></i>
                                Evidencias y comentarios
                            </h5>

                            @forelse($ticket->comments->where('is_internal', false) as $comment)

                                <div class="card mb-3 shadow-sm">
                                    <div class="card-body">

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <strong>{{ $comment->user?->name ?? 'Usuario' }}</strong>

                                            <small class="text-muted">
                                                {{ $comment->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>

                                        <p class="mb-3">
                                            {{ $comment->message }}
                                        </p>

                                        @if(!empty($comment->attachments))

                                            <strong class="d-block mb-2">
                                                <i class="bi bi-paperclip me-1"></i>
                                                Archivos adjuntos
                                            </strong>

                                            <div class="row g-3">

                                                @foreach($comment->attachments as $attachment)

                                                    @php
                                                        $extension = strtolower(
                                                            pathinfo($attachment['name'], PATHINFO_EXTENSION)
                                                        );

                                                        $isImage = in_array($extension, [
                                                            'jpg', 'jpeg', 'png', 'webp'
                                                        ]);

                                                        $icon = match($extension) {
                                                            'pdf' => 'bi-file-earmark-pdf text-danger',
                                                            'doc', 'docx' => 'bi-file-earmark-word text-primary',
                                                            'xls', 'xlsx' => 'bi-file-earmark-excel text-success',
                                                            'txt' => 'bi-file-earmark-text text-secondary',
                                                            default => 'bi-file-earmark text-secondary',
                                                        };

                                                        $fileSize = isset($attachment['size'])
                                                            ? number_format($attachment['size'] / 1024, 1) . ' KB'
                                                            : 'Tamaño no disponible';

                                                        $downloadUrl = route('tickets.attachments.download', [
                                                            'ticket' => $ticket->id,
                                                            'filename' => basename($attachment['path'])
                                                        ]);
                                                    @endphp

                                                    <div class="col-md-6 col-lg-4">
                                                        <div class="border rounded-3 p-3 h-100">

                                                            @if($isImage)
                                                                <a href="{{ $downloadUrl }}" target="_blank">
                                                                    <img
                                                                        src="{{ $downloadUrl }}"
                                                                        alt="{{ $attachment['name'] }}"
                                                                        class="img-fluid rounded mb-2"
                                                                        style="width:100%; height:150px; object-fit:cover;"
                                                                    >
                                                                </a>
                                                            @else
                                                                <div class="text-center py-3">
                                                                    <i class="bi {{ $icon }} fs-1"></i>
                                                                </div>
                                                            @endif

                                                            <div class="small fw-semibold text-break mb-1">
                                                                {{ $attachment['name'] }}
                                                            </div>

                                                            <div class="text-muted small mb-2">
                                                                {{ strtoupper($extension) }} · {{ $fileSize }}
                                                            </div>

                                                            <a href="{{ $downloadUrl }}"
                                                            class="btn btn-outline-primary btn-sm w-100">
                                                                <i class="bi bi-download me-1"></i>
                                                                Descargar archivo
                                                            </a>

                                                        </div>
                                                    </div>

                                                @endforeach

                                            </div>

                                        @endif

                                    </div>
                                </div>

                            @empty

                                <p class="text-muted">
                                    Todavía no hay evidencias ni comentarios registrados.
                                </p>

                            @endforelse
                        </div>
                    </div>
                </div>
            {{-- Historial del ticket --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Historial de movimientos</h5>

                    @forelse($ticket->histories->sortByDesc('created_at') as $history)

                        <div class="border-start border-3 ps-3 pb-3 mb-3">

                            <div class="fw-semibold">
                                {{ $history->description ?? $history->event }}
                            </div>

                            <small class="text-muted">
                                {{ $history->user?->name ?? 'Sistema' }}
                                ·
                                {{ $history->created_at?->format('d/m/Y H:i') }}
                            </small>

                        </div>

                    @empty

                        <p class="text-muted mb-0">
                            No hay movimientos registrados.
                        </p>

                    @endforelse

                </div>
            </div>

        </div>

        {{-- Información lateral --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Empleado solicitante</h5>

                    @if($ticket->employee)

                        <p class="mb-1 fw-semibold">
                            {{ $ticket->employee->first_name }}
                            {{ $ticket->employee->last_name }}
                        </p>

                        <small class="text-muted">
                            Código: {{ $ticket->employee->employee_code }}
                        </small>

                    @else

                        <p class="text-muted">No registrado</p>

                    @endif

                    <hr>

                    <h5 class="fw-bold mb-3">Equipo relacionado</h5>

                    @if($ticket->equipment)

                        <p class="mb-1 fw-semibold">
                            {{ $ticket->equipment->inventory_number }}
                        </p>

                        <small class="text-muted">
                            {{ $ticket->equipment->brand }}
                            {{ $ticket->equipment->model }}
                        </small>

                    @else

                        <p class="text-muted">Sin equipo relacionado</p>

                    @endif

                    <hr>

                    <h5 class="fw-bold mb-3">Responsable de atención</h5>

              {{-- Cambiar estatus: solo para el técnico asignado --}}
                @if(auth()->user()->role?->slug === 'tecnico-soporte'
                    && $ticket->assigned_to === auth()->id()
                    && in_array($ticket->status, ['assigned', 'in_progress', 'pending']))

                    <hr>

                    <h5 class="fw-bold mb-3">Actualizar estatus</h5>

                    <form action="{{ route('tickets.status', $ticket) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label for="status" class="form-label">Nuevo estatus</label>

                            <select name="status" id="status" class="form-select" required>
                                @if($ticket->status === 'assigned')
                                    <option value="in_progress">En proceso</option>
                                @elseif($ticket->status === 'in_progress')
                                    <option value="pending">En espera</option>
                                    <option value="pending_confirmation">
                                        Enviar solución al empleado para validación
                                    </option>
                                @elseif($ticket->status === 'pending')
                                    <option value="in_progress">Reanudar atención</option>
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="resolution" class="form-label fw-bold">
                                Descripción de la solución
                            </label>

                            <textarea name="resolution"
                                    id="resolution"
                                    class="form-control"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Describe el trabajo realizado y cómo se solucionó el problema...">{{ old('resolution') }}</textarea>

                            @error('resolution')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Evidencias y archivos adjuntos
                            </label>

                            <div id="drop-area"
                                class="border border-2 border-secondary rounded-3 p-4 text-center"
                                style="cursor:pointer; background:#f8f9fa; border-style:dashed !important;">

                                <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>

                                <p class="mb-1 fw-semibold">Arrastra tus archivos aquí</p>
                                <p class="text-muted small mb-2">O haz clic para seleccionarlos</p>

                                <span class="badge bg-secondary">
                                    Máximo 5 archivos · 10 MB por archivo
                                </span>

                                <input type="file"
                                    name="evidence[]"
                                    id="evidence"
                                    class="d-none"
                                    multiple
                                    accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.txt">
                            </div>

                            <div id="file-list" class="mt-3"></div>
                            <div id="upload-message" class="mt-2 small"></div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            Actualizar estatus
                        </button>

                    </form>
                @endif
                </p>
                {{-- Validación de solución: solo para el empleado solicitante --}}
                @if(auth()->user()->role?->slug === 'empleado'
                    && auth()->user()->employee_id === $ticket->employee_id
                    && $ticket->status === 'pending_confirmation')

                    <hr>

                    <div class="alert alert-info">
                        <h5 class="fw-bold">
                            <i class="bi bi-check-circle me-1"></i>
                            Validación de la solución
                        </h5>

                        <p>
                            El técnico ha indicado que tu problema fue solucionado.
                            Revisa la solución antes de confirmar el cierre del ticket.
                        </p>

                        <p>
                            <strong>Solución registrada:</strong><br>
                            {{ $ticket->resolution ?? 'Sin descripción de solución.' }}
                        </p>

                        <form action="{{ route('tickets.confirm', $ticket) }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-success w-100"
                                    onclick="return confirm('¿Confirmas que el problema quedó solucionado?');">
                                <i class="bi bi-check-circle me-1"></i>
                                Confirmar solución y cerrar ticket
                            </button>
                        </form>
                    </div>

                @endif
                {{-- Rechazar solución: solo para el empleado solicitante --}}
                @if(auth()->user()->role?->slug === 'empleado'
                    && auth()->user()->employee_id === $ticket->employee_id
                    && $ticket->status === 'pending_confirmation')

                    <hr>

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Rechazar solución
                    </h5>

                    <form action="{{ route('tickets.reject-confirmation', $ticket) }}"
                        method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="reason" class="form-label fw-bold">
                                ¿El problema continúa? Explica qué sucede:
                            </label>

                            <textarea
                                name="reason"
                                id="reason"
                                class="form-control"
                                rows="4"
                                maxlength="2000"
                                required
                                placeholder="Describe por qué no quedó solucionado..."
                            >{{ old('reason') }}</textarea>

                            @error('reason')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-danger w-100"
                                onclick="return confirm('¿Deseas rechazar la solución y devolver el ticket al técnico?');">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Rechazar solución
                        </button>
                    </form>

                @endif

                {{-- Cancelar ticket: solo para el empleado solicitante --}}
                    @if(auth()->user()->role?->slug === 'empleado'
                        && $ticket->status === 'open'
                        && $ticket->assigned_to === null)

                        <form action="{{ route('tickets.cancel', $ticket) }}"
                            method="POST"
                            onsubmit="return confirm('¿Estás seguro de cancelar este ticket?');">

                            @csrf

                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-x-circle me-1"></i>
                                Cancelar ticket
                            </button>

                        </form>

                    @endif
                {{-- Formulario disponible para administradores y supervisores --}}
                @if(in_array(auth()->user()->role?->slug, ['administrador', 'supervisor'])
                    && !in_array($ticket->status, ['resolved', 'closed', 'cancelled']))

                    <form action="{{ route('tickets.assign', $ticket) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="assigned_to" class="form-label">
                                Seleccionar técnico
                            </label>

                            <select name="assigned_to" id="assigned_to"
                                    class="form-select" required>

                                <option value="">Seleccionar técnico</option>

                                @foreach(\App\Models\User::where('is_active', true)
                                    ->whereHas('role', function ($query) {
                                        $query->where('slug', 'tecnico-soporte')
                                            ->where('is_active', true);
                                    })
                                    ->orderBy('name')
                                    ->get() as $technician)

                                    <option value="{{ $technician->id }}"
                                        @selected($ticket->assigned_to == $technician->id)>
                                        {{ $technician->name }}
                                    </option>

                                @endforeach

                            </select>

                            @error('assigned_to')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Asignar técnico
                        </button>
                    </form>

                @endif

                </div>
            </div>

        </div>

    </div>

</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropArea = document.getElementById('drop-area');
    const fileInput = document.getElementById('evidence');
    const fileList = document.getElementById('file-list');
    const message = document.getElementById('upload-message');

    if (!dropArea || !fileInput || !fileList || !message) return;

    const MAX_FILES = 5;
    const MAX_SIZE = 10 * 1024 * 1024;

    const allowedExtensions = [
        'jpg', 'jpeg', 'png', 'webp',
        'pdf', 'doc', 'docx',
        'xls', 'xlsx', 'txt'
    ];

    let selectedFiles = [];

    function formatSize(bytes) {
        return bytes >= 1024 * 1024
            ? (bytes / 1024 / 1024).toFixed(2) + ' MB'
            : (bytes / 1024).toFixed(1) + ' KB';
    }

    function getIcon(extension) {
        const icons = {
            pdf: 'bi-file-earmark-pdf text-danger',
            doc: 'bi-file-earmark-word text-primary',
            docx: 'bi-file-earmark-word text-primary',
            xls: 'bi-file-earmark-excel text-success',
            xlsx: 'bi-file-earmark-excel text-success',
            txt: 'bi-file-earmark-text text-secondary'
        };

        return icons[extension] || 'bi-file-earmark-image text-info';
    }

    function renderFiles() {
        fileList.innerHTML = '';

        if (selectedFiles.length === 0) {
            fileList.textContent = 'No hay archivos seleccionados.';
            fileList.className = 'mt-3 small text-muted';
            return;
        }

        fileList.className = 'mt-3';

        selectedFiles.forEach((file, index) => {
            const extension = file.name.split('.').pop().toLowerCase();
            const container = document.createElement('div');

            container.className =
                'd-flex align-items-center gap-3 border rounded p-2 mb-2';

            if (['jpg', 'jpeg', 'png', 'webp'].includes(extension)) {
                const preview = document.createElement('img');
                preview.src = URL.createObjectURL(file);
                preview.style.width = '65px';
                preview.style.height = '65px';
                preview.style.objectFit = 'cover';
                preview.className = 'rounded';

                container.appendChild(preview);
            } else {
                const icon = document.createElement('i');
                icon.className = `bi ${getIcon(extension)} fs-2`;
                container.appendChild(icon);
            }

            const info = document.createElement('div');
            info.className = 'flex-grow-1';

            const name = document.createElement('div');
            name.className = 'fw-semibold small';
            name.textContent = file.name;

            const size = document.createElement('div');
            size.className = 'text-muted small';
            size.textContent = formatSize(file.size);

            info.appendChild(name);
            info.appendChild(size);
            container.appendChild(info);

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-outline-danger btn-sm';
            removeButton.innerHTML = '<i class="bi bi-trash"></i> Quitar';
            removeButton.addEventListener('click', function (event) {
                event.stopPropagation();
                selectedFiles.splice(index, 1);
                updateInput();
                renderFiles();
                showMessage('Archivo quitado de la selección.', 'success');
            });

            container.appendChild(removeButton);
            fileList.appendChild(container);
        });
    }

    function showMessage(text, type) {
        message.textContent = text;
        message.className = 'mt-2 small text-' + type;
    }

    function updateInput() {
        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });

        fileInput.files = dataTransfer.files;
    }

    function addFiles(files) {
        const incoming = Array.from(files);

        if (selectedFiles.length + incoming.length > MAX_FILES) {
            showMessage('Solo puedes seleccionar un máximo de 5 archivos.', 'danger');
            return;
        }

        for (const file of incoming) {
            const extension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(extension)) {
                showMessage('Formato no permitido: ' + file.name, 'danger');
                return;
            }

            if (file.size > MAX_SIZE) {
                showMessage('El archivo supera los 10 MB: ' + file.name, 'danger');
                return;
            }
        }

        selectedFiles = selectedFiles.concat(incoming);
        updateInput();
        renderFiles();

        showMessage(
            selectedFiles.length + ' de 5 archivos seleccionados.',
            'success'
        );
    }

    dropArea.addEventListener('click', function () {
        fileInput.click();
    });

    fileInput.addEventListener('change', function () {
        const files = Array.from(fileInput.files);
        fileInput.value = '';
        addFiles(files);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            event.stopPropagation();
            dropArea.classList.add('border-primary', 'bg-light');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            event.stopPropagation();
            dropArea.classList.remove('border-primary', 'bg-light');
        });
    });

    dropArea.addEventListener('drop', function (event) {
        addFiles(event.dataTransfer.files);
    });

    renderFiles();
});
</script>