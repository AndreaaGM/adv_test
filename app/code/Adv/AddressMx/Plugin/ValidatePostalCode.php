<?php
namespace Adv\AddressMx\Plugin;

use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterface;
use Magento\Framework\Exception\InputException;
use Magento\Framework\App\ResourceConnection;

/**
 * Plugin para validar CP contra la base Sepomex.
 * Se ejecuta antes de guardar una dirección en Magento.
 */
class ValidatePostalCode
{
    /**
     * @var ResourceConnection
     */
    private $resource;

    public function __construct(ResourceConnection $resource)
    {
        $this->resource = $resource;
    }

    /**
     * Método plugin: beforeSave
     *
     * @param AddressRepositoryInterface $subject
     * @param AddressInterface $address
     * @throws InputException
     */
    public function beforeSave(AddressRepositoryInterface $subject, AddressInterface $address)
    {
        $cp = $address->getPostcode();
        $connection = $this->resource->getConnection();
        $tableName = $connection->getTableName('adv_sepomex_data');

        $exists = $connection->fetchOne(
            "SELECT COUNT(*) FROM {$tableName} WHERE cp = ?",
            [$cp]
        );

        if ($exists == 0) {
            throw new InputException(
                __("El código postal %1 no existe en la base Sepomex.", $cp)
            );
        }

        // Si existe, se permite continuar con el guardado
        return [$address];
    }
}