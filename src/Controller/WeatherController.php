<?php

namespace App\Controller;

use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Routing\Attribute\Route;

class WeatherController extends AbstractController
{
    #[Route('/api/weather', name: 'app_weather', methods: ['GET'])]
    public function show(Request $request, WeatherService $weatherService): JsonResponse
    {
        $city = trim((string) $request->query->get('city', ''));

        if ($city === '') {
            return $this->json(['message' => 'City not found'], 400);
        }

        try {
            return $this->json($weatherService->getWeatherByCity($city));
        } catch (BadRequestHttpException) {
            return $this->json(['message' => 'City not found'], 400);
        } catch (HttpExceptionInterface $exception) {
            return $this->json(['message' => $exception->getMessage()], $exception->getStatusCode());
        }
    }
}
