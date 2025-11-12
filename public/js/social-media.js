$(document).ready(function(){

    $('#btnAdd').on('click', function(){
        $('#socialMediaForm')[0].reset();
        $('#social_media_id').val('');
        $('#modalTitle').text('Tambah Social Media');
    });

    $('.btnEdit').on('click', function(){
        let id = $(this).data('id');
        $.get('/social-media/' + id, function(data){
            $('#social_media_id').val(data.id);
            $('#profile_id').val(data.profile_id);
            $('#name').val(data.name);
            $('#link').val(data.link);
            $('#description').val(data.description);
            $('#modalTitle').text('Edit Social Media');
            $('#socialMediaModal').modal('show');
        });
    });

    $('#socialMediaForm').submit(function(e){
        e.preventDefault();
        let id = $('#social_media_id').val();
        let formData = $(this).serialize();
        let url = id ? '/social-media/' + id : '/social-media';

        $('#saveBtnText').addClass('d-none');
        $('#saveBtnLoading').removeClass('d-none');
        $('#saveBtn').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(res){
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil disimpan.',
                    timer: 1500,
                    showConfirmButton: false
                }).then(()=> location.reload());
            },
            error: function(err){
                let errors = err.responseJSON?.errors;
                if(errors){
                    let msg = '';
                    $.each(errors, function(k,v){ msg += v+'\n'; });
                    Swal.fire('Error', msg, 'error');
                } else {
                    Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
                }
            },
            complete: function(){
                $('#saveBtnText').removeClass('d-none');
                $('#saveBtnLoading').addClass('d-none');
                $('#saveBtn').prop('disabled', false);
            }
        });
    });

    $('.btnDelete').on('click', function(){
        let id = $(this).data('id');
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data ini akan hilang permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result)=>{
            if(result.isConfirmed){
                $.ajax({
                    url: '/social-media/' + id,
                    type: 'DELETE',
                    data: {_token: $('meta[name="csrf-token"]').attr('content')},
                    success: function(res){
                        Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success').then(()=> location.reload());
                    }
                });
            }
        });
    });
});
