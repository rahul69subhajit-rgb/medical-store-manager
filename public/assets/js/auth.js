/* Sign in interactions: reveal password and gentle validation feedback. */
(function () {
    'use strict';

    function init() {
        var toggle = document.querySelector('[data-password-toggle]');
        var password = document.getElementById('password');
        if (toggle && password) {
            toggle.addEventListener('click', function () {
                var show = password.type === 'password';
                password.type = show ? 'text' : 'password';
                var icon = toggle.querySelector('svg');
                if (icon) {
                    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    var placeholder = document.createElement('i');
                    placeholder.setAttribute('data-lucide', show ? 'eye-off' : 'eye');
                    icon.replaceWith(placeholder);
                    document.dispatchEvent(new CustomEvent('lucide:refresh'));
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
