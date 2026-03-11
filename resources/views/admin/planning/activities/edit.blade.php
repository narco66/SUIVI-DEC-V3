@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="card border-0 shadow-sm"><div class="card-body p-4"><h1 class="h5 mb-3">Modifier une activite</h1>
        <form method="POST" action="{{ route('admin.activities.update', $activity) }}">@csrf @method('PUT')
            @include('admin.planning.activities.form', ['activity' => $activity])
        </form>
    </div></div>
@endsection
