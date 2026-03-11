@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Centre de notifications</h1>
        <div class="d-flex gap-2">
            @can('notification.manage')
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.notifications.preferences.edit') }}">Parametres</a>
            @endcan
            <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-outline-secondary btn-sm" type="submit">Tout marquer lu</button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Etat</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($notifications as $notification)
                    <tr>
                        <td>{{ $notification->data['event_type'] ?? $notification->type }}</td>
                        <td>{{ $notification->data['message'] ?? '-' }}</td>
                        <td>{{ $notification->created_at?->format('Y-m-d H:i') }}</td>
                        <td>
                            @if($notification->read_at)
                                <span class="badge bg-success">Lue</span>
                            @else
                                <span class="badge bg-warning text-dark">Non lue</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(!$notification->read_at)
                                <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Marquer lue</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary">Aucune notification.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $notifications->links() }}</div>
    </div>
@endsection
