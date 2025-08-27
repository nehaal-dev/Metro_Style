$('#forgotForm').submit(function (e) {
  e.preventDefault();

  let username = $('input[name="username"]');
  let usernameVal = username.val().trim();

  if (usernameVal === '') {
    // Show SweetAlert warning
    Swal.fire({
      icon: 'warning',
      title: 'Field Required',
      text: 'Please enter your username or email',
    });

    // Show Bootstrap invalid feedback
    username.addClass('is-invalid');
    return;
  } else {
    username.removeClass('is-invalid');
  }

  $.ajax({
    url: '../api/admin/forgot_pswd.php',
    method: 'POST',
    data: { username: usernameVal },
    dataType: 'json',
    success: function (res) {
      if (res.success) {
        Swal.fire({
          icon: 'success',
          title: 'Reset Link Sent',
          text: res.message,
        });
        $('#forgotForm')[0].reset(); // Optional: reset form after success
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Failed',
          text: res.message,
        });
      }
    },
    error: function () {
      Swal.fire({
        icon: 'error',
        title: 'Server Error',
        text: 'Please try again later.',
      });
    }
  });
});