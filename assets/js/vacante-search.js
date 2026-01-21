(function ($) {
    "use strict";

    $(document).ready(function () {
        
        // 1. Manejo de Dropdowns Personalizados (Custom Selects)
        // ----------------------------------------------------
        $(".custom-select-trigger").on("click", function (e) {
            e.stopPropagation();
            var $wrapper = $(this).closest(".custom-select-wrapper");
            
            // Cerrar otros
            $(".custom-select-wrapper").not($wrapper).removeClass("open");
            // Alternar actual
            $wrapper.toggleClass("open");
        });

        // Selección de opción
        $(".custom-option").on("click", function () {
            var $this = $(this);
            var $wrapper = $this.closest(".custom-select-wrapper");
            var value = $this.data("value");
            var text = $this.text();

            // Actualizar UI
            $wrapper.find(".custom-select-trigger span").text(text);
            $wrapper.find("select").val(value).trigger("change");
            
            // Clases visuales
            $wrapper.find(".custom-option").removeClass("selected");
            $this.addClass("selected");
            
            $wrapper.removeClass("open");
        });

        // Cerrar al hacer clic fuera
        $(document).on("click", function (e) {
            if (!$(e.target).closest(".custom-select-wrapper").length) {
                $(".custom-select-wrapper").removeClass("open");
            }
        });

        // 2. Manejo del Submit del Buscador
        // ----------------------------------------------------
        $(".togo-vacante-search-form").on("submit", function (e) {
            e.preventDefault(); // Evitar envío tradicional para construir URL limpia

            var $form = $(this);
            // IMPORTANTE: Asegúrate de que el archivo archive-togo_vacante.php tenga la URL base correcta
            // Generalmente es midominio.com/vacantes/ o la página donde pusiste el shortcode
            var baseUrl = $form.attr("action"); 
            var params = [];

            // Obtener valores
            var location = $form.find('select[name="location"]').val();
            var category = $form.find('select[name="category"]').val();
            var type = $form.find('select[name="vacante_type"]').val();
            var keyword = $form.find('input[name="keyword"]').val();

            // Construir Query String
            if (location && location !== "") params.push("location=" + encodeURIComponent(location));
            if (category && category !== "") params.push("category=" + encodeURIComponent(category));
            if (type && type !== "") params.push("job_type=" + encodeURIComponent(type)); // Ojo: coincidir con PHP setup
            if (keyword && keyword !== "") params.push("s=" + encodeURIComponent(keyword));

            // Redireccionar
            var redirectUrl = baseUrl;
            if (params.length > 0) {
                redirectUrl += (baseUrl.indexOf("?") === -1 ? "?" : "&") + params.join("&");
            }

            window.location.href = redirectUrl;
        });
    });

})(jQuery);