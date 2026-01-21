(function ($) {
  "use strict";

  $(document).ready(function () {
    
    // 1. Manejo del formulario de POSTULACIÓN (Vacante)
    // ----------------------------------------------------------------
    $(".togo-vacante-application-form").on("submit", function (e) {
      e.preventDefault();

      var $form = $(this);
      var $submitBtn = $form.find(".togo-vacante-submit-btn");
      var originalText = $submitBtn.text();

      // Deshabilitar botón
      $submitBtn.prop("disabled", true).text("Enviando...");

      // Eliminar mensajes previos
      $form.find(".form-message").remove();

      // Preparar datos (IDs de campos actualizados si es necesario)
      // Nota: Asegúrate de que los 'name' en el HTML coincidan (vacante_id, applicant_name, etc.)
      var formData = {
        action: "submit_vacante_application", // Acción AJAX actualizada
        nonce: togoVacanteAppParams.nonce,    // Variable localizada actualizada
        vacante_id: $form.find('input[name="vacante_id"]').val(),
        applicant_name: $form.find('input[name="applicant_name"]').val(),
        applicant_email: $form.find('input[name="applicant_email"]').val(),
        applicant_phone: $form.find('input[name="applicant_phone"]').val(),
        // Ajustamos los selectores si cambiaste los nombres de los campos en el HTML
        // Si no los cambiaste en el widget form, déjalos como están.
        nationality: $form.find('select[name="nationality"] option:selected').val(),
        visa_type: $form.find('select[name="visa_type"] option:selected').val(), 
        processing_option: $form.find('select[name="processing_option"]').val(),
        additional_info: $form.find('textarea[name="additional_info"]').val(),
      };

      // Enviar solicitud AJAX
      $.ajax({
        url: togoVacanteAppParams.ajax_url,
        type: "POST",
        data: formData,
        success: function (response) {
          if (response.success) {
            // Mostrar mensaje de éxito
            $form
              .find(".form-message-container")
              .html(
                '<div class="form-message success-message" style="padding: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">' +
                  response.data.message +
                  "</div>"
              );

            // Resetear formulario
            $form[0].reset();

            // Scroll al mensaje
            $("html, body").animate(
              {
                scrollTop: $form.offset().top - 100,
              },
              500
            );
          } else {
            // Mostrar error
            $form
              .find(".form-message-container")
              .html(
                '<div class="form-message error-message" style="padding: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 20px;">' +
                  response.data.message +
                  "</div>"
              );
          }
        },
        error: function () {
          $form
            .find(".form-message-container")
            .html(
              '<div class="form-message error-message" style="padding: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 20px;">' +
                togoVacanteAppParams.messages.error +
                "</div>"
            );
        },
        complete: function () {
          // Reactivar botón
          $submitBtn.prop("disabled", false).text(originalText);
        },
      });
    });

    // 2. Manejo de WISHLIST (Guardar Vacante)
    // ----------------------------------------------------------------
    $(document).on(
      "click",
      ".vacante-card-wishlist, .togo-add-vacante-wishlist", // Clases actualizadas
      function (e) {
        e.preventDefault();

        var $this = $(this);
        var vacante_id = $this.data("vacante-id"); // Data attribute actualizado

        $.ajax({
          url: togoVacanteAppParams.ajax_url,
          type: "POST",
          data: {
            action: "togo_add_vacante_to_wishlist", // Acción AJAX actualizada
            vacante_id: vacante_id,
            nonce: togoVacanteAppParams.wishlist_nonce,
          },
          beforeSend: function () {
            $this.addClass("loading");
            $this.removeClass("added");
          },
          success: function (response) {
            $this.removeClass("loading");
            if (response.success && response.data.add === true) {
              $this.addClass("added");
            }
          },
          error: function () {
            $this.removeClass("loading");
            console.error("Failed to update wishlist");
          },
        });
      }
    );
  });
})(jQuery);