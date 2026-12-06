@extends('layouts.app')
@section('content')
    <section class="admin-page">
        <div class="admin-page__header"><h1>Créditos</h1><a class="admin-button" href="{{ route('admin.credits.create') }}">Nuevo crédito</a></div>
        <form class="admin-list-search" method="GET" action="{{ route('admin.credits.index') }}">
            <label for="credits-search">Buscar por título, persona o personaje</label>
            <div class="admin-list-search__controls">
                <input id="credits-search" name="search" type="search" value="{{ $search }}" placeholder="Título, persona o personaje">
                <button class="admin-button" type="submit">Buscar</button>
                @if ($search !== '')
                    <a class="admin-list-search__clear" href="{{ route('admin.credits.index') }}">Limpiar</a>
                @endif
            </div>
        </form>
        <div class="admin-table-wrap"><table class="admin-table">
            <thead><tr><th>Título</th><th>Persona</th><th>Rol</th><th>Personaje</th><th>Orden</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($credits as $credit)
                    <tr><td>{{ $credit->title->title }}</td><td>{{ $credit->person->name }}</td><td>{{ $credit->role_type }}</td><td>{{ $credit->character_name ?: '—' }}</td><td>{{ $credit->billing_order ?: '—' }}</td><td class="admin-table__actions">
                        <a href="{{ route('admin.credits.edit', $credit) }}">Editar</a>
                        <form method="POST" action="{{ route('admin.credits.destroy', $credit) }}" onsubmit="return confirm('¿Eliminar este crédito?')">@csrf @method('DELETE')<button class="admin-danger" type="submit">Eliminar</button></form>
                    </td></tr>
                @empty
                    <tr><td colspan="6">{{ $search !== '' ? 'No se encontraron créditos.' : 'No hay créditos.' }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
        @include('admin._pagination', ['paginator' => $credits, 'label' => 'Paginación de créditos'])
    </section>
@endsection
