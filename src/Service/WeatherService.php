<?php

namespace App\Service;

use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherService
{
    private const OPEN_WEATHER_URL = 'https://api.openweathermap.org/data/2.5/weather';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $openWeatherMapApiKey,
    ) {
    }

    public function getWeatherByCity(string $city): array
    {
        if ($this->openWeatherMapApiKey === '') {
            throw new HttpException(500, 'OpenWeatherMap API key is not configured');
        }

        try {
            $response = $this->httpClient->request('GET', self::OPEN_WEATHER_URL, [
                'query' => [
                    'q' => $city,
                    'appid' => $this->openWeatherMapApiKey,
                    'units' => 'metric',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $data = $response->toArray(false);
        } catch (ExceptionInterface) {
            throw new HttpException(502, 'Unable to fetch weather data');
        }

        if ($statusCode === 404 || (($data['cod'] ?? null) === '404')) {
            throw new BadRequestHttpException('City not found');
        }

        if ($statusCode >= 400) {
            throw new HttpException(502, 'Weather service is unavailable');
        }

        return [
            'city' => $data['name'] ?? $city,
            'temperature' => (int) round($data['main']['temp'] ?? 0),
            'feels_like' => (int) round($data['main']['feels_like'] ?? 0),
            'humidity' => (int) ($data['main']['humidity'] ?? 0),
            'description' => $data['weather'][0]['description'] ?? '',
        ];
    }
}
