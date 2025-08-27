$('#resetForm').submit(function(e) {
    e.preventDefault();
  
    const password = $('input[name="new_password"]').val().trim();
  
    if (password.length < 6) {
      Swal.fire({
        icon: 'warning',
        title: 'Weak Password',
        text: 'Password must be at least 6 characters long.'
      });
      return;
    }
  
    $.ajax({
      url: '../api/admin/reset_pswd.php',
      method: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        if (res.success) {
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: res.message
          }).then(() => {
            window.location.href = 'login.php';
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Failed',
            text: res.message
          });
        }
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Server Error',
          text: 'Please try again later.'
        });
      }
    });
  });