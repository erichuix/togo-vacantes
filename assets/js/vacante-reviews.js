(function ($) {
    "use strict";

    $(document).ready(function () {
        
        // Manejo de Estrellas (Click)
        $(".stars-rating .star").on("click", function () {
            var $this = $(this);
            var rating = $this.data("rating");
            var $parent = $this.closest(".stars-rating");
            
            // Actualizar input oculto
            $parent.find("input").val(rating);
            
            // Actualizar visual
            $parent.find(".star").removeClass("active");
            $this.addClass("active");
            $this.prevAll().addClass("active");
        });

        // Envío del Formulario de Reseña
        $("#vacante-review-form").on("submit", function (e) {
            e.preventDefault();

            var $form = $(this);
            var $btn = $form.find(".submit-btn");
            var $msg = $form.find(".review-message");

            $btn.addClass("loading").prop("disabled", true);
            $msg.hide().removeClass("success error");

            var formData = new FormData(this);
            formData.append("action", "togo_submit_review"); // Acción actualizada
            formData.append("nonce", togoVacanteAjax.review_nonce); // Variable localizada

            $.ajax({
                url: togoVacanteAjax.ajax_url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.success) {
                        $msg.addClass("success").text(response.data.message).show();
                        $form[0].reset();
                        $(".stars-rating .star").removeClass("active");
                    } else {
                        $msg.addClass("error").text(response.data.message).show();
                    }
                },
                error: function () {
                    $msg.addClass("error").text("Error de conexión").show();
                },
                complete: function () {
                    $btn.removeClass("loading").prop("disabled", false);
                }
            });
        });
    });

})(jQuery);