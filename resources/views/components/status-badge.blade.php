@props(['status', 'type' => 'decision'])

@php
$decisionMap = [
    'draft'              => ['label' => 'Brouillon',   'class' => 'badge-draft'],
    'pending_validation' => ['label' => 'En attente',  'class' => 'badge-pending'],
    'active'             => ['label' => 'Active',      'class' => 'badge-active'],
    'in_progress'        => ['label' => 'En cours',    'class' => 'badge-in_progress'],
    'validated'          => ['label' => 'Validée',     'class' => 'badge-validated'],
    'completed'          => ['label' => 'Achevée',     'class' => 'badge-completed'],
    'delayed'            => ['label' => 'En retard',   'class' => 'badge-delayed'],
    'blocked'            => ['label' => 'Bloquée',     'class' => 'badge-blocked'],
    'closed'             => ['label' => 'Clôturée',    'class' => 'badge-closed'],
    'cancelled'          => ['label' => 'Annulée',     'class' => 'badge-cancelled'],
];

$sessionMap = [
    'draft'     => ['label' => 'Brouillon', 'class' => 'badge-draft'],
    'scheduled' => ['label' => 'Planifiée', 'class' => 'badge-pending'],
    'open'      => ['label' => 'En cours',  'class' => 'badge-in_progress'],
    'closed'    => ['label' => 'Clôturée', 'class' => 'badge-closed'],
    'cancelled' => ['label' => 'Annulée',  'class' => 'badge-cancelled'],
];

$validationMap = [
    'draft'     => ['label' => 'Brouillon',   'class' => 'badge-draft'],
    'submitted' => ['label' => 'Soumis',      'class' => 'badge-pending'],
    'approved'  => ['label' => 'Approuvé',    'class' => 'badge-validated'],
    'rejected'  => ['label' => 'Rejeté',      'class' => 'badge-blocked'],
    'cancelled' => ['label' => 'Annulé',      'class' => 'badge-cancelled'],
];

$map = match($type) {
    'session'    => $sessionMap,
    'validation' => $validationMap,
    default      => $decisionMap,
};

$statusStr = $status instanceof \BackedEnum ? $status->value : (string) $status;
$item = $map[$statusStr] ?? ['label' => $statusStr, 'class' => 'badge-draft'];
@endphp

<span class="badge-status {{ $item['class'] }}">{{ $item['label'] }}</span>
