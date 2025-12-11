<?php

namespace App\Controller;

use App\DTO\CalculatePriceDTO;
use App\DTO\PurchaseDTO;
use App\Service\ProductService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class ProductController
{
    public function __construct(
        private ProductService $productService,
    ) {}

    #[Route('/calculate-price', methods: ['POST'], format: 'json')]
    public function calculatePrice(
        #[MapRequestPayload()] CalculatePriceDTO $requestData
    ): JsonResponse {
        $price = $this->productService->calculatePrice($requestData);
        return new JsonResponse(['status' => 200, 'result' => $price]);
    }

    #[Route('/purchase', methods: ['POST'], format: 'json')]
    public function purchase(
        #[MapRequestPayload()] PurchaseDTO $requestData
    ): JsonResponse {
        $this->productService->purchase($requestData);
        return new JsonResponse(['status' => 200, 'result' => 'success']);
    }
}