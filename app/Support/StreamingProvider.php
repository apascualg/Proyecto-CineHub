<?php

namespace App\Support;

class StreamingProvider
{
    public static function normalize(array $providers): array
    {
        $normalized = [];

        foreach ($providers as $provider) {
            $name = is_array($provider)
                ? trim((string) ($provider['name'] ?? ''))
                : trim((string) $provider);

            if ($name === '') {
                continue;
            }

            $canonical = self::canonicalName($name);
            $key = mb_strtolower($canonical);

            if (isset($normalized[$key])) {
                continue;
            }

            $normalized[$key] = [
                'name' => $canonical,
                'logo_url' => is_array($provider) ? ($provider['logo_url'] ?? null) : null,
                'url' => self::officialUrl($canonical),
            ];
        }

        return array_values($normalized);
    }

    public static function canonicalName(string $name): string
    {
        $compact = mb_strtolower(trim($name));
        $compact = preg_replace('/\s+(with ads|ads|con anuncios)$/i', '', $compact);

        return match (true) {
            str_contains($compact, 'netflix') => 'Netflix',
            str_contains($compact, 'amazon prime video') || str_contains($compact, 'prime video') => 'Amazon Prime Video',
            str_contains($compact, 'amazon video') => 'Amazon Prime Video',
            str_contains($compact, 'disney') => 'Disney+',
            str_contains($compact, 'hbo max') || str_contains($compact, 'max') => 'HBO Max',
            str_contains($compact, 'apple tv') => 'Apple TV',
            str_contains($compact, 'paramount') => 'Paramount+',
            str_contains($compact, 'movistar') => 'Movistar Plus+',
            str_contains($compact, 'filmin') => 'Filmin',
            str_contains($compact, 'skyshowtime') => 'SkyShowtime',
            str_contains($compact, 'atresplayer') => 'Atresplayer',
            str_contains($compact, 'rtve') => 'RTVE Play',
            str_contains($compact, 'pluto') => 'Pluto TV',
            str_contains($compact, 'rakuten') => 'Rakuten TV',
            str_contains($compact, 'mubi') => 'MUBI',
            str_contains($compact, 'youtube') => 'YouTube',
            default => trim($name),
        };
    }

    public static function officialUrl(string $name): ?string
    {
        $providerName = mb_strtolower($name);
        $homepages = [
            'skyshowtime' => 'https://www.skyshowtime.com/es',
            'sky showtime' => 'https://www.skyshowtime.com/es',
            'netflix' => 'https://www.netflix.com/es/',
            'prime video' => 'https://www.primevideo.com/',
            'amazon video' => 'https://www.primevideo.com/',
            'disney' => 'https://www.disneyplus.com/es-es/',
            'hbo max' => 'https://play.max.com/',
            'apple tv' => 'https://tv.apple.com/es/',
            'paramount' => 'https://www.paramountplus.com/es/',
            'movistar' => 'https://www.movistarplus.es/',
            'filmin' => 'https://www.filmin.es/',
            'atresplayer' => 'https://www.atresplayer.com/',
            'atres player' => 'https://www.atresplayer.com/',
            'rtve' => 'https://www.rtve.es/play/',
            'pluto tv' => 'https://pluto.tv/es/',
            'rakuten' => 'https://rakuten.tv/es',
            'mubi' => 'https://mubi.com/es',
            'youtube' => 'https://www.youtube.com/',
            'crunchyroll' => 'https://www.crunchyroll.com/',
            'tivify' => 'https://www.tivify.tv/',
            'acontra plus' => 'https://acontraplus.com/',
            'flixolé' => 'https://flixole.com/',
            'flixole' => 'https://flixole.com/',
            'animebox' => 'https://anime-box.com/',
            'kocowa' => 'https://www.kocowa.com/en_us/main',
            'tencent video' => 'https://wetv.vip/',
            'philo' => 'https://www.philo.com/',
            'discovery' => 'https://www.discoveryplus.com/',
            'hulu' => 'https://www.hulu.com/',
            'vix' => 'https://vix.com/',
            'sundance now' => 'https://www.sundancenow.com/',
            'sony pictures core' => 'https://www.sonypicturescore.com/',
            'lionsgate' => 'https://www.lionsgateplus.com/es/es/',
            'jonu play' => 'https://jonuplay.com/',
            'angel studios' => 'https://www.angel.com/',
            'hidive' => 'https://www.hidive.com/',
            'justwatch' => 'https://www.justwatch.com/',
            'fubo' => 'https://www.fubo.tv/',
            'criterion channel' => 'https://www.criterionchannel.com/',
            'lifetime movie club' => 'https://www.lifetimemovieclub.com/',
            'ovid' => 'https://ovid.tv/',
            'amc' => 'https://www.amcplus.com/',
            'britbox' => 'https://www.britbox.com/',
            'peacock' => 'https://www.peacocktv.com/',
            'darkroom' => 'https://www.darkroom.film/',
            'hayu' => 'https://www.hayu.com/',
            'bloodstream' => 'https://home.bloodstreamtv.com/',
            'fandor' => 'https://www.fandor.com/',
            'screambox' => 'https://www.screambox.com/',
            'midnight pulp' => 'https://www.midnightpulp.com/',
            'cultpix' => 'https://www.cultpix.com/',
            'acorn' => 'https://acorn.tv/',
            'spectrum' => 'https://www.spectrum.com/',
            'artiflix' => 'https://artiflix.com/',
            'artify' => 'https://artify.tv/en/',
            'tnt' => 'https://www.tntdrama.com/',
            'retrocrush' => 'https://explore.retrocrush.tv/',
            'asiancrush' => 'https://www.asiancrush.com/',
            'guidedoc' => 'https://guidedoc.tv/',
            'pbs' => 'https://www.pbs.org/video/',
            'shudder' => 'https://www.shudder.com/',
            'flixfling' => 'https://www.flixfling.com/',
            'hi-yah' => 'https://www.hi-yah.com/',
            'hi yah' => 'https://www.hi-yah.com/',
            'cineverse' => 'https://www.cineverse.com/',
            'here tv' => 'https://www.heretv.com/',
            'hallmark' => 'https://www.hallmarkplus.com/',
            'shadowz' => 'https://www.shadowz.fr/',
            'kino film collection' => 'https://watch.kinofilmcollection.com/browse',
            'pure flix' => 'https://www.pureflix.com/',
            'history vault' => 'https://www.historyvault.com/',
            'kanopy' => 'https://www.kanopy.com/',
            'bfi player' => 'https://player.bfi.org.uk/',
            'arrow' => 'https://www.arrow-player.com/',
            'pash' => 'https://www.pash.tv/',
            'starz' => 'https://www.starz.com/',
            'moviesphere' => 'https://moviesphereplus.com/',
            'the great courses' => 'https://www.thegreatcoursesplus.com/',
            'bbc player' => 'https://www.bbc.co.uk/iplayer',
            'dove' => 'https://www.dovechannel.com/',
            'passionflix' => 'https://passionflix.com/',
            'mgm plus' => 'https://www.mgmplus.com/',
            'mgm+' => 'https://www.mgmplus.com/',
        ];

        foreach ($homepages as $provider => $homepage) {
            if (str_contains($providerName, $provider)) {
                return $homepage;
            }
        }

        if (str_contains($providerName, 'amazon channel')) {
            return 'https://www.primevideo.com/';
        }

        if (str_contains($providerName, 'roku premium channel')) {
            return 'https://www.roku.com/';
        }

        return null;
    }
}
