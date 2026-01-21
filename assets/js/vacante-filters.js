(function ($) {
    "use strict";

    // Objeto principal de filtros
    var TogoVacanteFilter = {
        init: function () {
            this.cacheDOM();
            this.bindEvents();
        },

        cacheDOM: function () {
            this.$body = $("body");
            this.$filters = $(".vacante-filters"); // Clase actualizada
            this.$grid = $(".vacante-grid");       // Clase actualizada
            this.$pagination = $(".navigation.pagination");
            this.$loader = $(".vacante-grid-loader"); // Si tienes un loader
            this.$resultCount = $(".vacante-archive-count");
        },

        bindEvents: function () {
            var self = this;

            // Escuchar cambios en checkboxes y selects
            this.$filters.on("change", "input, select", function (e) {
                e.preventDefault();
                self.runFilter(1); // Reset a página 1 al filtrar
            });

            // Escuchar clic en paginación
            $(document).on("click", ".navigation.pagination a", function (e) {
                e.preventDefault();
                var page = $(this).data("page") || self.getUrlParameter($(this).attr("href"), "paged") || 1;
                self.runFilter(page);
                // Scroll arriba suave
                $("html, body").animate({ scrollTop: self.$grid.offset().top - 150 }, 500);
            });

            // Resetear filtros
            $(document).on("click", ".vacante-clear-filters", function (e) {
                e.preventDefault();
                self.$filters.find("input:checkbox").prop("checked", false);
                self.$filters.find("input[type=range]").val(0).trigger("change");
                self.runFilter(1);
            });
        },

        runFilter: function (page) {
            var self = this;
            var filters = this.getFilterData();
            filters.paged = page;

            // Añadir clase de carga
            this.$grid.addClass("loading").css("opacity", "0.5");

            $.ajax({
                url: togoVacanteFilterParams.ajaxUrl, // Variable localizada en setup.php
                type: "POST",
                data: {
                    action: "filter_vacantes", // Acción actualizada
                    nonce: togoVacanteFilterParams.nonce,
                    filters: filters,
                },
                success: function (response) {
                    if (response.success) {
                        // Reemplazar HTML de la cuadrícula
                        self.$grid.html(response.data.html);
                        
                        // Actualizar paginación si existe
                        if (response.data.pagination) {
                            $(".navigation.pagination").replaceWith(response.data.pagination);
                        } else {
                            $(".navigation.pagination").empty();
                        }

                        // Actualizar contador de resultados
                        if (response.data.total && self.$resultCount.length) {
                            self.$resultCount.html(response.data.count_text);
                        }
                    }
                },
                complete: function () {
                    self.$grid.removeClass("loading").css("opacity", "1");
                },
            });
        },

        getFilterData: function () {
            var data = {
                locations: [],
                categories: [],
                vacante_types: [], // Antes visa_types
                min_salary: 0,
                sort: $(".vacante-archive-sort select").val() || "newest"
            };

            // Recoger Ubicaciones
            $('input[name="filter_location[]"]:checked').each(function () {
                data.locations.push($(this).val());
            });

            // Recoger Categorías
            $('input[name="filter_category[]"]:checked').each(function () {
                data.categories.push($(this).val());
            });

            // Recoger Tipos
            $('input[name="filter_type[]"]:checked').each(function () {
                data.vacante_types.push($(this).val());
            });

            // Recoger Salario (si usas slider)
            var salary = $('input[name="filter_salary"]').val();
            if (salary) {
                data.min_salary = salary;
            }

            return data;
        },

        getUrlParameter: function (url, name) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, "\\$&");
            var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return "";
            return decodeURIComponent(results[2].replace(/\+/g, " "));
        }
    };

    $(document).ready(function () {
        TogoVacanteFilter.init();
    });

})(jQuery);