<?php

namespace App\Controller;

use App\DTO\CalculatePriceDTO;
use App\DTO\PurchaseDTO;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class ProductController
{
    #[Route('/calculate-price', methods: ['POST'], format: 'json')]
    public function calculatePrice(
        #[MapRequestPayload()] CalculatePriceDTO $requestData
    ): JsonResponse {
        //ToDo
        return new JsonResponse($requestData);
    }

    #[Route('/purchase', methods: ['POST'])]
    public function purchase(
        #[MapRequestPayload()] PurchaseDTO $requestData
    ): JsonResponse {
        //ToDo
        return new JsonResponse($requestData);
    }
}