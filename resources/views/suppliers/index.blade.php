
@extends('layouts.master')

@section('title', __('Suppliers'))
@section('heading', __('Suppliers'))

@section('page-actions')

    <button type="button" class="btn btn-primary" id="addSupplier">
        <i class="bi bi-plus-lg"></i>
        {{ __('Add supplier') }}
    </button>

@endsection


@section('content')

<div class="card">

    {{-- SEARCH AND TABLE HEADER --}}
    <div class="card-header py-3">

        <div class="row align-items-center g-3">

            <div class="col-md-6">

                <h5 class="mb-0">
                    {{ __('Suppliers List') }}
                </h5>

            </div>

            <div class="col-md-6">

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                        id="supplierSearch"
                        class="form-control"
                        placeholder="د عرضه کوونکي نوم، شمېره یا یادښت ولټوئ..."
                        autocomplete="off">

                    <button type="button"
                        class="btn btn-outline-secondary"
                        id="clearSupplierSearch"
                        title="پاکول">

                        <i class="bi bi-x-lg"></i>

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- SUPPLIER TABLE --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>{{ __('Name') }}</th>

                    <th>{{ __('Phone') }}</th>

                    <th>{{ __('Notes') }}</th>

                    <th>{{ __('Actions') }}</th>

                </tr>

            </thead>


            <tbody id="supplierTable">

                @forelse($suppliers as $s)

                    <tr data-id="{{ $s->id }}">

                        <td>
                            {{ $suppliers->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $s->name }}</td>

                        <td>{{ $s->phone }}</td>

                        <td>{{ $s->notes }}</td>

                        <td>

                            <button type="button"
                                class="btn btn-sm btn-outline-primary editSupplier"
                                data-url="{{ route('suppliers.update', $s) }}"
                                data-name="{{ $s->name }}"
                                data-phone="{{ $s->phone }}"
                                data-notes="{{ $s->notes }}">

                                {{ __('Edit') }}

                            </button>


                            <form class="d-inline delete-form"
                                action="{{ route('suppliers.destroy', $s) }}"
                                method="POST">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-sm btn-outline-danger">

                                    {{ __('Delete') }}

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-4">

                            {{ __('No suppliers.') }}

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION --}}
    <div class="p-3" id="supplierPagination">

        {{ $suppliers->links() }}

    </div>

</div>



{{-- ADD / EDIT MODAL --}}
<div class="modal fade" id="supplierModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="supplierModalTitle">

                    {{ __('Add Supplier') }}

                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <form id="supplierForm"
                action="{{ route('suppliers.store') }}"
                method="POST">

                @csrf

                <input type="hidden"
                    name="_method"
                    id="supplierMethod"
                    value="POST">


                <div class="modal-body">

                    {{-- VALIDATION ERRORS --}}
                    <div id="supplierErrors"
                        class="alert alert-danger d-none">

                        <ul class="mb-0" id="supplierErrorList"></ul>

                    </div>

                    @include('suppliers.form')

                </div>


                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                        {{ __('Cancel') }}

                    </button>


                    <button type="submit"
                        class="btn btn-primary"
                        id="saveSupplier">

                        {{ __('Save') }}

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection



@push('scripts')

