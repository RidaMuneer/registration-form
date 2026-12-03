$(function () {
  $('#regForm').on('submit', function (e) {
    var message = '';
    $('.invalid').removeClass('invalid');

    $(this).find('[required]').each(function () {
      if ($.trim($(this).val()) === '') {
        $(this).addClass('invalid');
        message = 'Please fill in all fields.';
      }
    });

    if (!message && !/^\S+@\S+\.\S+$/.test($('#email').val())) {
      message = 'Enter a valid email address.';
      $('#email').addClass('invalid');
    }
    if (!message && !/^\d{10}$/.test($('#phone').val())) {
      message = 'Mobile number must be 10 digits.';
      $('#phone').addClass('invalid');
    }
    if (!message && !$('input[name=gender]:checked').length) {
      message = 'Please select a gender.';
    }

    $('#error').text(message);
    if (message) e.preventDefault();
  });
});