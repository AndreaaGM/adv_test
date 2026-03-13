<?php
declare(strict_types=1);
namespace AdvPayment\PaymentRestriction\Setup\Patch\Data;

use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddPaymentRestrictionAttribute implements DataPatchInterface
{
    private EavSetupFactory $eavSetupFactory;

    /**
     * Summary of __construct
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(
        EavSetupFactory $eavSetupFactory
    ) {
        $this->eavSetupFactory = $eavSetupFactory;
    }

    /**
     * Summary of apply
     * @return void
     */
    public function apply()
    {
        $eavSetup = $this->eavSetupFactory->create();

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'payment_restriction',
            [
                'type' => 'varchar',
                'label' => 'Payment Restriction',
                'input' => 'select',
                'required' => false,
                'visible' => true,
                'user_defined' => true,
                'option' => [
                    'values' => [
                        'All Methods',
                        'Cash Only',
                        'No Cash',
                        'Digital Only'
                    ]
                ],
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL
            ]
        );
    }

    /**
     * Summary of getDependencies
     * @return array
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * Summary of getAliases
     * @return array
     */
    public function getAliases()
    {
        return [];
    }
}