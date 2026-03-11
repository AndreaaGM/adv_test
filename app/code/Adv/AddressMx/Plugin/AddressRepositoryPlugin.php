<?php

namespace Adv\AddressMx\Plugin;

use Magento\Customer\Api\Data\AddressInterface;

/**
 * Plugin para interceptar el guardado de direcciones.
 *
 */
class AddressRepositoryPlugin
{

    /**
     * Intercepta el guardado de la dirección.
     *
     * @param \Magento\Customer\Api\AddressRepositoryInterface $subject
     * @param AddressInterface $address
     *
     * @return array
     */
    public function beforeSave(
        \Magento\Customer\Api\AddressRepositoryInterface $subject,
        AddressInterface $address
    ) {

        $extension = $address->getExtensionAttributes();

        if (!$extension) {
            return [$address];
        }

       
        //Obtener valores del formulario
        /* $numeroExterior = $extensionAttributes->getNumeroExterior();
        $numeroInterior = $extensionAttributes->getNumeroInterior();
        $colonia = $extensionAttributes->getColonia();
        $municipio = $extensionAttributes->getMunicipio();
 */
        
        //Asignar valores al modelo de dirección
        $address->setCustomAttribute('numero_exterior', $extension->getNumeroExterior());
        $address->setCustomAttribute('numero_interior', $extension->getNumeroInterior());
        $address->setCustomAttribute('colonia', $extension->getColonia());
        $address->setCustomAttribute('municipio', $extension->getMunicipio());
        $address->setCustomAttribute('latitud', $extension->getLatitud());
        $address->setCustomAttribute('longitud', $extension->getLongitud());

        return [$address];
    }
}