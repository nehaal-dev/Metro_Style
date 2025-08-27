// Bootstrap Validation
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();
  

//Login Ajax part

  $(document).ready(function(){

 //password with eye
    $('#togglePassword').on('click', function () {
      const passwordField = $('#passwordInput');
      const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
      passwordField.attr('type', type);
      $(this).toggleClass('fa-eye fa-eye-slash');
    });
 


    // AJAX  part Login Submit

  $('#loginForm').submit(function (e) {
    e.preventDefault();
    if (!this.checkValidity()) return;
  
    let formData = {
      username: $('input[name="username"]').val(),
      password: $('input[name="password"]').val(),
      remember: $('#rememberMe').is(':checked') ? 1 : 0
    };
  
    $.ajax({
      url: '../api/admin/login.php',  //ham path html file(login.php) ke refrence se lete h .
      method: 'POST',
      data: formData,
      dataType: 'json',
      success: function (res) {
        if (res.success) {
          Swal.fire({
            icon: 'success',
            title: 'Login Success',
            text: res.message,
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            window.location.href = 'index.php';
          });
        } else {
          $('#loginBox').addClass('shake');
          setTimeout(() => $('#loginBox').removeClass('shake'), 500);
  
          Swal.fire({
            icon: 'error',
            title: 'Login Failed',
            text: res.message
          });
        }
      }
    });
  });




  })
   


// $(document).ready(function() {
//     // 🔁 Remember Me Auto-fill
//     if (localStorage.getItem("rememberMe") === "true") {
//       $('input[name="username"]').val(localStorage.getItem("username"));
//       $('input[name="password"]').val(localStorage.getItem("password"));
//       $('#rememberMe').prop("checked", true);
//     }

//     // ✅ Client-side validation + remember me
//     $('#loginForm').on('submit', function(e) {
//       if (!this.checkValidity()) {
//         e.preventDefault();
//         e.stopPropagation();
//         this.classList.add('was-validated');
//         return;
//       }

//       if ($('#rememberMe').is(':checked')) {
//         localStorage.setItem("rememberMe", true);
//         localStorage.setItem("username", $('input[name="username"]').val());
//         localStorage.setItem("password", $('input[name="password"]').val());
//       } else {
//         localStorage.clear();
//       }
//     });

//     // ❌ Error from server (via session)
//     <?php if (isset($_SESSION['error'])): ?>
//       $('#loginBox').addClass('shake');
//       setTimeout(() => $('#loginBox').removeClass('shake'), 500);

//       Swal.fire({
//         icon: 'error',
//         title: 'Login Failed',
//         text: '<?= $_SESSION["error"] ?>',
//         confirmButtonColor: '#007bff'
//       });
//     <?php unset($_SESSION['error']);
//     endif; ?>


//     // ✅ Success SweetAlert
//     <?php if (isset($_SESSION['login_success'])): ?>
//       Swal.fire({
//         icon: 'success',
//         title: 'Login Successful',
//         text: '<?= $_SESSION["login_success"] ?>',
//         showConfirmButton: false,
//         timer: 1500
//       }).then(() => {
//         window.location.href = "index.php";
//       });
//     <?php unset($_SESSION['login_success']);
//     endif; ?>

// $("form").submit(function (e) {
//   e.preventDefault();
//   $.post("api/admin/login.php", $(this).serialize(), function (res) {
//     if (res.success) {
//       Swal.fire({
//         icon: 'success',
//         title: 'Welcome!',
//         text: res.message,
//         showConfirmButton: false,
//         timer: 2000
//       }).then(() => {
//         window.location.href = "index.php";
//       });
//     } else {
//       Swal.fire({
//         icon: 'error',
//         title: 'Oops!',
//         text: res.message
//       });
//     }
//   }, 'json');
// });

//  


//   });