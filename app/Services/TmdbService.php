<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TmdbService
{
    private PendingRequest $http;
    private ?string $apiKey = null;

    public function __construct()
    {
        $token = config('tmdb.token');
        $apiKey = config('tmdb.api_key');

        if (is_string($token) && trim($token) !== '') {
            $this->http = Http::baseUrl(config('tmdb.base_url'))
                ->withToken($token)
                ->acceptJson()
                ->timeout(15)
                ->withOptions(['verify' => $this->caBundle()]);

            return;
        }

        if (is_string($apiKey) && trim($apiKey) !== '') {
            $this->apiKey = $apiKey;
            $this->http = Http::baseUrl(config('tmdb.base_url'))
                ->acceptJson()
                ->timeout(15)
                ->withOptions(['verify' => $this->caBundle()]);

            return;
        }

        throw new RuntimeException('Configura TMDB_API_KEY o TMDB_API_TOKEN en el archivo .env.');
    }

    public function search(string $query, string $type = 'movie'): array
    {
        $endpoint = $type === 'series' ? '/search/tv' : '/search/movie';

        $response = $this->http->get($endpoint, $this->authenticatedParams([
            'query' => $query,
            'language' => 'es-ES',
            'include_adult' => false,
        ]));

        $response->throw();

        return $response->json('results', []);
    }

    public function movie(int $id): array
    {
        $response = $this->http->get("/movie/{$id}", $this->authenticatedParams([
            'language' => 'es-ES',
            'append_to_response' => 'credits,watch/providers',
        ]));

        $response->throw();

        return $response->json();
    }

    public function series(int $id): array
    {
        $response = $this->http->get("/tv/{$id}", $this->authenticatedParams([
            'language' => 'es-ES',
            'append_to_response' => 'credits,watch/providers',
        ]));

        $response->throw();

        return $response->json();
    }

    public function discover(string $type, array $parameters = []): array
    {
        $endpoint = $type === 'series'
            ? '/discover/tv'
            : '/discover/movie';

        $response = $this->http->get(
            $endpoint,
            $this->authenticatedParams(array_merge([
                'language' => 'es-ES',
                'sort_by' => 'vote_average.desc',
                'vote_count.gte' => 500,
                'include_adult' => false,
            ], $parameters)),
        );

        $response->throw();

        return $response->json('results', []);
    }

    private function authenticatedParams(array $params): array
    {
        if ($this->apiKey !== null) {
            $params['api_key'] = $this->apiKey;
        }

        return $params;
    }

    private function caBundle(): string|bool
    {
        $caBundle = config('tmdb.ca_bundle');

        if (is_string($caBundle) && trim($caBundle) !== '') {
            $configuredPath = $this->isAbsolutePath($caBundle)
                ? $caBundle
                : base_path($caBundle);

            if (is_file($configuredPath) && is_readable($configuredPath)) {
                return realpath($configuredPath) ?: $configuredPath;
            }
        }

        $bundledPath = base_path('storage/certs/cacert.pem');

        if (is_file($bundledPath) && is_readable($bundledPath)) {
            return realpath($bundledPath) ?: $bundledPath;
        }

        throw new RuntimeException(
            'No se encuentra el certificado CA de TMDB. Comprueba storage/certs/cacert.pem o TMDB_CA_BUNDLE en .env.',
        );
    }

    private function isAbsolutePath(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, '\\\\')
            || preg_match('/^[A-Za-z]:[\\\\\/]/', $path) === 1;
    }
}
