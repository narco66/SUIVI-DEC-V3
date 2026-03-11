@extends('layouts.app')

@section('content')
    @include('admin.planning._nav')
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <h1 class="h5 mb-3">Modifier le plan d'action</h1>
        <form method="POST" action="{{ route('admin.action-plans.update', $actionPlan) }}">
            @csrf @method('PUT')
            @include('admin.planning.action-plans.form', ['actionPlan' => $actionPlan])
        </form>
    </div></div>
@endsection
