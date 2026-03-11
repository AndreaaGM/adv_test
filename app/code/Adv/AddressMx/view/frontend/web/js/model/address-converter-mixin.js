define([], function () {
    'use strict';

    return function (addressConverter) {
        return Object.assign({}, addressConverter, {
            formAddressDataToQuoteAddress: function (formData) {
                let result = addressConverter.formAddressDataToQuoteAddress(formData);
                result.colonia = formData.colonia;
                result.municipio = formData.municipio;
                result.numero_exterior = formData.numero_exterior;
                result.numero_interior = formData.numero_interior;
                return result;
            }
        });
    };
});