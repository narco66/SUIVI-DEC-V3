@extends('layouts.app')

@section('title', 'Créer une décision')

@section('breadcrumb')
    <a href="{{ route('admin.decisions.index') }}" class="text-muted text-decoration-none">Décisions</a>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>Nouvelle décision</span>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h1 class="h5 mb-0 fw-700">Créer une décision</h1>
    </div>
    <div class="card-body p-4">
        <form method="POST"
              action="{{ route('admin.decisions.store') }}"
              enctype="multipart/form-data"
              novalidate>
            @csrf
            @include('admin.decisions.partials.form', ['decision' => null, 'scannedDocuments' => collect()])
        </form>
    </div>
</div>
@endsection
