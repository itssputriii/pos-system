$(document).ready(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
    });

    var table = $("#purchases-table").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/purchases/data",
            type: "GET",
            error: function (xhr) {
                console.error("❌ Error DataTables:", xhr.responseText);
            },
        },
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex", orderable: false, searchable: false },
            { data: "purchase_date", name: "purchase_date" },
            { data: "purchase_number", name: "purchase_number" },
            { data: "supplier_name", name: "supplier_name" },
            { data: "total_cost", name: "total_cost" },
            { data: "status", name: "status" },
            { data: "type_payment", name: "type_payment" },
            { data: "action", name: "action", orderable: false, searchable: false },
        ]
    });

    $("#btn-add").click(function () {
        $("#purchaseForm")[0].reset();
        $("#purchase_id").val("");
        $("#purchaseModalLabel").text("Add Purchase");
        $("#purchaseModal").modal("show");
    });

    $("#purchaseForm").submit(function (e) {
        e.preventDefault();

        let id = $("#purchase_id").val();
        let url = id ? `/purchases/${id}` : "/purchases";
        let type = id ? "PUT" : "POST";

        let $btn = $("#btn-save");
        let oldText = $btn.html();

        $btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: type,
            data: $(this).serialize(),
            success: function (res) {
                $("#purchaseModal").modal("hide");
                table.ajax.reload();
                Swal.fire("Berhasil!", res.message, "success");
            },
            error: function (xhr) {
                let msg = "Terjadi kesalahan pada server";
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        msg = Object.values(errors)
                            .map(e => e.join("<br>"))
                            .join("<br>");
                    }
                }
                Swal.fire("Gagal!", msg, "error");
            },
            complete: function () {
                $btn.prop("disabled", false).html(oldText);
            }
        });
    });

    $(document).on("click", ".edit-btn", function () {
        let id = $(this).data("id");
        $.get(`/purchases/${id}/edit`, function (res) {
            $("#purchaseModalLabel").text("Edit Purchase");
            $("#purchase_id").val(res.id);
            $("#purchase_date").val(res.purchase_date);
            $("#purchase_number").val(res.purchase_number);
            $("#supplier_id").val(res.supplier_id);
            $("#total_cost").val(res.total_cost);
            $("#status").val(res.status);
            $("#type_payment").val(res.type_payment);
            $("#description").val(res.description);
            $("#purchaseModal").modal("show");
        });
    });

    $(document).on("click", ".delete-btn", function () {
        let id = $(this).data("id");
        Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data ini akan hilang permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/purchases/${id}`,
                    type: "DELETE",
                    success: function (res) {
                        table.ajax.reload();
                        Swal.fire("Terhapus!", res.message, "success");
                    },
                    error: function () {
                        Swal.fire("Gagal!", "Tidak bisa menghapus data", "error");
                    }
                });
            }
        });
    });
});
