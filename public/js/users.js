$(document).ready(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
    });

    const table = $("#users-table").DataTable({
        processing: true,
        serverSide: true,
        ajax: $("#users-table").data("url"),
        columns: [
            { data: "id", visible: false },
            { data: "name" },
            { data: "username" },
            { data: "email" },
            { data: "role" },
            { data: "status" },
            { data: "status_display" },
            { data: "phone_number" },
            { data: "action", orderable: false, searchable: false }
        ],
        responsive: true,
        language: {
            processing:
                '<div class="fa fa-spinner fa-spin" role="status"><span class="visually-hidden">Loading...</span></div>'
        }
    });

    function resetForm() {
        $("#user-form")[0].reset();
        $("#user-id").val("");
        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("");
        $("#image-preview").html("");
        $("#banner-preview").html("");
    }

    function previewImage(input, previewContainer) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $(previewContainer).html(`
                    <img src="${e.target.result}" class="img-thumbnail mt-2" width="120" height="120" 
                         style="object-fit:cover; border-radius:8px;">
                `);
            };
            reader.readAsDataURL(file);
        } else {
            $(previewContainer).html("");
        }
    }

    $("#image").on("change", function () {
        previewImage(this, "#image-preview");
    });

    $("#banner").on("change", function () {
        previewImage(this, "#banner-preview");
    });

    $("#add-user-btn").click(() => {
        resetForm();
        $("#user-modal-label").text("Tambah User");
        $("#user-modal").modal("show");
    });

    $(document).on("click", ".edit-btn", function () {
        const id = $(this).data("id");

        $.get("/users/" + id + "/edit", function (res) {
            const u = res.user;
            resetForm();

            $("#user-id").val(u.id);
            $("#name").val(u.name);
            $("#username").val(u.username);
            $("#email").val(u.email);
            $("#role").val(u.role); 
            $("#status").val(u.status);
            $("#status_display").val(u.status_display);
            $("#phone_number").val(u.phone_number);
            $("#wa_number").val(u.wa_number);
            $("#address").val(u.address);
            $("#about").val(u.about);
            $("#description").val(u.description);

            if (u.image) {
                $("#image-preview").html(
                    `<img src="/images/users/${u.image}" class="img-thumbnail mt-2" width="120" height="120" 
                         style="object-fit:cover; border-radius:8px;">`
                );
            }
            if (u.banner) {
                $("#banner-preview").html(
                    `<img src="/images/users/${u.banner}" class="img-thumbnail mt-2" width="120" height="120" 
                         style="object-fit:cover; border-radius:8px;">`
                );
            }

            $("#user-modal-label").text("Edit User");
            $("#user-modal").modal("show");
        }).fail(function () {
            Swal.fire("Error!", "Gagal mengambil data user!", "error");
        });
    });

    $("#save-user-btn").click(function () {
        const id = $("#user-id").val();
        const url = id ? "/users/" + id : "/users";
        const method = id ? "POST" : "POST"; 
        const formData = new FormData($("#user-form")[0]);
        if (id) formData.append("_method", "PUT");

        const btn = $(this);
        btn.prop("disabled", true);
        btn.find(".save-text").text("Saving...");
        btn.find(".spinner-border").removeClass("d-none");

        $.ajax({
            url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $("#user-modal").modal("hide");
                table.ajax.reload(null, false);
                Swal.fire("Berhasil!", res.message, "success");
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $(".is-invalid").removeClass("is-invalid");
                    $(".invalid-feedback").text("");
                    $.each(errors, function (key, msg) {
                        const input = $("#" + key);
                        input.addClass("is-invalid");
                        input.siblings(".invalid-feedback").text(msg[0]);
                    });
                    Swal.fire("Gagal!", "Periksa kembali input form.", "error");
                } else {
                    Swal.fire("Error!", xhr.responseText, "error");
                }
            },
            complete: function () {
                btn.prop("disabled", false);
                btn.find(".save-text").text("Save");
                btn.find(".spinner-border").addClass("d-none");
            }
        });
    });

    $(document).on("click", ".delete-btn", function () {
        const id = $(this).data("id");

        Swal.fire({
            title: "Yakin mau hapus?",
            text: "Data user ini akan dihapus permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/users/" + id,
                    type: "DELETE",
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire("Terhapus!", res.message, "success");
                    },
                    error: function (xhr) {
                        Swal.fire("Gagal!", xhr.responseText, "error");
                    }
                });
            }
        });
    });
});
