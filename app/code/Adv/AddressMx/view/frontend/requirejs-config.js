var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/model/address-converter': {
                'Adv_AddressMx/js/model/address-converter-mixin': true
            },
            'Magento_Checkout/js/view/shipping-address/address-renderer/default': {
                'Adv_AddressMx/js/view/shipping-address/address-renderer/extra-fields': true
            }

        }

    }
};