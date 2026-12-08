<?php

declare(strict_types=1);

namespace MageSuite\InStorePickupPayment\Test\Integration\Observer;

class DisableAllPaymentMethodsForInStorePickupTest extends \PHPUnit\Framework\TestCase
{
    protected const RESERVED_ORDER_ID = 'test_order_1';
    protected const REGULAR_SHIPPING_METHOD = 'flatrate_flatrate';

    protected ?\Magento\TestFramework\ObjectManager $objectManager = null;
    protected ?\Magento\Payment\Model\MethodList $methodList = null;

    public function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->methodList = $this->objectManager->get(\Magento\Payment\Model\MethodList::class);
    }

    #[\Magento\TestFramework\Fixture\DbIsolation(true)]
    #[\Magento\TestFramework\Fixture\AppIsolation(true)]
    #[\Magento\TestFramework\Fixture\Config('payment/instorepickuppayment/active', '1', 'store', 'default')]
    #[\Magento\TestFramework\Fixture\Config('payment/checkmo/active', '1', 'store', 'default')]
    #[\Magento\TestFramework\Fixture\DataFixture('Magento/Checkout/_files/quote_with_address_saved.php')]
    public function testItOffersOnlyInStorePaymentForInStorePickupQuote(): void
    {
        $quote = $this->getQuoteWithShippingMethod(\Magento\InventoryInStorePickupShippingApi\Model\Carrier\InStorePickup::DELIVERY_METHOD);

        $availablePaymentMethodCodes = $this->getAvailablePaymentMethodCodes($quote);

        $this->assertContains(\MageSuite\InStorePickupPayment\Model\Payment\InStorePickup::PAYMENT_METHOD_INSTOREPICKUPPAYMENT_CODE, $availablePaymentMethodCodes);
        $this->assertNotContains(\Magento\OfflinePayments\Model\Checkmo::PAYMENT_METHOD_CHECKMO_CODE, $availablePaymentMethodCodes);
    }

    #[\Magento\TestFramework\Fixture\DbIsolation(true)]
    #[\Magento\TestFramework\Fixture\AppIsolation(true)]
    #[\Magento\TestFramework\Fixture\Config('payment/instorepickuppayment/active', '1', 'store', 'default')]
    #[\Magento\TestFramework\Fixture\Config('payment/checkmo/active', '1', 'store', 'default')]
    #[\Magento\TestFramework\Fixture\DataFixture('Magento/Checkout/_files/quote_with_address_saved.php')]
    public function testItHidesInStorePaymentForRegularShippingQuote(): void
    {
        $quote = $this->getQuoteWithShippingMethod(self::REGULAR_SHIPPING_METHOD);

        $availablePaymentMethodCodes = $this->getAvailablePaymentMethodCodes($quote);

        $this->assertContains(\Magento\OfflinePayments\Model\Checkmo::PAYMENT_METHOD_CHECKMO_CODE, $availablePaymentMethodCodes);
        $this->assertNotContains(\MageSuite\InStorePickupPayment\Model\Payment\InStorePickup::PAYMENT_METHOD_INSTOREPICKUPPAYMENT_CODE, $availablePaymentMethodCodes);
    }

    protected function getQuoteWithShippingMethod(string $shippingMethod): \Magento\Quote\Model\Quote
    {
        $quote = $this->objectManager->create(\Magento\Quote\Model\Quote::class);
        $this->objectManager->get(\Magento\Quote\Model\ResourceModel\Quote::class)->load($quote, self::RESERVED_ORDER_ID, 'reserved_order_id');
        $quote->getShippingAddress()->setShippingMethod($shippingMethod);

        return $quote;
    }

    protected function getAvailablePaymentMethodCodes(\Magento\Quote\Model\Quote $quote): array
    {
        $availablePaymentMethods = $this->methodList->getAvailableMethods($quote);

        return array_map(fn(\Magento\Payment\Model\MethodInterface $paymentMethod): string => $paymentMethod->getCode(), $availablePaymentMethods);
    }
}
