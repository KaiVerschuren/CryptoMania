$(document).ready(function() {
  // Load saved state
  const isDark = JSON.parse(localStorage.getItem('isdark'));
  if (isDark) {
    $('.theme-controller').prop('checked', true);
  }

  // Save state on change
  $('.theme-controller').on('change', function() {
    localStorage.setItem('isdark', $(this).is(':checked'));
  });
});