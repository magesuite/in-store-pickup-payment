<?php

declare(strict_types=1);

namespace MageSuite\InStorePickupPayment\Model;

class IsPaymentMethodAllowedForShippingMethod
{
    public function execute(\Magento\Quote\Api\Data\CartInterface $quote, string $paymentMethodCode): bool
    {
        return $this->isInStorePickupPayment($paymentMethodCode) === $this->isInStorePickupShipping($quote);
    }

    protected function isInStorePickupPayment(string $paymentMethodCode): bool
    {
        return $paymentMethodCode === \MageSuite\InStorePickupPayment\Model\Payment\InStorePickup::PAYMENT_METHOD_INSTOREPICKUPPAYMENT_CODE;
    }

    protected function isInStorePickupShipping(\Magento\Quote\Api\Data\CartInterface $quote): bool
    {
        return $quote->getShippingAddress()->getShippingMethod() === \Magento\InventoryInStorePickupShippingApi\Model\Carrier\InStorePickup::DELIVERY_METHOD;
    }
}
