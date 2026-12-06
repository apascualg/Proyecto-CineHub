@if ($paginator->hasPages())
    <nav class="catalog-pagination admin-pagination" aria-label="{{ $label }}">
        @if ($paginator->onFirstPage())
            <span class="catalog-pagination__link catalog-pagination__link--disabled" aria-disabled="true">Anterior</span>
        @else
            <a class="catalog-pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
        @endif

        @if ($paginator->hasMorePages())
            <a class="catalog-pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
        @else
            <span class="catalog-pagination__link catalog-pagination__link--disabled" aria-disabled="true">Siguiente</span>
        @endif
    </nav>
@endif
