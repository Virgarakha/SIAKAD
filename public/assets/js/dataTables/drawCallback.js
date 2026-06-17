// DataTable drawCallback
// This script runs after each DataTable draw/refresh
// Used to reinitialize plugins and event handlers

(function($) {
    'use strict';

    // Reinitialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Reinitialize select2
    $('select[data-plugin="select-2"]').select2({
        dropdownParent: $(this).closest('.modal') || $('body'),
        placeholder: 'Pilih...',
        allowClear: true
    });

    // Reinitialize other plugins here if needed

})(jQuery);
