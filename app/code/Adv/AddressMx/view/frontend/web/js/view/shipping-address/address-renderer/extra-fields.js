define([
    'uiComponent',
    'ko',
    'jquery',
    'uiRegistry'
], function (Component, ko, $, registry) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Adv_AddressMx/shipping/extra-fields'
        },
        colonia: ko.observable(''), // Colonia seleccionada
        municipio: ko.observable(''), // Municipio autocompletado
        numero_exterior: ko.observable(''),
        numero_interior: ko.observable(''),
        coloniaOptions: ko.observableArray([]), // Lista de colonias para el dropdown


        initialize: function () {
            this._super();
            var self = this;
            console.log("Extra Fields JS cargado");
            // Al cambiar CP, consultar endpoint REST
            
            //var checkoutProvider = registry.get('checkoutProvider');
            var checkoutData = registry.get('checkoutProvider');
            var postcodeObservable = checkoutData.get('shippingAddress.postcode');

            
            //checkoutProvider.on( 'shippingAddress.postcode', function (cp) {
            postcodeObservable.subscribe(function (cp) {

                console.log("CP detectado:", cp);
                //Solo consultar cuando el CP tenga 5 dígitos
                if (cp && cp.length === 5) {
                    $.get('/rest/V1/sepomex/colonias/' + cp, function (data) {
                        console.log("Respuesta API:", data);
                        if (data && data.length > 0) {
                            //Autocompletar municipio
                            self.municipio(data[0].municipio);
                            //Llenar dropdown colonias
                            self.coloniaOptions(data.map(function (item) {
                                return item.colonia;
                            }));
                        }

                    });

                }

            });

            return this;
        }
    }); 
});
           