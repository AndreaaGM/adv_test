<?php
namespace Adv\AddressMx\Api;

// API para consultar colonias por CP desde Sepomex.

interface SepomexInterface
{
    /**
     * Devuelve colonias, municipio y estado para un CP.
     * @param string $cp
     * @return \Adv\AddressMx\Api\Data\SepomexResponseInterface[]
     */
    public function getColonias($cp);
}