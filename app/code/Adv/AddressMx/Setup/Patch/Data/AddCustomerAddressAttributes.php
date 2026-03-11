<?php

namespace Adv\AddressMx\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
//use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;

class AddCustomerAddressAttributes implements DataPatchInterface
{
    private $moduleDataSetup;
    private EavSetupFactory $eavSetupFactory;
    //private $customerSetupFactory;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory
        //CustomerSetupFactory $customerSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        //$this->customerSetupFactory = $customerSetupFactory;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        //$customerSetup = $this->customerSetupFactory->create([
        $eavSetup = $this->eavSetupFactory->create([
            'setup' => $this->moduleDataSetup
        ]);

        $fields = [
            'numero_exterior',
            'numero_interior',
            'colonia',
            'municipio',
            'latitud',
            'longitud'
        ];

        foreach ($fields as $field) {

            $eavSetup->addAttribute(
                'customer_address',
                $field,
                [
                    'type' => 'varchar',
                    'label' => ucfirst(str_replace('_', ' ', $field)),
                    'input' => 'text',
                    'required' => false,
                    'visible' => true,
                    'system' => false,
                    'position' => 200
                ]
            );
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}