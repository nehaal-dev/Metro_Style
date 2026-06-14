document.addEventListener('DOMContentLoaded', function () {
  // Click disable so hover model chale
  // document.querySelectorAll('.nav-item.dropdown > .nav-link').forEach(a => {
  //   a.addEventListener('click', e => e.preventDefault());
  // });

  // Hover open/close with a tiny delay (flicker reduce)
  const items = document.querySelectorAll('.nav-item.dropdown');
  items.forEach(item => {
    let hideTimer;

    item.addEventListener('mouseenter', () => {
      clearTimeout(hideTimer);
      item.classList.add('show');
    });

    item.addEventListener('mouseleave', () => {
      hideTimer = setTimeout(() => {
        item.classList.remove('show');
      }, 120); // thoda grace time
    });
  });
});