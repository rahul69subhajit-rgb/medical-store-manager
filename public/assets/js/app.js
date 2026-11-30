/* Shared UI behaviour: toasts, confirmations, navigation and form helpers. */
(function () {
    'use strict';

    function toasts() {
        document.querySelectorAll('[data-toast]').forEach(function (toast) {
            if (window.Motion && window.Motion.enabled()) {
                window.Motion.essential({
                    targets: toast,
                    translateX: ['110%', '0%'],
                    opacity: [0, 1],
                    duration: 340,
                    easing: 'easeOutQuad'
                });
            }
            window.setTimeout(function () {
                if (window.Motion && window.Motion.enabled()) {
                    window.Motion.essential({
                        targets: toast,
                        translateX: ['0%', '110%'],
                        opacity: [1, 0],
                        duration: 260,
                        complete: function () { toast.remove(); }
                    });
                } else {
                    toast.remove();
                }
            }, 4200);
        });
    }

    function confirmations() {
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm(form.dataset.confirm || 'Are you sure?')) {
                    event.preventDefault();
                }
            });
        });
    }

    function sidebar() {
        var toggle = document.querySelector('[data-sidebar-toggle]');
        var aside = document.getElementById('sidebar');
        var scrim = document.querySelector('[data-sidebar-scrim]');
        if (!toggle || !aside || !scrim) { return; }
        function close() {
            aside.classList.remove('open');
            scrim.hidden = true;
        }
        toggle.addEventListener('click', function () {
            var open = !aside.classList.contains('open');
            aside.classList.toggle('open', open);
            scrim.hidden = !open;
        });
        scrim.addEventListener('click', close);
        aside.addEventListener('click', function (event) {
            if (event.target.closest('a')) { close(); }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { close(); }
        });
    }

    function passwordForms() {
        document.querySelectorAll('[data-password-form], [data-auth-form]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                var valid = true;
                form.querySelectorAll('input[required]').forEach(function (input) {
                    var field = input.closest('.field');
                    var missing = input.value.trim() === '';
                    if (field) { field.classList.toggle('has-error', missing); }
                    if (missing) { valid = false; }
                });
                var next = form.querySelector('#password');
                var confirm = form.querySelector('#password_confirm');
                if (next && confirm && next.value !== confirm.value) {
                    var field = confirm.closest('.field');
                    if (field) { field.classList.add('has-error'); }
                    valid = false;
                }
                if (!valid) {
                    event.preventDefault();
                    if (window.Motion) {
                        window.Motion.essential({
                            targets: form,
                            translateX: [0, -6, 6, -4, 4, 0],
                            duration: 320,
                            easing: 'easeInOutSine'
                        });
                    }
                    var first = form.querySelector('.has-error input');
                    if (first) { first.focus(); }
                }
            });
            form.querySelectorAll('input').forEach(function (input) {
                input.addEventListener('input', function () {
                    var field = input.closest('.field');
                    if (field) { field.classList.remove('has-error'); }
                });
            });
        });
    }

    function init() {
        toasts();
        confirmations();
        sidebar();
        passwordForms();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
