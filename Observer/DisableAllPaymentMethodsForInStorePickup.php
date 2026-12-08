<?php

declare(strict_types=1);

namespace MageSuite\InStorePickupPayment\Observer;

class DisableAllPaymentMethodsForInStorePickup implements \Magento\Framework\Event\ObserverInterface
{
    public function __construct(
        protected \MageSuite\InStorePickupPayment\Model\IsPaymentMethodAllowedForShippingMethod $isPaymentMethodAllowedForShippingMethod
    ) {
    }

    public function execute(\Magento\Framework\Event\Observer $observer): void
    {
        $quote = $observer->getEvent()->getQuote();

        if ($quote === null) {
            return;
        }

        if ($this->isPaymentMethodAllowedForShippingMethod->execute($quote, $observer->getEvent()->getMethodInstance()->getCode())) {
            return;
        }

        $observer->getEvent()->getResult()->setData('is_available', false);
    }
}
