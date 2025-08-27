

  document.addEventListener('DOMContentLoaded', function () {
    const logoutBtn = document.getElementById('logoutBtn');
  
    if (logoutBtn) {
      logoutBtn.addEventListener('click', function (e) {
        e.preventDefault();
  
        Swal.fire({
          title: 'Are you sure?',
          text: 'You will be logged out!',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes, Logout!'
        }).then((result) => {
          if (result.isConfirmed) {
            // ✅ Call logout API
            fetch('../api/admin/logout.php')
              .then(res => res.json())
              .then(data => {
                if (data.success) {
                  Swal.fire({
                    icon: 'success',
                    title: 'Logged out!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                  });
  
                  setTimeout(() => {
                    window.location.href = 'login.php';
                  }, 1600);
                } else {
                  Swal.fire('Oops!', 'Logout failed!', 'error');
                }
              })
              .catch((err) => {
                console.error('Logout error:', err);
                Swal.fire('Error!', 'Something went wrong.', 'error');
              });
          }
        });
      });
    }
  });