// DataTable Actions Handler
// This file handles common actions for DataTables (delete, edit, detail, preview, search, filter, restore, upload)

(function($) {
    'use strict';

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Delete action handler
    $('[data-action="delete"]').each(function() {
        $(this).on("click", function() {
            const dataName = $(this).data("name");
            const tableId = $(this).data("table-id");
            const url = $(this).data("url");
            const csrf = $('meta[name="csrf-token"]').attr("content");

            Swal.fire({
                text: 'Apakah anda yakin untuk menghapus "' + dataName + '"?',
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya",
                cancelButtonText: "Tidak",
                customClass: {
                    confirmButton: "btn btn-danger",
                    cancelButton: "btn btn-secondary",
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajaxSetup({
                        headers: {
                            "X-CSRF-TOKEN": csrf,
                        },
                    });
                    $.ajax({
                        url: url,
                        type: "DELETE",
                        beforeSend: function() {
                            showPageOverlay();
                        },
                        success: function(response) {
                            window.LaravelDataTables[`${tableId}`].draw();
                            Swal.fire({
                                text: response.message?.body,
                                title: response.message?.title,
                                icon: "success",
                                confirmButtonText: "Tutup",
                            });
                        },
                        error: function(response) {
                            handleAjaxError(response);
                        },
                        complete: function() {
                            hidePageOverlay();
                        },
                    });
                }
            });
        });
    });

    // Edit, Detail, and Preview action handler
    $('[data-action="edit"], [data-action="detail"], [data-action="preview"]').on(
        "click",
        function(ev) {
            ev.preventDefault();
            const { url, target, title, action } = $(this).data();

            showPageOverlay();
            $.ajax({
                url: url,
                method: "GET",
                dataType: "json",
                timeout: 2000,
                success: function(data) {
                    const form = $(`${target} form`);
                    const exceptFields = {};
                    const formAction = form.data("action");

                    // Handle select2 fields with data-source
                    form.find('select[data-plugin="select-2"][data-source]').each(
                        function() {
                            const name = $(this).attr("name");
                            exceptFields[name] = {
                                value: data[name].value,
                                label: data[name].label,
                            };
                        }
                    );

                    fillForm(form, data, exceptFields);

                    // Update form action URL
                    if (formAction?.includes("%5Bid%5D")) {
                        form.attr("action", formAction?.replace("%5Bid%5D", data.id));
                    } else {
                        form.attr("action", formAction?.replace(/\{id\}/, data.id));
                    }

                    // Set modal title based on action
                    if (action == "preview") {
                        form.find(".modal-title").text(title);
                    } else {
                        form.find(".modal-title").text(
                            (action == "edit" ? "Ubah " : "Detail ") + title
                        );
                    }
                    form.find(".label-title").text(title);
                    $(target).modal("show");
                },
                error: function(jqXhr) {
                    handleAjaxError(jqXhr);
                },
                complete: hidePageOverlay,
            });
        }
    );

    // Search action handler with debounce
    $('[data-action="search"]')
        .off("input")
        .on(
            "input",
            debounce(function() {
                const tableId = $(this).data("table-id");
                window.LaravelDataTables[`${tableId}`].search($(this).val()).draw();
            }, 1000)
        );

    // Filter action handler
    $('[data-action="filter"]')
        .off("change")
        .on("change", function() {
            const el = $(this);
            const tableId = el.data("table-id");
            const param = el.data("param");
            const value = el.val() || "";
            const currentUrl = window.LaravelDataTables[`${tableId}`].ajax.url();

            const newUrl = new URL(currentUrl);
            newUrl.searchParams.set(param, value);

            window.LaravelDataTables[`${tableId}`].ajax.url(newUrl).load(() => {
                el.select2();
            });
        });

    // Restore action handler
    $('[data-action="restore"]').each(function() {
        $(this).on("click", function() {
            const dataName = $(this).data("name");
            const tableId = $(this).data("table-id");
            const url = $(this).data("url");
            const csrf = $('meta[name="csrf-token"]').attr("content");

            Swal.fire({
                text: 'Apakah Anda yakin ingin memulihkan "' + dataName + '"?',
                icon: "warning",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Ya",
                cancelButtonText: "Tidak",
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-secondary",
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajaxSetup({
                        headers: {
                            "X-CSRF-TOKEN": csrf,
                        },
                    });
                    $.ajax({
                        url: url,
                        type: "PUT",
                        success: function(response) {
                            window.LaravelDataTables[`${tableId}`].draw();
                            if (typeof response.success === "string") {
                                Swal.fire({
                                    text: response.success,
                                    icon: "success",
                                    buttonsStyling: false,
                                    confirmButtonText: "Tutup",
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                    },
                                });
                            } else {
                                Swal.fire({
                                    text: response.message?.body,
                                    icon: "success",
                                    title: response.message?.title,
                                    buttonsStyling: false,
                                    confirmButtonText: "Ya",
                                    cancelButtonText: "Tidak",
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                    },
                                });
                            }
                        },
                        error: function(response) {
                            handleAjaxError(response);
                        },
                    });
                }
            });
        });
    });

    // Upload action handler
    $('[data-action="upload"]').each(function() {
        $(this).on("click", function() {
            const url = $(this).data("url");
            const modal = $(this).data("modal-id");
            const title = $(this).data("title");

            // Set action form
            $(`#${modal} form`).attr("action", url);
            $(`#${modal} form`).find(".modal-title").text(title);
            $(`#${modal} form`).find(".label-title").text(title);

            // Show modal
            $(`#${modal}`).modal("show");
        });
    });

    // Trigger table-initialized event
    $(document).trigger("table-initialized");

})(jQuery);
