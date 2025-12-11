<?php

namespace App\Tests;

use App\DTO\PurchaseDTO;
use App\Exception\IncorrectCouponCodeException;
use App\Exception\IncorrectPaymentProcessorException;
use App\Exception\PaymentErrorException;
use App\Exception\ProductNotFoundException;
use App\Service\ProductService;
use Exception;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProductServiceTest extends KernelTestCase
{
    public function testProductService(): void
    {
        $container = static::getContainer();
        /** @var ProductService */
        $productService = $container->get(ProductService::class);
        $data = new PurchaseDTO();
        $data->product = 0;
        $exception = null;
        try {
            $productService->calculatePrice($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $this->assertTrue($exception instanceof ProductNotFoundException);
        $data->product = 1;
        $data->couponCode = 'INCORRECTCOUPON';
        try {
            $productService->calculatePrice($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $this->assertTrue($exception instanceof IncorrectCouponCodeException);
        $exception = null;
        $data->product = 1;
        $data->couponCode = 'P10';
        $data->taxNumber = 'DE123456789';
        $price = null;
        try {
            $price = $productService->calculatePrice($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $priceExpected = (100 * 0.9) * 1.19;
        $this->assertTrue($exception === null);
        $this->assertTrue($price === $priceExpected);
        $data->couponCode = 'P100';
        $price = $productService->calculatePrice($data);
        $this->assertTrue($price === 0.0);
        $data->paymentProcessor = 'incorrect';
        try {
            $productService->purchase($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $this->assertTrue($exception instanceof IncorrectPaymentProcessorException);
        $data->paymentProcessor = 'stripe';
        try {
            $productService->purchase($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $this->assertTrue($exception instanceof PaymentErrorException);
        $exception = null;
        $data->paymentProcessor = 'paypal';
        try {
            $productService->purchase($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $this->assertTrue($exception === null);
        $data->paymentProcessor = 'stripe';
        $data->couponCode = 'P10';
        try {
            $productService->purchase($data);
        } catch (Exception $e) {
            $exception = $e;
        }
        $this->assertTrue($exception === null);
        $data->product = 2;
        $data->couponCode = 'F10';
        $price = $productService->calculatePrice($data);
        $priceExpected = round((20 - 10) * 1.19, 2);
        $this->assertTrue($price === $priceExpected, "Incorrect price=$price, expected=$priceExpected");
    }
}
