@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="card border-0 shadow-sm"><div class="card-body p-4"><h1 class="h5 mb-3">Modifier une action</h1>
        <form method="POST" action="{{ route('admin.plan-actions.update', $planAction) }}">@csrf @method('PUT')
            @include('admin.planning.actions.form', ['planAction' => $planAction])
        </form>
    </div></div>
@endsection
