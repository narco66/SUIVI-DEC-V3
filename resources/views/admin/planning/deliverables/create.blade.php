@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="card border-0 shadow-sm"><div class="card-body p-4"><h1 class="h5 mb-3">Creer un livrable</h1>
        <form method="POST" action="{{ route('admin.deliverables.store') }}">@csrf
            @include('admin.planning.deliverables.form', ['deliverable' => null])
        </form>
    </div></div>
@endsection
