@extends('layouts.app')

@section('content')
    <section class="admin-page">
        <div class="admin-page__header">
            <h1>Películas y series</h1>
            <div class="admin-table__actions">
                <a class="admin-button" href="{{ route('admin.tmdb.search') }}">Importar desde TMDB</a>
                <a class="admin-button" href="{{ route('admin.titles.create') }}">Nuevo título</a>
            </div>
        </div>
        <form class="admin-title-search" method="GET" action="{{ route('admin.titles.index') }}">
            <label for="title-search">Buscar por título</label>
            <div class="admin-title-search__controls">
                <input id="title-search" name="title" type="search" value="{{ $search }}" placeholder="Escribe el nombre de una película o serie">
                <button class="admin-button" type="submit">Buscar</button>
                @if ($search !== '')
                    <a class="admin-title-search__clear" href="{{ route('admin.titles.index') }}">Limpiar</a>
                @endif
            </div>
        </form>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Título</th><th>Tipo</th><th>Estado</th><th>Géneros</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($titles as $title)
                        <tr>
                            <td>{{ $title->title }}</td>
                            <td>{{ $title->type === 'series' ? 'Serie' : 'Película' }}</td>
                            <td><span class="admin-status admin-status--{{ $title->status }}">{{ $title->status === 'published' ? 'Publicado' : 'Borrador' }}</span></td>
                            <td>{{ $title->genres->pluck('name')->join(', ') ?: '—' }}</td>
                            <td class="admin-table__actions admin-title-actions">
                                <a href="{{ route('admin.titles.edit', $title) }}">Editar</a>
                                <form method="POST" action="{{ route('admin.titles.toggle-status', $title) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">{{ $title->status === 'published' ? 'Desactivar' : 'Publicar' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.titles.destroy', $title) }}" onsubmit="return confirm('¿Eliminar este título?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                @if ($search !== '')
                                    No se encontraron títulos que coincidan con «{{ $search }}».
                                @else
                                    No hay títulos.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($titles->hasPages())
            <nav class="catalog-pagination admin-pagination" aria-label="Paginación de títulos">
                @if ($titles->onFirstPage())
                    <span class="catalog-pagination__link catalog-pagination__link--disabled" aria-disabled="true">Anterior</span>
                @else
                    <a class="catalog-pagination__link" href="{{ $titles->previousPageUrl() }}" rel="prev">Anterior</a>
                @endif

                @if ($titles->hasMorePages())
                    <a class="catalog-pagination__link" href="{{ $titles->nextPageUrl() }}" rel="next">Siguiente</a>
                @else
                    <span class="catalog-pagination__link catalog-pagination__link--disabled" aria-disabled="true">Siguiente</span>
                @endif
            </nav>
        @endif
    </section>
@endsection
