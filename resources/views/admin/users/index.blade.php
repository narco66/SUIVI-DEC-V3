@extends('layouts.app')
@section('title', 'Utilisateurs')

@section('breadcrumb')
    <li class="breadcrumb-item active">Utilisateurs</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-start mb-3">
    <div class="sd-page-header mb-0">
        <h1><i class="bi bi-people-fill me-2"></i>Utilisateurs</h1>
        <p class="sd-page-subtitle">Gestion des comptes institutionnels et des accès à la plateforme.</p>
    </div>
    @can('users.manage')
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-action mt-1">
            <i class="bi bi-person-plus-fill"></i> Nouvel utilisateur
        </a>
    @endcan
</div>

{{-- Filters --}}
<form method="GET" class="sd-filters mb-3">
    <div style="flex:1;min-width:180px;">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="Rechercher nom, email…" value="{{ request('search') }}">
    </div>
    <select name="active" class="form-select form-select-sm" style="max-width:140px;">
        <option value="">Tous</option>
        <option value="1" @selected(request('active') === '1')>Actifs</option>
        <option value="0" @selected(request('active') === '0')>Inactifs</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-search me-1"></i>Filtrer
    </button>
    @if(request()->hasAny(['search','active']))
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-x-lg"></i>
        </a>
    @endif
</form>

<div class="sd-table-wrap">
    <div class="table-responsive">
        <table class="table sd-table mb-0">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th style="width:220px;">Email</th>
                    <th style="width:120px;">Institution</th>
                    <th style="width:160px;">Rôle(s)</th>
                    <th style="width:80px;">Statut</th>
                    <th style="width:120px;">Dernière connexion</th>
                    <th class="text-end" style="width:100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="sd-user-avatar" style="width:36px;height:36px;font-size:.8rem;background:{{ ['#1B3A6B','#6f42c1','#0d6efd','#198754','#fd7e14'][crc32($user->email) % 5] }}">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-600 text-dark fs-13">{{ $user->name }}</div>
                                @if($user->code)
                                    <div class="fs-11 text-muted">{{ $user->code }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="fs-12 text-muted">{{ $user->email }}</td>
                    <td class="fs-12 text-muted">{{ $user->institution?->name ?? '—' }}</td>
                    <td>
                        @forelse($user->roles as $role)
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-600" style="font-size:.7rem;border-radius:4px;">
                                {{ $role->name }}
                            </span>
                        @empty
                            <span class="text-muted fs-12">—</span>
                        @endforelse
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge-status badge-validated">Actif</span>
                        @else
                            <span class="badge-status badge-cancelled">Inactif</span>
                        @endif
                    </td>
                    <td class="fs-12 text-muted">
                        @if($user->last_login_at)
                            <span title="{{ $user->last_login_at->format('d/m/Y H:i') }}">
                                {{ $user->last_login_at->diffForHumans() }}
                            </span>
                        @else
                            <span class="text-muted">Jamais</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            @can('update', $user)
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="btn btn-outline-primary btn-action" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan
                            @can('delete', $user)
                                <form class="d-inline" method="POST"
                                      action="{{ route('admin.users.destroy', $user) }}"
                                      onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-action" title="Supprimer">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="sd-empty">
                            <div class="sd-empty-icon"><i class="bi bi-person-slash"></i></div>
                            <div class="sd-empty-title">Aucun utilisateur trouvé</div>
                            <div class="sd-empty-text">Aucun compte ne correspond aux critères de recherche.</div>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="sd-table-footer d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fs-12 text-muted">{{ $users->total() }} utilisateur(s) au total</span>
        {{ $users->withQueryString()->links() }}
    </div>
</div>

@endsection
