$(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
    });

    if ($.fn.DataTable.isDataTable("#datatable")) {
        $("#datatable").DataTable().clear().destroy();
    }

    const table = $("#datatable").DataTable({
        processing: true,
        serverSide: true,
        ajax: $("#datatable").data("url") || "/products/data",
        order: [[0, "asc"]],
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex", orderable: false, searchable: false },
            { data: "product_code", name: "product_code" },
            { data: "name", name: "name" },
            { data: "category", name: "category" },
            { data: "unit", name: "unit" },
            { data: "base_stock", name: "base_stock" },
            { data: "status_active", name: "status_active" },
            { data: "action", name: "action", orderable: false, searchable: false }
        ],
        language: {
            processing:
                '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
        }
    });

    function reloadTable() {
        table.ajax.reload(null, false);
    }

    setInterval(() => {
        reloadTable();
    }, 30000);

    function resetForm() {
        $("#productForm")[0].reset();
        $("#product_id").val("");
        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("");
        $("#preview").hide();
    }

    $("#image").on("change", function () {
        const file = this.files[0];
        if (!file) return $("#preview").hide();

        const reader = new FileReader();
        reader.onload = (e) => {
            $("#preview")
                .attr("src", e.target.result)
                .show()
                .css({
                    width: "120px",
                    height: "120px",
                    objectFit: "cover",
                    borderRadius: "8px"
                });
        };
        reader.readAsDataURL(file);
    });

    $("#btn-add").click(() => {
        resetForm();
        $("#productModalLabel").text("Add Produk");
        $("#saveBtn").prop("disabled", false)
            .html('<i class="fa fa-save"></i> Save');
        $("#productModal").modal("show");
    });

    $("#productForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#product_id").val();
        const url = id ? `/products/${id}` : `/products`;
        const formData = new FormData(this);
        if (id) formData.append("_method", "PUT");

        const btn = $("#saveBtn");
        btn.prop("disabled", true)
            .html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $("#productModal").modal("hide");

                table.row.add(res.data).draw(false);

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
                } else {
                    Swal.fire("Error!", "Terjadi kesalahan pada server.", "error");
                }
            },
            complete: function () {
                btn.prop("disabled", false)
                    .html('<i class="fa fa-save"></i> Save');
            }
        });
    });

    $(document).on("click", ".edit", function () {
        const id = $(this).data("id");

        $.get(`/products/${id}/edit`, function (data) {
            resetForm();
            $("#product_id").val(data.id);
            $("#name").val(data.name);
            $("#category_id").val(data.category_id);
            $("#base_unit_id").val(data.base_unit_id);
            $("#base_stock").val(data.base_stock);
            $("#description").val(data.description);
            $("#status_active").val(data.status_active ? 1 : 0);

            if (data.image) {
                $("#preview")
                    .attr("src", "/storage/" + data.image)
                    .show()
                    .css({
                        width: "120px",
                        height: "120px",
                        objectFit: "cover",
                        borderRadius: "8px"
                    });
            }

            $("#productModalLabel").text("Edit Produk");
            $("#saveBtn").html('<i class="fa fa-save"></i> Perbarui');
            $("#productModal").modal("show");
        }).fail(() => {
            Swal.fire("Error!", "Gagal mengambil data produk!", "error");
        });
    });

    $(document).on("click", ".delete", function () {
        const id = $(this).data("id");
        const btn = $(this);
        const originalHtml = btn.html();

        Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data ini akan hilang permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (!result.isConfirmed) return;

            btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i>');

            $.ajax({
                url: `/products/${id}`,
                type: "DELETE",
                success: function (res) {
                    reloadTable();
                    Swal.fire("Terhapus!", res.message, "success");
                },
                error: function () {
                    Swal.fire("Gagal!", "Terjadi kesalahan saat menghapus.", "error");
                },
                complete: function () {
                    btn.prop("disabled", false).html(originalHtml);
                }
            });
        });
    });
});
