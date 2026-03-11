@extends('layouts.app')

@section('content')
    <div class="mb-3">
        <h1 class="h4 mb-0">Roles et permissions</h1>
        <p class="text-secondary small mb-0">Matrice RBAC institutionnelle.</p>
    </div>

    <div class="row g-3">
        @foreach($roles as $role)
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h6">{{ $role->name }}</h2>
                        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                            @csrf
                            @method('PUT')
                            <div class="row g-2 mt-1">
                                @foreach($permissions as $permission)
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $permission->name }}"
                                                id="perm-{{ $role->id }}-{{ $permission->id }}"
                                                @checked($role->permissions->contains('name', $permission->name))
                                            >
                                            <label class="form-check-label small" for="perm-{{ $role->id }}-{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="btn btn-sm btn-primary mt-3" type="submit">Mettre a jour</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
