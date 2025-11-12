$(function () {
    const productOptions = productsData.map(p => `<option value="${p.id}">${p.name}</option>`).join('');

    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
    });

    const table = $("#datatable").DataTable({
        processing: true,
        serverSide: true,
        ajax: $("#datatable").data("url"),
        order: [[0, "asc"]],
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex", orderable: false, searchable: false },
            { data: "adjustment_number", name: "adjustment_number" },
            { data: "adjustment_date", name: "adjustment_date" },
            { data: "total", name: "total" },
            { data: "description", name: "description" },
            { data: "warehouse", name: "warehouse" },
            { data: "action", name: "action", orderable: false, searchable: false }
        ]
    });

    function reloadTable() { table.ajax.reload(null,false); }

    function resetForm() {
        $("#adjustmentForm")[0].reset();
        $("#adjustment_id").val("");
        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("");
        $("#productsTable tbody").empty();
        $("#preview").hide();
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        $("#productsTable tbody tr.product-row").each(function(){
            const qty = parseFloat($(this).find("input[name*='quantity']").val()) || 0;
            total += qty;
        });
        $("input[name='total']").val(total);
    }

    $("#addAdjustmentBtn").click(() => {
        resetForm();
        $("#adjustmentModal .modal-title").text("Add Adjustment");
        $("#saveBtn").prop("disabled", false).html('<i class="fa fa-save"></i> Save');
        $("#adjustmentModal").modal("show");
    });

    function addProductRow(item = null) {
        const productId = item ? item.product_id : "";
        const quantity = item ? item.quantity : "";

        $("#productsTable tbody").append(`
            <tr class="product-row">
                <td>
                    <select name="products[][product_id]" class="form-control" required>
                        <option value="" disabled ${!productId ? "selected" : ""}>Pilih produk</option>
                        ${productOptions}
                    </select>
                </td>
                <td><input type="number" name="products[][quantity]" class="form-control qtyInput" value="${quantity}" required></td>
                <td><button type="button" class="btn btn-sm btn-danger removeRow">x</button></td>
            </tr>
        `);

        if(productId) $("#productsTable tbody select").last().val(productId);
        calculateTotal();
    }


    $("#addRow").click(() => addProductRow());

    $(document).on("input", ".qtyInput", calculateTotal);

    $(document).on("click", ".removeRow", function(){ 
        $(this).closest("tr").remove(); 
        calculateTotal();
    });

    $("#adjustmentForm").submit(function(e){
        e.preventDefault();
        const id = $("#adjustment_id").val();
        const btn = $("#saveBtn");
        btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        const formData = new FormData();
        formData.append("adjustment_number", $("input[name='adjustment_number']").val());
        formData.append("adjustment_date", $("input[name='adjustment_date']").val());
        formData.append("description", $("textarea[name='description']").val());
        formData.append("total", $("input[name='total']").val());
        formData.append("warehouse_id", $("select[name='warehouse_id']").val());

        $("#productsTable tbody tr.product-row").each(function(index){
            const productId = $(this).find("select").val();
            const quantity = $(this).find("input[name*='quantity']").val();

            formData.append(`products[${index}][product_id]`, productId);
            formData.append(`products[${index}][quantity]`, quantity);
        });


        if(id) formData.append("_method", "PUT");

        $.ajax({
            url: id ? `/adjustments/${id}` : `/adjustments`,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                $("#adjustmentModal").modal("hide");
                $("#datatable").DataTable().ajax.reload(null, false);
                Swal.fire("Berhasil!", res.message, "success");
            },
            error: function(xhr){
                if(xhr.status === 422){
                    const errors = xhr.responseJSON.errors;
                    $(".is-invalid").removeClass("is-invalid");
                    $(".invalid-feedback").text("");
                    $.each(errors, function(key, msg){
                        $(`[name='${key}'], [name^='${key}']`).addClass("is-invalid").siblings(".invalid-feedback").text(msg[0]);
                    });
                } else {
                    Swal.fire("Error!", "Terjadi kesalahan server.", "error");
                }
            },
            complete: function(){
                btn.prop("disabled", false).html('<i class="fa fa-save"></i> Save');
            }
        });
    });

    $(document).on("click",".edit", function(){
        const id = $(this).data("id");
        $.get(`/adjustments/${id}/edit`, function(data){
            resetForm();
            $("#adjustment_id").val(data.id);
            $("input[name='adjustment_number']").val(data.adjustment_number);
            $("input[name='adjustment_date']").val(data.adjustment_date);
            $("input[name='total']").val(data.total);
            $("textarea[name='description']").val(data.description);
            $("select[name='warehouse_id']").val(data.warehouse_id);

            if(data.details){
                data.details.forEach(item => addProductRow(item));
            }

            $("#adjustmentModal .modal-title").text("Edit Adjustment");
            $("#saveBtn").html('<i class="fa fa-save"></i> Perbarui');
            $("#adjustmentModal").modal("show");
        }).fail(()=>{ Swal.fire("Error!","Gagal mengambil data adjustment!","error"); });
    });

    $(document).on("click",".delete", function(){
        const id = $(this).data("id");
        const btn = $(this);
        const originalHtml = btn.html();
        Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data ini akan hilang permanen!",
            icon: "warning",
            showCancelButton:true,
            confirmButtonText:"Ya, hapus!",
            cancelButtonText:"Batal"
        }).then(result => {
            if(!result.isConfirmed) return;
            btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Menghapus...');
            $.ajax({
                url: `/adjustments/${id}`,
                type: "DELETE",
                success: () => { reloadTable(); Swal.fire("Terhapus!","Adjustment berhasil dihapus","success"); },
                error: () => { Swal.fire("Gagal!","Terjadi kesalahan saat menghapus","error"); },
                complete: () => { btn.prop("disabled", false).html(originalHtml); }
            });
        });
    });
});
