@extends('layouts.app')
@section('content')
    <section class="admin-page">
        <div class="admin-page__header"><h1>Usuarios</h1></div>
        <form class="admin-list-search" method="GET" action="{{ route('admin.users.index') }}">
            <label for="users-search">Buscar usuario por nombre o correo</label>
            <div class="admin-list-search__controls">
                <input id="users-search" name="search" type="search" value="{{ $search }}" placeholder="Nombre o correo electrónico">
                <button class="admin-button" type="submit">Buscar</button>
                @if ($search !== '')
                    <a class="admin-list-search__clear" href="{{ route('admin.users.index') }}">Limpiar</a>
                @endif
            </div>
        </form>
        <div class="admin-table-wrap"><table class="admin-table">
            <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Reseñas</th><th>Valoraciones</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td>{{ $user->reviews_count }}</td><td>{{ $user->ratings_count }}</td><td><a href="{{ route('admin.users.edit', $user) }}">Editar</a></td></tr>
                @empty
                    <tr><td colspan="6">{{ $search !== '' ? 'No se encontraron usuarios.' : 'No hay usuarios.' }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
        @include('admin._pagination', ['paginator' => $users, 'label' => 'Paginación de usuarios'])
    </section>
@endsection
