<?php
declare(strict_types=1);

namespace AdvPayment\PaymentRestriction\Model;

use Magento\Quote\Model\Quote\Item;
use Magento\Catalog\Api\ProductRepositoryInterface;

/**
 * Servicio responsable de calcular qué métodos de pago
 * son válidos según los productos presentes en el carrito.
 * Intersección -> ∅
 *
 * Si la intersección es vacía, significa que hay conflicto.
 */
class PaymentRestrictionService
{
    /**
     * Summary of productRepository
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;

    /**
     * Summary of __construct
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        ProductRepositoryInterface $productRepository
    ) {
        $this->productRepository = $productRepository;
    }

    /**
     * Calcula la intersección de métodos de pago permitidos
     * para todos los productos del carrito.
     *
     * @param array<Item> $items
     * @return array<mixed> Lista de métodos de pago permitidos
     */
    public function getAllowedMethods(array $items): array
    {
        $allowedMethods = null;

        foreach ($items as $item) {

            $product = $this->productRepository->getById(
                (int)$item->getProductId()
            );

            //Obtiene el valor del atributo custom
            $restrictionValue = $product->getAttributeText('payment_restriction');
            if (is_array($restrictionValue)) {
                $restriction = $restrictionValue[0];
            } else {
                $restriction = (string)$restrictionValue;
            }

            $restriction = trim($restriction);
            file_put_contents(
                BP . '/var/log/payment_restriction.log',
                "Product: ".$product->getSku()." Restriction: ".$restriction."\n",
                FILE_APPEND
            );

            //Convierte la restricción en un conjunto de métodos permitidos
            $methods = $this->mapRestrictionToMethods($restriction);

        
            if ($allowedMethods === null) {
                $allowedMethods = $methods;
                continue;
            }

            //Aplica intersección entre métodos existentes y los métodos permitidos por el producto 
            $allowedMethods = array_intersect($allowedMethods, $methods);
        }

        return $allowedMethods ?? [];
    }

    /**
     * Traduce una restricción de producto a métodos de pago
     * Este método define compatibilidad o incompatibilidad de métodos 
     *
     * @param string $restriction
     * @return array<mixed>
     */
    private function mapRestrictionToMethods(string $restriction): array
    {
        $restriction = trim($restriction);

        return match ($restriction) {

            'Cash Only' => [
                'cashondelivery'
            ],

            'No Cash' => [
                'checkmo',
                'banktransfer'
            ],

            'Digital Only' => [
                'paypal'
            ],
            'All Methods' => [
                'cashondelivery',
                'checkmo',
                'banktransfer'
            ],

            default => [
                'cashondelivery',
                'checkmo',
                'banktransfer'
            ]
        };
    }
}