document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.delete-link').forEach(function (button) {
    button.addEventListener('click', function (event) {
      const confirmText = button.dataset.confirm || 'Are you sure you want to delete this record?';
      if (!window.confirm(confirmText)) {
        event.preventDefault();
      }
    });
  });
});
