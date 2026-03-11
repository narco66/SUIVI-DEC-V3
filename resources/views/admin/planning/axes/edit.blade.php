@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <h1 class="h5 mb-3">Modifier un axe</h1>
        <form method="POST" action="{{ route('admin.axes.update', $axis) }}">@csrf @method('PUT')
            @include('admin.planning.axes.form', ['axis' => $axis])
        </form>
    </div></div>
@endsection
