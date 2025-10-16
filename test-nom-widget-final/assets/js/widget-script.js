(function () {
    'use strict';

    // Self-contained module to avoid global pollution
    function initWidgets() {
        var widgets = document.querySelectorAll('.tnwf-widget');
        widgets.forEach(function (widget) {
            // Avoid re-attaching handlers
            if (widget.getAttribute('data-tnwf-initialized') === '1') {
                return;
            }
            widget.setAttribute('data-tnwf-initialized', '1');

            var input = widget.querySelector('.tnwf-input');
            var button = widget.querySelector('.tnwf-button');
            var result = widget.querySelector('.tnwf-result');

            if (!input || !button || !result) {
                return;
            }

            button.addEventListener('click', function () {
                var name = input.value || '';
                // simple sanitization for display: escape HTML characters
                name = String(name).replace(/[&<>"]/g, function (c) {
                    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];
                });
                if (name.trim() === '') {
                    result.textContent = '';
                    return;
                }
                result.textContent = 'Bonjour ' + name + ' !';
            });
        });
    }

    // Initialize on DOMContentLoaded and on AJAX/content change events (Elementor preview)
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWidgets);
    } else {
        initWidgets();
    }

    // For dynamic page builders or AJAX loads, observe DOM changes
    var observer = new MutationObserver(function () {
        initWidgets();
    });
    observer.observe(document.body, { childList: true, subtree: true });

})();