{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>

$(document).ready(function () {


    // =====================================
    // BOOTSTRAP MODAL
    // =====================================

    const modalElement = document.getElementById('supplierModal');

    const supplierModal = bootstrap.Modal.getOrCreateInstance(modalElement);


    // =====================================
    // VARIABLES
    // =====================================

    let currentPage = 1;

    let searchTimeout = null;

    let currentSearch = '';



    // =====================================
    // SUCCESS MESSAGE
    // =====================================

    function showSuccess(message) {

        Swal.fire({

            title: "بریالی شو!",

            text: message,

            icon: "success",

            confirmButtonText: "سمه ده"

        });

    }



    // =====================================
    // ERROR MESSAGE
    // =====================================

    function showError(message) {

        Swal.fire({

            title: "تېروتنه!",

            text: message,

            icon: "error",

            confirmButtonText: "سمه ده"

        });

    }



    // =====================================
    // CLEAR VALIDATION ERRORS
    // =====================================

    function clearErrors() {

        $('#supplierErrors').addClass('d-none');

        $('#supplierErrorList').empty();

    }



    // =====================================
    // SHOW VALIDATION ERRORS
    // =====================================

    function showValidationErrors(errors) {

        clearErrors();

        $.each(errors, function (key, messages) {

            $('#supplierErrorList').append(

                $('<li>').text(messages[0])

            );

        });

        $('#supplierErrors').removeClass('d-none');

    }



    // =====================================
    // LOAD SUPPLIERS USING AJAX
    // =====================================

    function loadSuppliers(page = 1) {

        $.ajax({

            url: "{{ route('suppliers.index') }}",

            type: 'GET',

            data: {

                page: page,

                search: currentSearch

            },


            beforeSend: function () {

                $('#supplierTable').css('opacity', '0.5');

            },


            success: function (response) {

                currentPage = page;

                let tbody = $('#supplierTable');

                tbody.empty();


                // NO RESULTS
                if (response.suppliers.length === 0) {

                    tbody.append(`

                        <tr>

                            <td colspan="5" class="text-center py-4">

                                هېڅ عرضه کوونکی ونه موندل شو.

                            </td>

                        </tr>

                    `);

                } else {


                    // DISPLAY SUPPLIERS
                    $.each(response.suppliers, function (index, supplier) {

                        let row = $('<tr>').attr('data-id', supplier.id);


                        row.append(

                            $('<td>').text(supplier.row_number)

                        );


                        row.append(

                            $('<td>').text(supplier.name)

                        );


                        row.append(

                            $('<td>').text(supplier.phone || '')

                        );


                        row.append(

                            $('<td>').text(supplier.notes || '')

                        );



                        // ACTIONS
                        let actions = $('<td>');


                        // EDIT BUTTON
                        let editButton = $('<button>', {

                            type: 'button',

                            class: 'btn btn-sm btn-outline-primary editSupplier',

                            text: "{{ __('Edit') }}"

                        });


                        editButton.attr('data-url', supplier.update_url);

                        editButton.attr('data-name', supplier.name);

                        editButton.attr('data-phone', supplier.phone || '');

                        editButton.attr('data-notes', supplier.notes || '');



                        // DELETE FORM
                        let deleteForm = $('<form>', {

                            method: 'POST',

                            action: supplier.delete_url,

                            class: 'd-inline delete-form'

                        });


                        deleteForm.append(

                            $('<input>', {

                                type: 'hidden',

                                name: '_token',

                                value: $('#supplierForm input[name="_token"]').val()

                            })

                        );


                        deleteForm.append(

                            $('<input>', {

                                type: 'hidden',

                                name: '_method',

                                value: 'DELETE'

                            })

                        );


                        deleteForm.append(

                            $('<button>', {

                                type: 'submit',

                                class: 'btn btn-sm btn-outline-danger',

                                text: "{{ __('Delete') }}"

                            })

                        );


                        actions.append(editButton).append(' ').append(deleteForm);

                        row.append(actions);

                        tbody.append(row);

                    });

                }


                // UPDATE PAGINATION
                $('#supplierPagination').html(response.pagination);

            },


            error: function () {

                showError('د عرضه کوونکو د معلوماتو په ترلاسه کولو کې ستونزه رامنځته شوه.');

            },


            complete: function () {

                $('#supplierTable').css('opacity', '1');

            }

        });

    }



    // =====================================
    // SEARCH SUPPLIERS
    // =====================================

    $('#supplierSearch').on('input', function () {

        clearTimeout(searchTimeout);

        let searchValue = $(this).val().trim();

        searchTimeout = setTimeout(function () {

            currentSearch = searchValue;

            currentPage = 1;

            loadSuppliers(1);

        }, 400);

    });



    // =====================================
    // CLEAR SEARCH
    // =====================================

    $('#clearSupplierSearch').on('click', function () {

        $('#supplierSearch').val('');

        clearTimeout(searchTimeout);

        currentSearch = '';

        currentPage = 1;

        loadSuppliers(1);

    });



    // =====================================
    // ADD SUPPLIER
    // =====================================

    $('#addSupplier').on('click', function () {

        $('#supplierForm')[0].reset();

        $('#supplierForm').attr(

            'action',

            "{{ route('suppliers.store') }}"

        );


        $('#supplierMethod').val('POST');


        $('#supplierModalTitle').text(

            "{{ __('Add Supplier') }}"

        );


        $('#saveSupplier').text(

            "{{ __('Save') }}"

        );


        clearErrors();

        supplierModal.show();

    });



    // =====================================
    // EDIT SUPPLIER
    // =====================================

    $(document).on('click', '.editSupplier', function () {

        let button = $(this);


        $('#supplierForm')[0].reset();


        $('#supplierForm').attr(

            'action',

            button.attr('data-url')

        );


        $('#supplierMethod').val('PUT');


        $('#supplierName').val(button.attr('data-name'));

        $('#supplierPhone').val(button.attr('data-phone'));

        $('#supplierNotes').val(button.attr('data-notes'));


        $('#supplierModalTitle').text(

            "{{ __('Edit Supplier') }}"

        );


        $('#saveSupplier').text(

            "{{ __('Update') }}"

        );


        clearErrors();

        supplierModal.show();

    });



    // =====================================
    // SAVE / UPDATE SUPPLIER
    // =====================================

    $('#supplierForm').on('submit', function (e) {

        e.preventDefault();


        let form = $(this);

        let button = $('#saveSupplier');


        let isUpdate = $('#supplierMethod').val() === 'PUT';


        let originalText = isUpdate

            ? "{{ __('Update') }}"

            : "{{ __('Save') }}";



        $.ajax({

            url: form.attr('action'),

            type: 'POST',

            data: form.serialize(),


            beforeSend: function () {

                button.prop('disabled', true);

                button.html(

                    '<span class="spinner-border spinner-border-sm me-1"></span>' +

                    "{{ __('Please wait...') }}"

                );

                clearErrors();

            },


            success: function (response) {

                supplierModal.hide();

                form[0].reset();


                // Reload current search results
                loadSuppliers(isUpdate ? currentPage : 1);


                showSuccess(response.message);

            },


            error: function (xhr) {

                if (xhr.status === 422) {

                    showValidationErrors(xhr.responseJSON.errors);

                } else {

                    showError(

                        'د عرضه کوونکي د خوندي کولو پر مهال ستونزه رامنځته شوه.'

                    );

                }

            },


            complete: function () {

                button.prop('disabled', false);

                button.text(originalText);

            }

        });

    });



    // =====================================
    // DELETE SUPPLIER
    // =====================================

    $(document).on('submit', '.delete-form', function (e) {

        e.preventDefault();


        let form = $(this);

        let button = form.find('button[type="submit"]');


        Swal.fire({

            title: "ایا ډاډه یاست؟",

            text: "ایا غواړئ دا عرضه کوونکی حذف کړئ؟",

            icon: "warning",

            showCancelButton: true,

            confirmButtonColor: "#3085d6",

            cancelButtonColor: "#d33",

            confirmButtonText: "هو، حذف یې کړه!",

            cancelButtonText: "نه، بېرته"

        }).then((result) => {


            if (result.isConfirmed) {


                $.ajax({

                    url: form.attr('action'),

                    type: 'POST',

                    data: form.serialize(),


                    beforeSend: function () {

                        button.prop('disabled', true);

                        button.html(

                            '<span class="spinner-border spinner-border-sm"></span>'

                        );

                    },


                    success: function (response) {

                        showSuccess('عرضه کوونکی په بریالیتوب سره حذف شو.');


                        // RELOAD CURRENT PAGE
                        loadSuppliers(currentPage);

                    },


                    error: function () {

                        button.prop('disabled', false);

                        button.text("{{ __('Delete') }}");


                        showError(

                            'د عرضه کوونکي په حذفولو کې ستونزه رامنځته شوه.'

                        );

                    }

                });

            }

        });

    });



    // =====================================
    // AJAX PAGINATION
    // =====================================

    $('#supplierPagination').on('click', 'a', function (e) {

        e.preventDefault();


        let url = new URL(

            $(this).attr('href'),

            window.location.origin

        );


        let page = parseInt(url.searchParams.get('page')) || 1;


        loadSuppliers(page);

    });



    // =====================================
    // RESET MODAL AFTER CLOSING
    // =====================================

    $('#supplierModal').on('hidden.bs.modal', function () {

        $('#supplierForm')[0].reset();

        clearErrors();

    });


});

</script>

@endpush
