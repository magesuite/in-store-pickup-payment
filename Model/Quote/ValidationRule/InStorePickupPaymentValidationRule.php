<?php

declare(strict_types=1);

namespace MageSuite\InStorePickupPayment\Model\Quote\ValidationRule;

class InStorePickupPaymentValidationRule implements \Magento\Quote\Model\ValidationRules\QuoteValidationRuleInterface
{
    public function __construct(
        protected \Magento\Framework\Validation\ValidationResultFactory $validationResultFactory,
        protected \MageSuite\InStorePickupPayment\Model\IsPaymentMethodAllowedForShippingMethod $isPaymentMethodAllowedForShippingMethod,
        protected string $generalMessage = ''
    ) {
    }

    public function validate(\Magento\Quote\Model\Quote $quote): array
    {
        return [$this->validationResultFactory->create(['errors' => $this->getValidationErrors($quote)])];
    }

    protected function getValidationErrors(\Magento\Quote\Model\Quote $quote): array
    {
        $paymentMethodCode = (string)$quote->getPayment()->getMethod();

        if ($quote->isVirtual() || $paymentMethodCode === '') {
            return [];
        }

        if ($this->isPaymentMethodAllowedForShippingMethod->execute($quote, $paymentMethodCode)) {
            return [];
        }

        return [__($this->generalMessage)];
    }
}
