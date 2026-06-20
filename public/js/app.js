$(function () {

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // ==================== LOADER ====================
    window.showLoader = function (btn) {
        if (btn) {
            var $btn = $(btn);
            $btn.data('orig-html', $btn.html()).prop('disabled', true);
            $btn.html('<span class="spinner-border spinner-border-sm me-1"></span> Processing...');
            return $btn;
        }
        if ($('#global-loader').length === 0) {
            $('body').append('<div id="global-loader" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="z-index:9999;background:rgba(255,255,255,.7)"><div class="spinner-border text-primary" style="width:3rem;height:3rem"></div></div>');
        }
        $('#global-loader').fadeIn(100);
    };

    window.hideLoader = function (btn) {
        if (btn) {
            var $btn = $(btn);
            if ($btn.data('orig-html')) $btn.html($btn.data('orig-html'));
            $btn.prop('disabled', false);
            return;
        }
        $('#global-loader').fadeOut(100);
    };

    // ==================== TOASTS ====================
    window.toast = function (message, type) {
        var bg = { success: '#198754', error: '#dc3545', warning: '#ffc107', info: '#0dcaf0' } [type] || '#6c757d';
        var container = $('#toast-container');
        if (!container.length) {
            $('body').append('<div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index:9999"></div>');
            container = $('#toast-container');
        }
        var id = 'toast-' + Date.now();
        container.append('<div id="' + id + '" class="toast align-items-center text-white border-0" style="background:' + bg + '" role="alert" aria-live="assertive" aria-atomic="true"><div class="d-flex"><div class="toast-body">' + message + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>');
        var toast = new bootstrap.Toast(document.getElementById(id), { delay: 4000 });
        toast.show();
        setTimeout(function () { $('#' + id).remove(); }, 5000);
    };
    window.toastSuccess = function (m) { toast(m, 'success'); };
    window.toastError = function (m) { toast(m, 'error'); };
    window.toastWarning = function (m) { toast(m, 'warning'); };
    window.toastInfo = function (m) { toast(m, 'info'); };

    // ==================== SWEETALERT CONFIRM ====================
    window.confirmDelete = function (url, tableId, message) {
        Swal.fire({
            title: 'Are you sure?',
            text: message || 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.isConfirmed) {
                showLoader();
                $.ajax({
                    url: url,
                    method: 'DELETE',
                    success: function (res) {
                        hideLoader();
                        toastSuccess(res.message || 'Deleted successfully');
                        if (tableId && $('#' + tableId).length) $('#' + tableId).DataTable().ajax.reload();
                        else location.reload();
                    },
                    error: function (xhr) {
                        hideLoader();
                        toastError(xhr.responseJSON?.message || 'Delete failed');
                    }
                });
            }
        });
    };

    window.confirmAction = function (url, method, data, tableId, message) {
        Swal.fire({
            title: 'Are you sure?',
            text: message || 'Proceed with this action?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d9488',
            confirmButtonText: 'Yes, proceed!',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.isConfirmed) {
                showLoader();
                $.ajax({
                    url: url,
                    method: method || 'POST',
                    data: data || {},
                    success: function (res) {
                        hideLoader();
                        toastSuccess(res.message || 'Action completed');
                        if (tableId && $('#' + tableId).length) $('#' + tableId).DataTable().ajax.reload();
                        else if (res.redirect) window.location.href = res.redirect;
                        else location.reload();
                    },
                    error: function (xhr) {
                        hideLoader();
                        toastError(xhr.responseJSON?.message || 'Action failed');
                    }
                });
            }
        });
    };

    // ==================== SERVER-SIDE DATATABLE ====================
    window.initDataTable = function (tableId, url, columns, options) {
        var defaults = {
            processing: true,
            serverSide: true,
            ajax: {
                url: url,
                type: 'GET',
                error: function (xhr) {
                    console.error('DataTable error:', xhr);
                    toastError('Failed to load data');
                }
            },
            columns: columns,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[0, 'desc']],
            language: {
                emptyTable: 'No data available',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'No entries',
                search: 'Search:',
                searchPlaceholder: 'Type to search...',
                loadingRecords: '<div class="spinner-border spinner-border-sm text-primary"></div> Loading...',
                processing: '<div class="spinner-border text-primary"></div>'
            },
            drawCallback: function () {
                bindTableEvents();
            },
            ...options
        };
        return $('#' + tableId).DataTable(defaults);
    };

    window.bindTableEvents = function () {
        $('.edit-btn, .btn-edit').off('click.edit').on('click.edit', function () {
            openGlobalModal($(this).data('url'), $(this).data('title') || 'Edit');
        });
        $('.delete-btn, .btn-delete').off('click.delete').on('click.delete', function () {
            confirmDelete($(this).data('url'), $(this).closest('table').attr('id'));
        });
        $('.view-btn, .btn-view').off('click.view').on('click.view', function () {
            openGlobalModal($(this).data('url'), $(this).data('title') || 'View', 'GET', true);
        });
        $('.status-btn, .btn-status').off('click.status').on('click.status', function () {
            confirmAction($(this).data('url'), 'POST', { status: $(this).data('status') }, $(this).closest('table').attr('id'), $(this).data('message'));
        });
    };

    // ==================== GLOBAL MODAL ====================
    window.openGlobalModal = function (url, title, method, isView) {
        var modal = $('#globalModal');
        if (!modal.length) {
            console.error('Global modal not found in DOM');
            return;
        }
        modal.find('.modal-title').text(title || 'Form');
        modal.find('.modal-body').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2 text-muted">Loading...</p></div>');
        modal.find('.modal-footer').hide();
        modal.modal('show');

        var isForm = !isView;

        $.ajax({
            url: url,
            method: method || 'GET',
            success: function (res) {
                if (typeof res === 'string' || res instanceof String) {
                    modal.find('.modal-body').html(res);
                } else if (res.html) {
                    modal.find('.modal-body').html(res.html);
                } else if (res.data) {
                    if (typeof res.data === 'string') {
                        modal.find('.modal-body').html(res.data);
                    } else if (res.data.html) {
                        modal.find('.modal-body').html(res.data.html);
                    } else {
                        modal.find('.modal-body').html(JSON.stringify(res.data));
                    }
                } else {
                    modal.find('.modal-body').html('<div class="alert alert-danger">Unexpected response format</div>');
                }
                if (isForm) {
                    loadDropdowns(modal);
                    if (modal.find('form').length) {
                        modal.find('form').attr('data-is-view', '0');
                    }
                }
                bindTableEvents();
            },
            error: function (xhr) {
                modal.find('.modal-body').html('<div class="alert alert-danger py-5 text-center">' + (xhr.responseJSON?.message || 'Failed to load form') + '</div>');
            }
        });
    };

    window.loadDropdowns = function (container) {
        container.find('[data-dropdown]').each(function () {
            var $el = $(this);
            var type = $el.data('dropdown');
            var url = '/api/dropdown/' + type;
            var selected = $el.data('selected');
            if ($el.find('option').length > 1) return;
            $.get(url, function (res) {
                $el.find('option:not([value=""])').remove();
                var options = res.data || res;
                $.each(options, function (i, item) {
                    var val = item.id || item.value;
                    var label = item.name || item.label || item.text;
                    $el.append('<option value="' + val + '">' + label + '</option>');
                });
                if (selected) $el.val(selected);
            });
        });
    };

    // ==================== AJAX FORM SUBMIT ====================
    $(document).on('submit', '.ajax-form', function (e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('[type="submit"]');
        var modal = form.closest('.modal');
        var tableId = form.data('table');
        var method = form.find('input[name="_method"]').val() || form.attr('method') || 'POST';
        var url = form.attr('action');
        var formData = new FormData(this);

        clearErrors(form);
        showLoader(btn);

        $.ajax({
            url: url,
            method: method.toUpperCase(),
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                hideLoader(btn);
                toastSuccess(res.message || 'Saved successfully');
                if (modal.length) modal.modal('hide');
                if (tableId && $('#' + tableId).length) $('#' + tableId).DataTable().ajax.reload();
                else if (res.redirect) window.location.href = res.redirect;
                else if (res.reload) location.reload();
                if (form.data('callback') && window[form.data('callback')]) {
                    window[form.data('callback')](res);
                }
            },
            error: function (xhr) {
                hideLoader(btn);
                if (xhr.status === 422) {
                    displayErrors(xhr.responseJSON.errors, form);
                } else {
                    toastError(xhr.responseJSON?.message || 'Something went wrong');
                }
                if (xhr.responseJSON?.message && !xhr.responseJSON?.errors) {
                    toastError(xhr.responseJSON.message);
                }
            }
        });
    });

    window.clearErrors = function (form) {
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').remove();
        form.find('.alert.alert-danger').remove();
    };

    window.displayErrors = function (errors, form) {
        if (!errors) return;
        $.each(errors, function (field, messages) {
            var input = form.find('[name="' + field + '"], [name="' + field + '[]"]');
            if (input.length) {
                input.addClass('is-invalid');
                var feedback = input.closest('.mb-3, .col, .form-group').find('.invalid-feedback');
                if (!feedback.length) {
                    input.after('<div class="invalid-feedback">' + messages.join('<br>') + '</div>');
                } else {
                    feedback.html(messages.join('<br>'));
                }
            }
        });
        var firstError = form.find('.is-invalid:first');
        if (firstError.length) firstError.focus();
    };

    // ==================== AUTO INIT ====================
    $(document).on('click', '[data-open-modal]', function () {
        openGlobalModal($(this).data('url'), $(this).data('title') || 'Form', 'GET', $(this).data('view') || false);
    });

    $(document).on('click', '[data-confirm-delete]', function () {
        confirmDelete($(this).data('url'), $(this).data('table'), $(this).data('message'));
    });

    $(document).on('click', '[data-confirm-action]', function () {
        confirmAction($(this).data('url'), $(this).data('method'), $(this).data('data'), $(this).data('table'), $(this).data('message'));
    });

    // Init existing tables
    $('.data-table').each(function () {
        var table = $(this);
        var columns = [];
        table.find('thead th').each(function () {
            var data = $(this).data('column') || $(this).text().toLowerCase().replace(/\s+/g, '_');
            var orderable = $(this).data('orderable') !== false;
            var searchable = $(this).data('searchable') !== false;
            columns.push({ data: data, orderable: orderable, searchable: searchable });
        });
        if (table.data('url')) {
            initDataTable(table.attr('id'), table.data('url'), columns, table.data('options'));
        }
    });

    window.UTCDate = function (date) {
        if (!date) return '-';
        var d = new Date(date);
        return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
    };

    // ==================== GLOBAL CONFIRM DIALOG ====================
    window.confirmDialog = function (message, title, confirmText) {
        return Swal.fire({
            title: title || 'Are you sure?',
            text: message || 'Proceed with this action?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d9488',
            confirmButtonText: confirmText || 'Yes',
            cancelButtonText: 'Cancel'
        });
    };
});
