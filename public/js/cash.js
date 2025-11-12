$(document).ready(function() {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    var table = $('#cashTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: $('#cashTable').data('url'), 
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'amount', name: 'amount' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    function resetForm() {
        $('#cashForm')[0].reset();
        $('#cash_id').val('');
    }

    $('#addCashBtn').click(function() {
        resetForm();
        $('#cashModalLabel').text('Add Cash');
        $('#saveBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Save');
        $('#cashModal').modal('show');
    });

    $('#cashForm').on('submit', function(e) {
        e.preventDefault();
        var id = $('#cash_id').val();
        var formData = $(this).serialize();
        var url = id ? `/cash/${id}` : '/cash';
        var type = id ? 'PUT' : 'POST';

        const btn = $('#saveBtn');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: type,
            data: formData,
            success: function(res) {
                Swal.fire('Berhasil!', res.message, 'success');
                $('#cashModal').modal('hide');
                table.ajax.reload(null, false);
            },
            error: function(err) {
                if (err.status === 422) {
                    // Validasi error
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                    $.each(err.responseJSON.errors, function(key, value) {
                        $('#' + key).addClass('is-invalid');
                        $('#' + key + '_feedback').text(value[0]);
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

    $(document).on('click', '.editCash', function() {
        var id = $(this).data('id');
        $.get(`/cash/${id}/edit`, function(data) {
            resetForm();
            $('#cash_id').val(data.id);
            $('#name').val(data.name);
            $('#amount').val(data.amount);
            $('#cashModalLabel').text('Edit Cash');
            $('#cashModal').modal('show');
        }).fail(function() {
            Swal.fire('Error!', 'Gagal mengambil data cash!', 'error');
        });
    });

    $(document).on('click', '.deleteCash', function() {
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
                    url: `/cash/${id}`,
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
