/**
 * Medical Store Management System - Login Screen Scripts
 */

document.addEventListener('DOMContentLoaded', function () {
  // Toggle Password Visibility
  const toggleBtn = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');

  if (toggleBtn && passwordInput) {
    toggleBtn.addEventListener('click', function () {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);

      const icon = toggleBtn.querySelector('i, svg');
      if (icon) {
        if (type === 'text') {
          toggleBtn.innerHTML = '<i data-lucide="eye-off"></i>';
        } else {
          toggleBtn.innerHTML = '<i data-lucide="eye"></i>';
        }
        if (typeof lucide !== 'undefined') {
          lucide.createIcons();
        }
      }
    });
  }

  // Demo Credentials Auto-filler
  document.querySelectorAll('.demo-item').forEach(function (card) {
    card.addEventListener('click', function () {
      const u = this.getAttribute('data-user');
      const p = this.getAttribute('data-pass');
      const userInput = document.getElementById('username');
      const passInput = document.getElementById('password');

      if (userInput && passInput) {
        userInput.value = u;
        passInput.value = p;
        userInput.focus();
      }
    });
  });
});
