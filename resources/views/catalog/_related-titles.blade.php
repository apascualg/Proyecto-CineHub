@if ($related->isNotEmpty())
    <section class="related-titles">
        <h2>Títulos relacionados</h2>
        <div class="catalog-grid">
            @foreach ($related as $item)
                <a href="{{ route('catalog.show', $item) }}" class="movie-card__link">
                    <article class="movie-card">
                        @if ($item->poster_path)
                            <img class="movie-card__poster movie-card__poster--image" src="{{ $item->poster_path }}" alt="Portada de {{ $item->title }}" loading="lazy">
                        @else
                            <div class="movie-card__poster movie-card__poster--fallback poster--fallback" aria-hidden="true"></div>
                        @endif
                        <div class="movie-card__body">
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->genres->pluck('name')->join(' · ') }}</p>
                        </div>
                    </article>
                </a>
            @endforeach
        </div>
    </section>
@endif
