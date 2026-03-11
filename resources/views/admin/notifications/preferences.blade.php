@extends('layouts.app')
@section('content')
    <h1 class="h4 mb-3">Parametres de notification</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.notifications.preferences.update') }}">
                @csrf
                @method('PUT')
                @php
                    $rows = [
                        'validation_submitted' => 'Validation soumise',
                        'validation_final' => 'Validation finale',
                        'operational_alert' => 'Alerte operationnelle',
                        'decision_update' => 'Mise a jour decision',
                        'system' => 'Systeme',
                    ];
                @endphp
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Evenement</th>
                                <th>Base interne</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $prefix => $label)
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td>
                                        <input type="checkbox" name="{{ $prefix }}_database" value="1" @checked(old($prefix.'_database', $preference->{$prefix.'_database'}))>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="{{ $prefix }}_mail" value="1" @checked(old($prefix.'_mail', $preference->{$prefix.'_mail'}))>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
