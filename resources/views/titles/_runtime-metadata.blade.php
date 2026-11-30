@if ($title->type === 'movie' && $title->duration_minutes)
    <p class="title-detail__meta">Duración: {{ $title->duration_minutes }} min</p>
@elseif ($title->type === 'series' && ($title->seasons_count || $title->episodes_count || $title->duration_minutes))
    <p class="title-detail__meta">
        @if ($title->seasons_count)
            {{ $title->seasons_count }} {{ $title->seasons_count === 1 ? 'temporada' : 'temporadas' }}
        @endif
        @if ($title->episodes_count)
            @if ($title->seasons_count) · @endif
            {{ $title->episodes_count }} {{ $title->episodes_count === 1 ? 'episodio' : 'episodios' }}
        @endif
        @if ($title->duration_minutes)
            @if ($title->seasons_count || $title->episodes_count) · @endif
            {{ $title->duration_minutes }} min por episodio
        @endif
    </p>
@endif
