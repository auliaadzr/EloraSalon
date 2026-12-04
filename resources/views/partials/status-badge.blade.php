@php
    $statusMap = [
        'pending' => ['Menunggu', 'warning text-dark'],
        'confirmed' => ['Dikonfirmasi', 'info text-dark'],
        'completed' => ['Selesai', 'success'],
        'cancelled' => ['Dibatalkan', 'danger'],
    ];
    [$statusLabel, $statusClass] = $statusMap[$status] ?? [$status, 'secondary'];
@endphp
<span class="badge bg-{{ $statusClass }}">{{ $statusLabel }}</span>