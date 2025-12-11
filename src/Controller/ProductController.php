<?php

namespace App\Controller;

use App\DTO\CalculatePriceDTO;
use App\DTO\PurchaseDTO;
use App\Exception\AbstractException;
use App\Service\ProductService;
use Exception;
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
        try {
            $price = $this->productService->calculatePrice($requestData);
            return new JsonResponse(['result' => $price]);
        } catch (AbstractException $e) {
            return new JsonResponse(
                ['error' => $e->getMessage(), 'status' => $e->getStatus()],
                $e->getStatus()
            );
        }
    }

    #[Route('/purchase', methods: ['POST'])]
    public function purchase(
        #[MapRequestPayload()] PurchaseDTO $requestData
    ): JsonResponse {
        //ToDo
        return new JsonResponse($requestData);
    }
}