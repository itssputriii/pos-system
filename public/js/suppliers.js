$(document).ready(function() {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    const table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: $('#datatable').data('url'),
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'address', name: 'address' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    function resetForm() {
        $('#supplierForm')[0].reset();
        $('#supplier_id').val('');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    $('#btn-add').click(function() {
        resetForm();
        $('#supplierModalLabel').text('Tambah Supplier');
        $('#saveBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
        $('#supplierModal').modal('show');
    });

    $('#supplierForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#supplier_id').val();
        const formData = $(this).serialize();
        const url = id ? `/suppliers/${id}` : '/suppliers';
        const type = id ? 'POST' : 'POST'; 
        const data = id ? formData + '&_method=PUT' : formData; 

        const btn = $('#saveBtn');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: type,
            data: data,
            success: function(res) {
                Swal.fire('Berhasil!', res.message, 'success');
                $('#supplierModal').modal('hide');
                table.ajax.reload(null, false);
            },
            error: function(err) {
                console.log(err.responseText); 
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
                btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
            }
        });
    });

    $(document).on('click', '.editSupplier', function() {
        const id = $(this).data('id');
        $.get(`/suppliers/${id}/edit`, function(data) {
            resetForm();
            $('#supplier_id').val(data.id);
            $('#name').val(data.name);
            $('#email').val(data.email);
            $('#phone').val(data.phone);
            $('#address').val(data.address);
            $('#supplierModalLabel').text('Edit Supplier');
            $('#supplierModal').modal('show');
        }).fail(function() {
            Swal.fire('Error!', 'Gagal mengambil data supplier.', 'error');
        });
    });

    $(document).on('click', '.deleteSupplier', function() {
        const id = $(this).data('id');
        const btn = $(this);
        const original = btn.html();

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data ini akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                $.ajax({
                    url: `/suppliers/${id}`,
                    type: 'POST',
                    data: { _method: 'DELETE' },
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
