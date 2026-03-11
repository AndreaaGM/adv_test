<?php
namespace Adv\AddressMx\Plugin;

use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterface;
use Magento\Framework\App\ResourceConnection;

/**
 * Plugin para persistir campos extra (colonia, municipio, número exterior, número interior)
 * en la tabla customer_address_entity y devolverlos como extension attributes.
 */
class PersistExtraFields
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
     * Antes de guardar la dirección, persiste los campos extra.
     *
     * @param AddressRepositoryInterface $subject
     * @param AddressInterface $address
     */
    public function beforeSave(AddressRepositoryInterface $subject, AddressInterface $address)
    {
        $connection = $this->resource->getConnection();
        $tableName = $connection->getTableName('customer_address_entity');

        $addressId = $address->getId();

        // Si ya existe un ID, actualiza los campos extra
        if ($addressId) {
            $extAttrs = $address->getExtensionAttributes();
            if ($extAttrs) {
                $connection->update(
                    $tableName,
                    [
                        'colonia'         => $extAttrs->getColonia(),
                        'municipio'       => $extAttrs->getMunicipio(),
                        'numero_exterior' => $extAttrs->getNumeroExterior(),
                        'numero_interior' => $extAttrs->getNumeroInterior()
                    ],
                    ['entity_id = ?' => $addressId]
                );
            }
        }

        return [$address];
    }

    /**
     * Después de obtener la dirección, rellena los extension attributes.
     *
     * @param AddressRepositoryInterface $subject
     * @param AddressInterface $result
     * @return AddressInterface
     */
    public function afterGetById(AddressRepositoryInterface $subject, AddressInterface $result)
    {
        $connection = $this->resource->getConnection();
        $tableName = $connection->getTableName('customer_address_entity');

        $addressId = $result->getId();
        if ($addressId) {
            $row = $connection->fetchRow(
                "SELECT colonia, municipio, numero_exterior, numero_interior 
                 FROM {$tableName} WHERE entity_id = ?",
                [$addressId]
            );

            if ($row) {
                $extAttrs = $result->getExtensionAttributes();
                if ($extAttrs) {
                    $extAttrs->setColonia($row['colonia']);
                    $extAttrs->setMunicipio($row['municipio']);
                    $extAttrs->setNumeroExterior($row['numero_exterior']);
                    $extAttrs->setNumeroInterior($row['numero_interior']);
                    $result->setExtensionAttributes($extAttrs);
                }
            }
        }

        return $result;
    }
}