@extends('central.layouts.app')

@section('page-title', 'Administradores Centrales')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Todos los Administradores</h2>
            <a href="{{ route('central.admins.create') }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuevo Administrador
            </a>
        </div>

        @if($admins->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                        <tr>
                            <td><strong>{{ $admin->name }}</strong></td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('central.admins.edit', $admin) }}" class="btn btn-secondary btn-sm">Editar</a>
                                    <form action="{{ route('central.admins.destroy', $admin) }}" method="POST"
                                        style="display: inline;" onsubmit="return confirm('¿Eliminar este administrador?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <p>No hay administradores registrados.</p>
            </div>
        @endif
    </div>
@endsection