<?php
namespace Adv\AddressMx\Model\Api;

use Adv\AddressMx\Api\SepomexInterface;
use Magento\Framework\App\ResourceConnection;
 
class Sepomex implements SepomexInterface
{
    private $resource;

    public function __construct(ResourceConnection $resource)
    {
        $this->resource = $resource;
    }

    public function getColonias($cp)
    {
        $connection = $this->resource->getConnection();
        $tableName = $connection->getTableName('adv_sepomex_data');

        $rows = $connection->fetchAll(
            "SELECT colonia, municipio, estado FROM {$tableName} WHERE cp = ?",
            [$cp]
        );

        return $rows;
    }
}