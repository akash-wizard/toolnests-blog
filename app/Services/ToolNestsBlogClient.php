<?php

namespace App\Services;

use App\Exceptions\ToolNestsApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ToolNestsBlogClient
{
    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    public function list(array $query = []): array
    {
        return $this->get('/blog', $query, (int) config('toolnests.cache_seconds'));
    }

    /**
     * @return array<string, mixed>
     */
    public function article(string $slug): array
    {
        return $this->get('/blog/'.$slug, [], 0);
    }

    /**
     * @return array<string, mixed>
     */
    public function meta(): array
    {
        return $this->get('/blog/meta', [], max(300, (int) config('toolnests.cache_seconds')));
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function get(string $path, array $query, int $cacheSeconds): array
    {
        $query = array_filter($query, fn ($value) => $value !== null && $value !== '');
        $url = config('toolnests.api_url').$path;
        $cacheKey = 'toolnests.api.'.md5($url.'?'.http_build_query($query));

        if ($cacheSeconds > 0 && Cache::has($cacheKey)) {
            /** @var array<string, mixed> $cached */
            $cached = Cache::get($cacheKey);

            return $cached;
        }

        try {
            $response = Http::acceptJson()
                ->timeout((int) config('toolnests.timeout'))
                ->withHeaders(['User-Agent' => 'ToolNestsBlog/1.0'])
                ->get($url, $query);
        } catch (ConnectionException $exception) {
            throw new ToolNestsApiException('The ToolNests blog API is unreachable.', 0, $exception);
        }

        if ($response->status() === 404) {
            throw new NotFoundHttpException;
        }

        if (! $response->successful()) {
            throw new ToolNestsApiException('The ToolNests blog API returned HTTP '.$response->status().'.');
        }

        $payload = $response->json();

        if (! is_array($payload) || ($payload['ok'] ?? false) !== true) {
            throw new ToolNestsApiException('The ToolNests blog API returned an unexpected payload.');
        }

        if ($cacheSeconds > 0) {
            Cache::put($cacheKey, $payload, $cacheSeconds);
        }

        return $payload;
    }
}
