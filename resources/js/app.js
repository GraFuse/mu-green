import './bootstrap';

import Alpine from 'alpinejs';
import Choices from 'choices.js';

window.Alpine = Alpine;

Alpine.start();

function initChoices(root = document) {
    root.querySelectorAll('select:not([data-choices-init])').forEach(el => {
        el.dataset.choicesInit = '1';

        new Choices(el, {
            searchEnabled: el.options.length > 8,
            searchPlaceholderValue: 'ค้นหา…',
            itemSelectText: '',
            shouldSort: false,
            removeItemButton: el.multiple,
            allowHTML: false,
            classNames: { containerOuter: ['choices', 'mu-choices'] },
            noResultsText: 'ไม่พบข้อมูล',
            noChoicesText: 'ไม่มีตัวเลือก',
        });
        // Choices.js dispatches a native 'change' event on the original <select>
        // when a choice is made, so both onchange="this.form.submit()" and
        // Alpine x-model work without extra wiring.
    });
}

document.addEventListener('DOMContentLoaded', () => initChoices());

// Re-init after Alpine sets up components (handles x-show modals becoming visible)
document.addEventListener('alpine:initialized', () => initChoices());
