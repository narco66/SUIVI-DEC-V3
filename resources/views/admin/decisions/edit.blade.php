@extends('layouts.app')

@section('title', 'Modifier la décision')

@section('breadcrumb')
    <a href="{{ route('admin.decisions.index') }}" class="text-muted text-decoration-none">Décisions</a>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>{{ $decision->code }}</span>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h1 class="h5 mb-0 fw-700">Modifier la décision <span class="text-primary">{{ $decision->code }}</span></h1>
    </div>
    <div class="card-body p-4">
        <form method="POST"
              action="{{ route('admin.decisions.update', $decision) }}"
              enctype="multipart/form-data"
              novalidate>
            @csrf
            @method('PUT')
            @include('admin.decisions.partials.form', ['decision' => $decision, 'scannedDocuments' => $scannedDocuments])
        </form>
    </div>
</div>
@endsection
