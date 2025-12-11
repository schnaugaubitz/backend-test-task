<?php

namespace App\Service;

use App\DTO\CalculatePriceDTO;
use App\DTO\PurchaseDTO;
use App\Entity\Country;
use App\Entity\Coupon;
use App\Entity\Product;
use App\Exception\IncorrectCouponCodeException;
use App\Exception\IncorrectPaymentProcessorException;
use App\Exception\PaymentErrorException;
use App\Exception\ProductNotFoundException;
use App\Repository\CountryRepository;
use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Service\Payment\IPaymentService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ProductService
{
    public function __construct(
        private ProductRepository $productRepository,
        private CouponRepository $couponRepository,
        private CountryRepository $countryRepository,
        private ParameterBagInterface $parameterBag,
    ) {}

    /**
     * Summary of calculatePrice
     * @param CalculatePriceDTO $data
     * @throws ProductNotFoundException
     * @throws IncorrectCouponCodeException
     * @return float|int
     */
    public function calculatePrice(CalculatePriceDTO $data): float
    {
        /** @var Product | null */
        $product = $this->productRepository->findOneBy(['id' => $data->product]);
        if (!$product) {
            throw new ProductNotFoundException();
        }
        /** @var string */
        $price = $product->getPrice();
        if ($data->couponCode) {
            /** @var Coupon | null */
            $coupon = $this->couponRepository->findOneBy(['id' => $data->couponCode]);
            if (!$coupon) {
                throw new IncorrectCouponCodeException();
            }
            switch ($coupon->getType()) {
                case Coupon::TYPE_FIXED:
                    $price = bcsub($price, $coupon->getValue());
                    break;
                case Coupon::TYPE_PERCENT:
                    $price = bcdiv(bcmul($price, bcsub('100', $coupon->getValue())), '100');
                    break;
            }
        }
        if (bccomp($price, '0') <= 0) {
            return 0;
        }
        $countryCode = substr($data->taxNumber, 0, 2);
        /** @var Country | null */
        $country = $this->countryRepository->findOneBy(['code' => $countryCode]);
        $tax = !$country ? '0' : $country->getTax();
        return (float)bcdiv(bcmul($price, bcadd('100', $tax)), '100', 2);
    }

    /**
     * Summary of purchase
     * @param PurchaseDTO $data
     * @throws IncorrectPaymentProcessorException
     * @throws PaymentErrorException
     * @return void
     */
    public function purchase(PurchaseDTO $data)
    {
        // Проверка, доступен ли указанный платёжный сервис для использования
        $paymentProcessorAvailable = false;
        $paymentProcessors = $this->parameterBag->get('app.payment_processors');
        foreach (explode(',', $paymentProcessors) as $paymentProcessor) {
            $paymentProcessor = trim($paymentProcessor);
            if ($paymentProcessor === $data->paymentProcessor) {
                $paymentProcessorAvailable = true;
                break;
            }
        }
        if (!$paymentProcessorAvailable) {
            throw new IncorrectPaymentProcessorException();
        }
        // Получаем имя класса для платёжного сервиса и проверяем его наличие в системе
        $className = 'App\Service\Payment\\' . ucfirst($data->paymentProcessor) . 'PaymentService';
        if (!class_exists($className)) {
            throw new IncorrectPaymentProcessorException();
        }
        /** @var IPaymentService */
        $paymentService = new $className();
        // Расчёт цены
        $price = $this->calculatePrice($data);
        // Проведение платежа
        $paymentService->processPayment($price);
    }
}