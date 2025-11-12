$(document).ready(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
    });

    const table = $("#datatable").DataTable({
        processing: true,
        serverSide: true,
        ajax: $("#datatable").data("url"),
        order: [[1, "asc"]],
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex", orderable: false, searchable: false },
            { data: "date", name: "date" },
            { data: "category", name: "category" },
            { data: "cash", name: "cash" },
            { data: "name", name: "name" },
            { data: "amount", name: "amount" },
            { data: "description", name: "description" },
            { data: "image", name: "image", orderable: false, searchable: false },
            { data: "actions", name: "actions", orderable: false, searchable: false },
        ]
    });

    function resetForm() {
        const form = $("#transactionForm")[0];
        form.reset();
        $("#transactionForm").removeData("id");
        $("#imagePreview").attr("src", "").hide();
        $("select[name='transaction_category_id']").val("").trigger("change");
        $("select[name='cash_id']").val("").trigger("change");
    }

    $("#addTransactionBtn").on("click", function () {
        resetForm();
        $("#transactionModal .modal-title").text("Tambah Transaksi");
        $("#saveBtn").html('<i class="fas fa-save me-1"></i> Simpan');
        $("#transactionModal").modal("show");
    });

    $("#transactionForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#transactionForm").data("id");
        const url = id ? `/transactions/${id}` : `/transactions`;
        const method = "POST";

        const formData = new FormData(this);
        if (id) formData.append("_method", "PUT");

        const originalBtn = $("#saveBtn").html();
        $("#saveBtn")
            .prop("disabled", true)
            .html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $("#transactionModal").modal("hide");
                table.ajax.reload(null, false);
                Swal.fire("Berhasil!", res.message, "success");
            },

            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Gagal!",
                    text: "Periksa kembali input atau server error.",
                });
            },
            complete: function () {
                $("#saveBtn")
                    .prop("disabled", false)
                    .html(originalBtn);
            }
        });
    });

    $(document).on("click", ".editBtn", function () {
        const id = $(this).data("id");

        $.ajax({
            url: `/transactions/${id}/edit`,
            type: "GET",
            success: function (data) {
                $("#transactionForm").data("id", id);
                $("input[name='date']").val(data.date);
                $("select[name='transaction_category_id']").val(data.transaction_category_id).trigger("change");
                $("select[name='cash_id']").val(data.cash_id).trigger("change");
                $("input[name='name']").val(data.name);
                $("input[name='amount']").val(data.amount);
                $("textarea[name='description']").val(data.description);

                if (data.image) {
                    $("#imagePreview").attr("src", "/storage/" + data.image).show();
                } else {
                    $("#imagePreview").hide();
                }

                $("#transactionModal .modal-title").text("Edit Transaksi");
                $("#saveBtn").html('<i class="fa fa-save"></i> Perbarui');
                $("#transactionModal").modal("show");
            },
            error: function () {
                Swal.fire("Gagal!", "Tidak dapat memuat data transaksi!", "error");
            }
        });
    });

    $(document).on("click", ".deleteBtn", function () {
        const id = $(this).data("id");
        Swal.fire({
            title: "Yakin ingin menghapus ?",
            text: "Data ini akan hilang permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/transactions/${id}`,
                    type: "DELETE",
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire("Terhapus!", res.message, "success");
                    },
                    error: function () {
                        Swal.fire("Gagal!", "Tidak dapat menghapus transaksi!", "error");
                    }
                });
            }
        });
    });

    $(document).on("click", ".viewBtn", function () {
        const id = $(this).data("id");

        $.ajax({
            url: `/transactions/${id}`,
            type: "GET",
            success: function (data) {
                $("#viewDate").text(data.date || "-");
                $("#viewCategory").text(data.category || "-");
                $("#viewCash").text(data.cash || "-");
                $("#viewName").text(data.name || "-");
                $("#viewAmount").text(data.amount ? "Rp " + new Intl.NumberFormat().format(data.amount) : "-");
                $("#viewDescription").text(data.description || "-");

                if (data.image) {
                    $("#viewImage").attr("src", "/storage/" + data.image).show();
                } else {
                    $("#viewImage").attr("src", "").hide();
                }

                $("#viewTransactionModal").modal("show");
            },
            error: function () {
                Swal.fire("Error!", "Gagal memuat detail transaksi!", "error");
            }
        });
    });

    $("input[name='image']").on("change", function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $("#imagePreview").attr("src", e.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });

    $("#transactionModal").on("hidden.bs.modal", function () {
        resetForm();
    });
});
