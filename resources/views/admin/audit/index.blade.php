@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Journal d'audit</h1>
        @can('audit.export')
            <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.audit.export.csv', request()->query()) }}">Exporter CSV</a>
        @endcan
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label" for="action">Action</label>
                    <select id="action" class="form-select" name="action">
                        <option value="">Toutes</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="user_id">User ID</label>
                    <input id="user_id" class="form-control" name="user_id" value="{{ request('user_id') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="date_from">De</label>
                    <input id="date_from" class="form-control" type="date" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="date_to">A</label>
                    <input id="date_to" class="form-control" type="date" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="q">Recherche</label>
                    <input id="q" class="form-control" name="q" value="{{ request('q') }}" placeholder="URL, IP, request_id...">
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Filtrer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Objet</th>
                    <th>IP</th>
                    <th>Methode</th>
                    <th>URL</th>
                </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $log->user?->email ?? 'system' }}</td>
                        <td>{{ $log->action }}</td>
                        <td>{{ class_basename((string) $log->auditable_type) }} #{{ $log->auditable_id }}</td>
                        <td>{{ $log->ip_address }}</td>
                        <td>{{ $log->method }}</td>
                        <td class="text-truncate" style="max-width: 320px;">{{ $log->url }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-secondary">Aucune trace d'audit.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $logs->links() }}</div>
    </div>
@endsection
