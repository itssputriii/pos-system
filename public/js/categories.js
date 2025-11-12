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
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'description', name: 'description' },
            { data: 'position', name: 'position' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    function resetForm() {
        $('#categoryForm')[0].reset();
        $('#category_id').val('');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#preview').hide();
    }

    $('#image').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview')
                    .attr('src', e.target.result)
                    .show()
                    .css({ width: '120px', height: '120px', objectFit: 'cover', borderRadius: '8px' });
            };
            reader.readAsDataURL(file);
        } else {
            $('#preview').hide();
        }
    });

    $('#btn-add').click(function() {
        resetForm();
        $('#categoryModalLabel').text('Add Category');
        $('#saveBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Save');
        $('#categoryModal').modal('show');
    });

    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();
        var id = $('#category_id').val();
        var formData = new FormData(this);
        var url = id ? `/categories/${id}` : '/categories';
        if (id) formData.append('_method', 'PUT');

        const btn = $('#saveBtn');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire('Berhasil!', res.message, 'success');
                $('#categoryModal').modal('hide');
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

    $(document).on('click', '.edit', function() {
        var id = $(this).data('id');
        $.get(`/categories/${id}/edit`, function(data) {
            resetForm();
            $('#category_id').val(data.id);
            $('#name').val(data.name);
            $('#description').val(data.description);
            $('#position').val(data.position);
            if (data.image) {
                $('#preview')
                    .attr('src', '/storage/' + data.image)
                    .show()
                    .css({ width: '120px', height: '120px', objectFit: 'cover', borderRadius: '8px' });
            }
            $('#categoryModalLabel').text('Edit Kategori');
            $('#categoryModal').modal('show');
        }).fail(function() {
            Swal.fire('Error!', 'Gagal mengambil data kategori!', 'error');
        });
    });

    $(document).on('click', '.delete', function() {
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
                    url: `/categories/${id}`,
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
