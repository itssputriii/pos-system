$(document).ready(function() {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: $('#datatable').data('url'),
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'category', name: 'category' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    function resetForm() {
        $('#customerForm')[0].reset();
        $('#customer_id').val('');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    $('#btn-add').click(function() {
        resetForm();
        $('#customerModalLabel').text('Add Customer');
        $('#saveBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Save');
        $('#customerModal').modal('show');
    });

    $('#customerForm').on('submit', function(e) {
        e.preventDefault();
        var id = $('#customer_id').val();
        var formData = $(this).serialize();
        var url = id ? `/customers/${id}` : '/customers';
        if (id) formData += '&_method=PUT';

        const btn = $('#saveBtn');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(res) {
                Swal.fire('Berhasil!', res.message, 'success');
                $('#customerModal').modal('hide');
                table.ajax.reload(null, false);
            },
            error: function(err) {
                if (err.status === 422) {
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                    $.each(err.responseJSON.errors, function(key, value) {
                        $('#' + key).addClass('is-invalid');
                        $('.' + key).text(value[0]);
                    });
                } else {
                    Swal.fire('Error!', 'Terjadi kesalahan pada server.', 'error');
                }
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save');
            }
        });
    });

    $(document).on('click', '.editCustomer', function() {
        var id = $(this).data('id');
        $.get(`/customers/${id}/edit`, function(data) {
            resetForm();
            $('#customer_id').val(data.id);
            $('#name').val(data.name);
            $('#email').val(data.email);
            $('#phone').val(data.phone);
            $('#customer_category_id').val(data.customer_category_id);
            $('#customerModalLabel').text('Edit Customer');
            $('#customerModal').modal('show');
        }).fail(function() {
            Swal.fire('Error!', 'Gagal mengambil data customer!', 'error');
    });
    });

    $(document).on('click', '.deleteCustomer', function() {
        var id = $(this).data('id');
        const btn = $(this);
        const original = btn.html();

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data ini akan hilang permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                $.ajax({
                    url: `/customers/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        Swal.fire('Terhapus!', res.message, 'success');
                        table.ajax.reload(null, false);
                    },
                    error: function() {
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus.', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(original);
                    }
                });
            }
        });
    });
});
