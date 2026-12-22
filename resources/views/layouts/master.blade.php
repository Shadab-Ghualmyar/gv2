<!doctype html>
@php($rtl = in_array(app()->getLocale(), ['dr', 'ps']))
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Grocery MIS')</title>
    <link rel="stylesheet"
        href="{{ asset($rtl ? 'bootstrap-5.3.8-dist/css/bootstrap.rtl.min.css' : 'bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sweetalert2/sweetalert2.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">@stack('styles')<style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif
        }

        .sidebar {
            background: #fff;
            min-height: calc(100vh - 56px);
            border-inline-end: 1px solid #e9edf3
        }

        .sidebar .nav-link {
            color: #435166;
            border-radius: .65rem;
            padding: .7rem .9rem;
            font-weight: 500
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #eaf1ff;
            color: #1455b8
        }

        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 5px 22px rgba(25, 42, 70, .06)
        }

        .card-header {
            border-radius: 1rem 1rem 0 0 !important
        }

        .form-control,
        .form-select {
            border-radius: .65rem;
            padding: .65rem .8rem
        }

        .btn {
            border-radius: .65rem
        }

        .stat-card {
            height: 100%;
            border-inline-start: 4px solid #2765d7
        }

        .stat-number {
            font-size: 1.55rem;
            font-weight: 750;
            color: #15233b
        }

        .select2-container {
            width: 100% !important
        }

        .input-group .select2-container {
            width: 1% !important;
            flex: 1 1 auto
        }

        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #dee2e6;
            border-radius: .65rem;
            padding: .35rem
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px
        }

        .modal-content {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .18)
        }

        .modal-header {
            background: #f6f8fc;
            border-radius: 1rem 1rem 0 0
        }

        body.modal-iframe {
            background: #fff !important;
        }

        body.modal-iframe>nav,
        body.modal-iframe .sidebar,
        body.modal-iframe main>.d-flex:first-child {
            display: none !important;
        }

        body.modal-iframe .container-fluid {
            padding: 0 !important;
        }

        body.modal-iframe .container-fluid>.row {
            margin: 0 !important;
        }

        body.modal-iframe .container-fluid>.row>main {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
            padding: 1rem !important;
        }

        body.modal-iframe .card {
            box-shadow: none;
            border: 1px solid #edf0f4;
        }

        body.modal-iframe .modal {
            display: none !important;
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid"><a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Grocery
                MIS</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#topNav"><span
                    class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="topNav">
                <div class="ms-auto d-flex align-items-center gap-3">
                    <form method="POST" action="{{ route('language') }}" class="d-flex">@csrf<select name="locale"
                            class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="en" @selected(app()->getLocale() === 'en')>{{ __('English') }}</option>
                            <option value="dr" @selected(app()->getLocale() === 'dr')>دری</option>
                            <option value="ps" @selected(app()->getLocale() === 'ps')>پښتو</option>
                        </select></form>
                    {{-- <a class="btn btn-sm btn-outline-light"
                        href="{{ route('database-backup') }}">{{ __('Download database backup') }}</a> --}}
                    <span
                        class="text-white">{{ auth()->user()->name ?? '' }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button
                            class="btn btn-sm btn-outline-light">{{ __('Logout') }}</button></form>
                </div>
            </div>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-lg-2 col-md-3 sidebar py-3">
                <div class="nav flex-column nav-pills gap-1">
                    @foreach ([['dashboard', 'Dashboard', '/'], ['products.index', 'Products', '/products'], ['purchases.index', 'Purchases', '/purchases'], ['sales.index', 'Sales', '/sales'], ['customers.index', 'Customers', '/customers'], ['suppliers.index', 'Suppliers', '/suppliers'], ['borrows.index', 'Borrowed products', '/borrows'], ['expenses.index', 'Expenses', '/expenses'], ['payments.index', 'Payments', '/payments'], ['capital.index', 'Capital', '/capital'], ['reports.index', 'Reports', '/reports']] as [$route, $label, $url])
                    <a class="nav-link {{ request()->is(trim($url, '/')) || ($url === '/' && request()->is('/')) ? 'active' : '' }}"
                        href="{{ url($url) }}">{{ __($label) }}</a>
                    @endforeach
                    <a class="nav-link" data-ajax-modal="1"
                        href="{{ route('stock-adjustments.create') }}">{{ __('Stock adjustments') }}</a>
                    @if (auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('users.index') }}">{{ __('Users') }}</a>
                    @endif
                </div>
            </aside>
            <main class="col-lg-10 col-md-9 py-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">@yield('heading')</h3>@yield('page-actions')
                </div>
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif @yield('content')
            </main>
        </div>
    </div>

    {{-- Shared remote form/details modal. Existing Laravel pages are loaded inside it, so their page scripts keep working. --}}
    <div class="modal fade" id="globalAjaxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="globalAjaxModalTitle">{{ __('Details') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="globalAjaxModalLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                    <iframe id="globalAjaxModalFrame" title="{{ __('Record form') }}" style="display:none;width:100%;height:76vh;border:0"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('sweetalert2/sweetalert2.all.min.js') }}"></script>
    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: @json(__('Please correct the errors below.')),
            html: @json(implode('<br>', $errors -> all()))
        });
    </script>
    @endif
    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: @json(__(session('success'))),
            timer: 1800,
            showConfirmButton: false
        });
    </script>
    @endif
    @if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: @json(__(session('error')))
        });
    </script>
    @endif
    <script>
        function formatMoney(value) {
            return (Number(value) || 0).toLocaleString(undefined, {
                maximumFractionDigits: 2
            });
        }

        function cleanDecimal(value, decimals = 2) {
            return String(Number((Number(value) || 0).toFixed(decimals)));
        }
        const uiText = {
            confirm: @json(__('Are you sure?')),
            deleteText: @json(__('This record will be deleted.')),
            yesDelete: @json(__('Yes, delete it')),
            cancel: @json(__('Cancel')),
            validation: @json(__('Please check the highlighted fields.'))
        };

        function initSelect2(scope = document) {
            $(scope).find('.select2,.product-select,.sale-product,.borrow-product').each(function() {
                if (!$(this).hasClass('select2-hidden-accessible')) $(this).select2({
                    width: '100%',
                    placeholder: $(this).data('placeholder') || @json(__('Search and select...')),
                    allowClear: true
                });
            });
        }
        $(function() {
            initSelect2();
            $('form').each(function() {
                $(this).addClass('needs-validation').attr('novalidate', 'novalidate');
            });
            $('input[type=date]:not([data-allow-future])').attr('max', @json(today() -> toDateString()));
        });
        $(document).on('submit', 'form.needs-validation', function(e) {
            let form = this,
                valid = true,
                firstInvalid = null;
            $(form).find(':input:not([type=hidden]):not(:button):not(:submit):not(:reset)').each(function() {
                let hasValue = this.type === 'checkbox' || this.type === 'radio' ? this.checked : !!$(this)
                    .val();
                let fieldValid = this.tagName === 'SELECT' ? (this.required ? !!this.value : true) : ((this
                    .required || hasValue) ? this.checkValidity() : true);
                $(this).toggleClass('is-invalid', !fieldValid);
                if ($(this).hasClass('select2-hidden-accessible')) $(this).next('.select2').find(
                    '.select2-selection').toggleClass('is-invalid', !fieldValid);
                if (!fieldValid) {
                    valid = false;
                    if (!firstInvalid) firstInvalid = this;
                }
            });
            if (!valid) {
                e.preventDefault();
                e.stopPropagation();
                $(form).addClass('was-validated');
                if (firstInvalid) {
                    if ($(firstInvalid).hasClass('select2-hidden-accessible')) $(firstInvalid).next('.select2')
                        .find('.select2-selection').trigger('focus');
                    else firstInvalid.focus();
                }
                // Swal.fire({
                //     icon: 'warning',
                //     title: uiText.validation
                // });
            }
        });
        $(document).on('input change', 'form.needs-validation :input', function() {
            let valid = this.tagName === 'SELECT' ? !!this.value : this.checkValidity();
            $(this).toggleClass('is-invalid', !valid);
        });
        // The supplier screen already owns its AJAX delete flow; all other modules use this shared handler.
        $(document).on('submit', '.delete-form', function(e) {
            const form = this;
            if ((form.action || '').includes('/suppliers/')) return;
            e.preventDefault();
            const button = $(form).find('button[type="submit"],button:not([type])').first();
            Swal.fire({
                title: uiText.confirm,
                text: uiText.deleteText,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: uiText.yesDelete,
                cancelButtonText: uiText.cancel
            }).then(result => {
                if (!result.isConfirmed) return;
                button.prop('disabled', true);
                $.ajax({
                    url: form.action,
                    type: 'POST',
                    data: $(form).serialize(),
                    dataType: 'json',
                    headers: {
                        Accept: 'application/json'
                    }
                }).done(response => {
                    if (response.success) {
                        $(form).closest('tr').fadeOut(180, function() {
                            $(this).remove();
                        });
                        Swal.fire({
                            icon: 'success',
                            title: response.message || 'Deleted',
                            timer: 1400,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response.message || 'Delete failed'
                        });
                        button.prop('disabled', false);
                    }
                }).fail(xhr => {
                    const message = xhr.responseJSON?.message || Object.values(xhr.responseJSON?.errors || {}).flat().join('\n') || 'Unable to delete this record.';
                    Swal.fire({
                        icon: 'error',
                        title: message
                    });
                    button.prop('disabled', false);
                });
            });
        });

        // AJAX submit for forms inside ordinary page modals (not iframe-loaded forms).
        $(document).on('submit', 'form.ajax-inline-form', function(e) {
            if (e.isDefaultPrevented()) return;
            e.preventDefault();
            const form = this;
            const button = $(form).find('button[type=submit]').last();
            button.prop('disabled', true);
            $.ajax({
                    url: form.action,
                    type: 'POST',
                    data: $(form).serialize(),
                    dataType: 'json',
                    headers: {
                        Accept: 'application/json'
                    }
                })
                .done(response => {
                    const modalEl = form.closest('.modal');
                    if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    Swal.fire({
                            icon: 'success',
                            title: response.message || 'Saved successfully',
                            timer: 1400,
                            showConfirmButton: false
                        })
                        .then(() => window.location.reload());
                }).fail(xhr => {
                    const message = Object.values(xhr.responseJSON?.errors || {}).flat().join('\n') || xhr.responseJSON?.message || 'Unable to save this record.';
                    Swal.fire({
                        icon: 'error',
                        title: message
                    });
                    button.prop('disabled', false);
                });
        });

        // Open legacy Create/Edit/Details routes inside one Bootstrap modal instead of navigating away.
        const globalModalElement = document.getElementById('globalAjaxModal');
        const globalModal = globalModalElement ? bootstrap.Modal.getOrCreateInstance(globalModalElement) : null;
        const modalFrame = document.getElementById('globalAjaxModalFrame');
        $(document).on('click', 'a[data-ajax-modal="1"]', function(e) {
            if (!globalModal) return;
            e.preventDefault();
            const link = this;
            $('#globalAjaxModalTitle').text($(link).text().trim() || @json(__('Record details')));
            $('#globalAjaxModalLoading').show();
            $(modalFrame).hide();
            modalFrame.src = link.href;
            globalModal.show();
        });
        if (globalModalElement) {
            modalFrame.addEventListener('load', function() {
                if (modalFrame.src && modalFrame.src !== 'about:blank') {
                    $('#globalAjaxModalLoading').hide();
                    $(modalFrame).show();
                }
            });
            globalModalElement.addEventListener('hidden.bs.modal', function() {
                modalFrame.src = 'about:blank';
            });
        }
        // Called by a successful AJAX form inside the modal iframe.
        window.groceryModalCancel = function() {
            if (globalModal) globalModal.hide();
        };
        window.groceryModalSaved = function(message, redirectUrl) {
            if (globalModal) globalModal.hide();
            Swal.fire({
                    icon: 'success',
                    title: message || 'Saved successfully',
                    timer: 1500,
                    showConfirmButton: false
                })
                .then(() => redirectUrl ? window.location.assign(redirectUrl) : window.location.reload());
        };
        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin || !event.data || event.data.type !== 'grocery-modal-ready') return;
            $('#globalAjaxModalLoading').hide();
            $(modalFrame).show();
        });
        // In the shared modal iframe, submit all normal Laravel forms through AJAX.
        if (window.self !== window.top) {
            document.body.classList.add('modal-iframe');
            window.addEventListener('load', function() {
                try {
                    window.parent.postMessage({
                        type: 'grocery-modal-ready'
                    }, window.location.origin);
                } catch (e) {}
            });
            $(document).on('click', 'a[data-modal-cancel="1"]', function(e) {
                e.preventDefault();
                if (window.parent && typeof window.parent.groceryModalCancel === 'function') window.parent.groceryModalCancel();
            });
            $(document).on('submit', 'form', function(e) {
                const form = this;
                if (e.isDefaultPrevented()) return;
                if (form.method && form.method.toLowerCase() === 'get') return;
                if ($(form).hasClass('delete-form') || form.id === 'supplierForm') return;
                e.preventDefault();
                const submit = $(form).find('button[type="submit"],button:not([type])').first();
                submit.prop('disabled', true);
                $.ajax({
                    url: form.action || window.location.href,
                    type: (form.getAttribute('method') || 'POST').toUpperCase(),
                    data: $(form).serialize(),
                    dataType: 'json',
                    headers: {
                        Accept: 'application/json'
                    }
                }).done(function(response) {
                    if (response && response.success && window.parent && typeof window.parent.groceryModalSaved === 'function') {
                        window.parent.groceryModalSaved(response.message, response.redirect || null);
                    } else {
                        submit.prop('disabled', false);
                    }
                }).fail(function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    const message = Object.values(errors).flat().join('\n') || xhr.responseJSON?.message || 'Unable to save this record.';
                    if (typeof Swal !== 'undefined') Swal.fire({
                        icon: 'error',
                        title: message
                    });
                    else alert(message);
                    submit.prop('disabled', false);
                });
            });
        }
    </script>@stack('scripts')
</body>

</html>