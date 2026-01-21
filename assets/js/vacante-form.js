(function ($) {
  "use strict";

  $(document).ready(function () {
    
    // ================================================================
    // 1. Manejo del formulario de POSTULACIÓN (Vacante)
    // ================================================================
    $(".togo-vacante-application-form").on("submit", function (e) {
      e.preventDefault();

      var $form = $(this);
      var $submitBtn = $form.find(".togo-vacante-submit-btn");
      var originalText = $submitBtn.text();

      // Deshabilitar botón
      $submitBtn.prop("disabled", true).text("Enviando...");

      // Eliminar mensajes previos
      $form.find(".form-message").remove();

      // Preparar datos
      var formData = {
        action: "submit_vacante_application", // Acción AJAX refactorizada
        nonce: togoVacanteAppParams.nonce,
        vacante_id: $form.find('input[name="vacante_id"]').val(), // Asegúrate que el HTML tenga name="vacante_id"
        applicant_name: $form.find('input[name="applicant_name"]').val(),
        applicant_email: $form.find('input[name="applicant_email"]').val(),
        applicant_phone: $form.find('input[name="applicant_phone"]').val(),
        nationality: $form.find('select[name="nationality"] option:selected').val(),
        visa_type: $form.find('select[name="visa_type"] option:selected').val(), // Puedes cambiar el name en HTML a vacante_type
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
            // Éxito
            $form
              .find(".form-message-container")
              .html(
                '<div class="form-message success-message" style="padding: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">' +
                  response.data.message +
                  "</div>"
              );

            // Resetear
            $form[0].reset();
            // Resetear precio visual si existe
            if (typeof updatePrice === "function") updatePrice(); 

            // Scroll suave
            $("html, body").animate({ scrollTop: $form.offset().top - 100 }, 500);
          } else {
            // Error lógico (validación)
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
          // Error servidor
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

    // ================================================================
    // 2. Manejo de WISHLIST (Guardar Vacante)
    // ================================================================
    $(document).on(
      "click",
      ".vacante-card-wishlist, .togo-add-vacante-wishlist",
      function (e) {
        e.preventDefault();

        var $this = $(this);
        var vacante_id = $this.data("vacante-id");

        $.ajax({
          url: togoVacanteAppParams.ajax_url,
          type: "POST",
          data: {
            action: "togo_add_vacante_to_wishlist",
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

    // ================================================================
    // 3. Calculadora de Precios Dinámicos (Opcional/Legacy)
    // Nota: Útil si cobras tasas administrativas por postular.
    // ================================================================
    const processingOptions = $('select[name="processing_option"]');
    // He actualizado el ID esperado a #vacante-estimated-fee
    const estimatedFeeElement = $("#vacante-estimated-fee"); 
    const totalPriceElement = $("#total-price");

    // Solo ejecutar si los elementos existen en el DOM
    if (processingOptions.length > 0 && estimatedFeeElement.length > 0) {
      
      const basePrice = parseFloat(estimatedFeeElement.data("base-price")) || 0;

      function updatePrice() {
        const selectedOption = $('select[name="processing_option"] option:selected');

        if (selectedOption.length === 0) {
          return;
        }

        // Obtener precio del servicio (opción de procesamiento)
        const servicePrice = parseFloat(selectedOption.data("price")) || 0;

        // Calcular total
        const totalPrice = basePrice + servicePrice;

        // Actualizar visualización con animación
        totalPriceElement.fadeOut(200, function () {
          // toFixed(0) para enteros, (2) para decimales
          $(this).text(totalPrice.toFixed(0)).fadeIn(200); 
        });
      }

      // Escuchar cambios
      processingOptions.on("change", function () {
        updatePrice();
      });

      // Inicializar
      updatePrice();
    }

  });
})(jQuery);