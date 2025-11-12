$(document).ready(function () {
    $.ajaxSetup({ headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") } });

    const table = $("#datatable").DataTable({
        processing: true,
        serverSide: true,
        ajax: $("#datatable").data("url"),
        columns: [
            { data: "DT_RowIndex", orderable: false, searchable: false },
            { data: "opname_number" },
            { data: "opname_date" },
            { data: "description" },
            { data: "warehouse" },
            { data: "total_items" }, 
            { data: "action", orderable: false, searchable: false },
        ],

        order: [[1, "desc"]],
    });

    $("#addOpnameBtn").click(() => {
        $("#opnameForm")[0].reset();
        $("#opname_id").val("");
        $("#opnameModalLabel").text("Add Stock Opname");
        $("#btnText").html('<i class="fa fa-save"></i> Save');
        $("#detailTable tbody").empty();
        $("#opnameModal").modal("show");
    });

    $("#addDetailRow").click(() => addDetailRow());

    function addDetailRow(detail = null) {
    let index = $("#detailTable tbody tr").length;
    let options = '<option value="">-- Pilih Produk --</option>';
    products.forEach(p => {
        let selected = detail && p.id == detail.product_id ? 'selected' : '';
        options += `<option value="${p.id}" ${selected}>${p.name}</option>`;
    });

    let systemStock = detail ? detail.system_stock : '';
    let physicalStock = detail ? detail.physical_stock : '';
    let description = detail ? detail.description_detail : '';

    let row = `

        <tr class="align-middle">
        <td>
            <select name="details[${index}][product_id]" class="form-select form-select-sm w-100 product-select" required>
                ${options}
            </select>
        </td>
        <td>
            <input type="number" name="details[${index}][system_stock]" class="form-control form-control-sm text-center stock_system" readonly value="${systemStock}">
        </td>
        <td>
            <input type="number" name="details[${index}][physical_stock]" class="form-control form-control-sm text-center stock_physical" required value="${physicalStock}">
        </td>
        <td>
            <textarea name="details[${index}][description_detail]" class="form-control form-control-sm" placeholder="Contoh: selisih karena kerusakan" rows="2">${description}</textarea>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger removeDetailRow" style="padding:0.25rem 0.5rem; font-weight:bold;">X</button>
        </td>
        </tr>`;
    $("#detailTable tbody").append(row);
    }

    $(document).on("click", ".removeDetailRow", function () {
        $(this).closest("tr").remove();
    });

    $(document).on("change", ".product-select", function () {
        let row = $(this).closest("tr");
        let productId = $(this).val();
        let product = products.find(p => p.id == productId);
        row.find(".stock_system").val(product ? product.base_stock : '');
    });

    $(document).on("click", ".editOpname", function () {
        let id = $(this).data("id");
        $.get("/opname/" + id, function (data) {
            $("#opnameModalLabel").text("Edit Stock Opname");
            $("#opname_id").val(data.id);
            $("#opname_date").val(data.opname_date);
            $("#description").val(data.description);
            $("#warehouse_id").val(data.warehouse_id); 
            $("#btnText").html('<i class="fa fa-save"></i> Save');

            $("#detailTable tbody").empty();
            data.details.forEach(d => addDetailRow(d));

            $("#opnameModal").modal("show");
        });
    });

    $("#saveOpnameBtn").click(function (e) {
        e.preventDefault();
        let formData = new FormData($("#opnameForm")[0]);
        let id = $("#opname_id").val();
        if(id) formData.append('_method', 'PUT');

        let btn = $(this);
        btn.prop("disabled", true);
        $("#loadingSpinner").removeClass("d-none");
        $("#btnText").text("Menyimpan...");

        $.ajax({
            url: id ? "/opname/" + id : "/opname",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                $("#opnameModal").modal("hide");
                table.ajax.reload(null, false);
                Swal.fire({ icon: "success", title: "Berhasil!", text: res.success, timer: 1500, showConfirmButton: false });
            },
            error: function(xhr) {
                let res = xhr.responseJSON;
                if (res && res.errors) {
                    let messages = Object.values(res.errors).map(err => err.join(", ")).join("<br>");
                    Swal.fire({ icon: "error", title: "Validasi Gagal", html: messages });
                } else {
                    Swal.fire({ icon: "error", title: "Terjadi Kesalahan", text: "Coba lagi nanti." });
                }
            },
            complete: function() {
                btn.prop("disabled", false);
                $("#loadingSpinner").addClass("d-none");
                $("#btnText").html(id ? '<i class="fa fa-save"></i> Save' : '<i class="fa fa-save"></i> Save');
            }
        });
    });

    $(document).on("click", ".deleteOpname", function () {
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
                    url: "/opname/" + id,
                    type: "POST",
                    data: { _method: 'DELETE' },
                    success: function(res) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: "success", title: "Dihapus!", text: res.success, timer: 1500, showConfirmButton: false });
                    },
                    error: function() {
                        Swal.fire({ icon: "error", title: "Gagal", text: "Tidak bisa menghapus data." });
                    }
                });
            }
        });
    });
});
 