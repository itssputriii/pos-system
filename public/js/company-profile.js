$(document).ready(function() {
    ['logo','logo_dark','favicon','banner','login_background'].forEach(function(field){
        $('#' + field).on('change', function(){
            let file = this.files[0];
            if(file){
                let reader = new FileReader();
                reader.onload = function(e){
                    $('#' + field + 'Preview').attr('src', e.target.result).removeClass('d-none');
                }
                reader.readAsDataURL(file);
            }
        });
    });

    $('#profileForm').submit(function(e){
        e.preventDefault();
        let id = $('#profile_id').val();
        let formData = new FormData(this);

        $('#saveBtnText').addClass('d-none');
        $('#saveBtnLoading').removeClass('d-none');
        $('#saveBtn').prop('disabled', true);

        $.ajax({
            url: '/company-profile/' + id,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                $('#saveBtnText').removeClass('d-none');
                $('#saveBtnLoading').addClass('d-none');
                $('#saveBtn').prop('disabled', false);

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Profile berhasil diupdate.',
                    timer: 1500,
                    showConfirmButton: false
                });

                ['logo','logo_dark','favicon','banner','login_background'].forEach(function(field){
                    if(res.profile[field]){
                        $('#' + field + 'Preview').attr('src', '/storage/' + res.profile[field]).removeClass('d-none');
                    }
                });
            },
            error: function(err){
                $('#saveBtnText').removeClass('d-none');
                $('#saveBtnLoading').addClass('d-none');
                $('#saveBtn').prop('disabled', false);

                if(err.responseJSON && err.responseJSON.errors){
                    let errors = err.responseJSON.errors;
                    let errorMsg = '';
                    $.each(errors, function(key,val){
                        errorMsg += val + '\n';
                    });
                    Swal.fire('Error', errorMsg, 'error');
                }else{
                    Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
                }
            }
        });
    });
});
