<?php

declare(strict_types=1);

namespace MageSuite\InStorePickupPayment\Test\Integration\Model\Quote\ValidationRule;

class InStorePickupPaymentValidationRuleTest extends \PHPUnit\Framework\TestCase
{
    protected const RESERVED_ORDER_ID = 'test_order_1';

    protected ?\Magento\TestFramework\ObjectManager $objectManager = null;
    protected ?\MageSuite\InStorePickupPayment\Model\Quote\ValidationRule\InStorePickupPaymentValidationRule $validationRule = null;

    public function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->validationRule = $this->objectManager->get(\MageSuite\InStorePickupPayment\Model\Quote\ValidationRule\InStorePickupPaymentValidationRule::class);
    }

    #[\Magento\TestFramework\Fixture\DbIsolation(true)]
    #[\Magento\TestFramework\Fixture\DataFixture('Magento/Checkout/_files/quote_with_address_saved.php')]
    public function testItRejectsInStorePickupQuoteWithRegularPaymentMethod(): void
    {
        $quote = $this->getInStorePickupQuoteWithPaymentMethod(\Magento\OfflinePayments\Model\Checkmo::PAYMENT_METHOD_CHECKMO_CODE);

        $validationResult = $this->getValidationResult($quote);

        $this->assertFalse($validationResult->isValid());
        $this->assertSame('The selected payment method cannot be used with the selected delivery method. Please choose a different payment method.', (string)$validationResult->getErrors()[0]);
    }

    #[\Magento\TestFramework\Fixture\DbIsolation(true)]
    #[\Magento\TestFramework\Fixture\DataFixture('Magento/Checkout/_files/quote_with_address_saved.php')]
    public function testItAcceptsInStorePickupQuoteWithInStorePayment(): void
    {
        $quote = $this->getInStorePickupQuoteWithPaymentMethod(\MageSuite\InStorePickupPayment\Model\Payment\InStorePickup::PAYMENT_METHOD_INSTOREPICKUPPAYMENT_CODE);

        $this->assertTrue($this->getValidationResult($quote)->isValid());
    }

    protected function getInStorePickupQuoteWithPaymentMethod(string $paymentMethodCode): \Magento\Quote\Model\Quote
    {
        $quote = $this->objectManager->create(\Magento\Quote\Model\Quote::class);
        $this->objectManager->get(\Magento\Quote\Model\ResourceModel\Quote::class)->load($quote, self::RESERVED_ORDER_ID, 'reserved_order_id');
        $quote->getShippingAddress()->setShippingMethod(\Magento\InventoryInStorePickupShippingApi\Model\Carrier\InStorePickup::DELIVERY_METHOD);
        $quote->getPayment()->setMethod($paymentMethodCode);

        return $quote;
    }

    protected function getValidationResult(\Magento\Quote\Model\Quote $quote): \Magento\Framework\Validation\ValidationResult
    {
        $validationResults = $this->validationRule->validate($quote);

        return reset($validationResults);
    }
}
