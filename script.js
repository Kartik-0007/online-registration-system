$(function () {
  const $form = $('#applicationForm');
  if (!$form.length) return;

  function showMessage(message, type) {
    $('#formMessage').removeClass('error success').addClass(type).text(message).prop('hidden', false);
    $('html, body').animate({ scrollTop: $('#formMessage').offset().top - 25 }, 180);
  }

  $form.on('submit', function (event) {
    event.preventDefault();
    const form = this;
    const $button = $('#submitButton');
    $('#formMessage').prop('hidden', true);

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const phone = $('[name="phone"]').val().trim();
    const alternate = $('[name="alternate_phone"]').val().trim();
    if (!/^[6-9]\d{9}$/.test(phone)) return showMessage('Enter a valid 10-digit Indian mobile number.', 'error');
    if (alternate && !/^[6-9]\d{9}$/.test(alternate)) return showMessage('Enter a valid alternate mobile number.', 'error');
    if (!/^\d{6}$/.test($('[name="pin_code"]').val().trim())) return showMessage('Enter a valid 6-digit PIN code.', 'error');

    const originalText = $button.text();
    $button.prop('disabled', true).text('Submitting…');
    $.ajax({
      url: $form.attr('action'),
      method: 'POST',
      data: new FormData(form),
      processData: false,
      contentType: false,
      dataType: 'json'
    }).done(function (response) {
      if (response.success && response.redirect) {
        showMessage('Application submitted. Opening your application…', 'success');
        window.location.href = response.redirect;
      } else {
        showMessage(response.message || 'Submission failed. Please try again.', 'error');
      }
    }).fail(function (xhr) {
      const response = xhr.responseJSON;
      showMessage(response && response.message ? response.message : 'Unable to submit. Check your connection and server configuration.', 'error');
    }).always(function () {
      $button.prop('disabled', false).text(originalText);
    });
  });
});
