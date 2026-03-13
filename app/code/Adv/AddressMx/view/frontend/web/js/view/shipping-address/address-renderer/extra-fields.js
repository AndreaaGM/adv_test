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
            var lastCP = '';
            console.log("Extra Fields JS cargado");
            // Al cambiar CP, consultar endpoint REST
            //Jquery
            $(document).on('keyup change', "input[name='postcode']", function () {

            var cp = $(this).val();
            console.log("CP detectado:", cp);

            if (cp && cp.length === 5 && cp !== lastCP) {

                    lastCP = cp;

                    console.log("Llamar API SEPOMEX");

                    $.get('/rest/V1/sepomex/colonias/' + cp, function (data) {

                        console.log("Respuesta API:", data);

                        if (data && data.length > 0) {

                            // Autocompletar municipio
                            self.municipio(data[0].municipio);

                            // Llenar dropdown colonias
                            var colonias = data.map(function (item) {
                                return item.colonia;
                            });

                            self.coloniaOptions.removeAll();
                            self.coloniaOptions(colonias);

                            console.log("Municipio:", data[0].municipio);
                            console.log("Colonias:", colonias);
                        }
                    })
                    .fail(function () {
                        console.error("Error llamando API SEPOMEX");
                    });
                }

            });

            return this;
        }
    });
});