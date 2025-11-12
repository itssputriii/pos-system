 $(document).ready(function () {
    let cart = [];
    let orderNumber = null;

    $('#search-product').on('keyup', function () {
        const keyword = $(this).val().toLowerCase().trim();

        $('.product-card').each(function () {
            const name = $(this).find('.product-name').text().toLowerCase();
            if (name.includes(keyword)) {
                $(this).closest('.col-md-3, .col-sm-4, .col-6').show();
            } else {
                $(this).closest('.col-md-3, .col-sm-4, .col-6').hide();
            }
        });
    });

    function generateOrderNumber() {
        const date = new Date();
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        const rand = String(Math.floor(Math.random() * 10000)).padStart(4, '0');
        return `ORD-${y}${m}${d}-${rand}`;
    }

    $('.add-to-cart').on('click', function () {
        const productCard = $(this).closest('.product-card');
        const id = productCard.data('id');
        const name = productCard.find('.product-name').text();
        const price = parseInt(productCard.data('price')) || 0;
        const image = productCard.find('.product-image').attr('src');

        if (!orderNumber) {
            orderNumber = generateOrderNumber();
            $('#cart-list').before(`
                <div class="alert alert-info d-flex justify-content-between align-items-center" id="order-number-display">
                    <div>Nomor Pesanan: <strong>${orderNumber}</strong></div>
                    <div id="cart-item-count">0 item</div>
                </div>
            `);
        }

        const existing = cart.find(item => item.id === id);
        if (existing) existing.quantity++;
        else cart.push({ id, name, price, image, quantity: 1 });

        renderCart();
        updateTotals();
    });

 function renderCart() {
    const cartList = $('#cart-list');
    cartList.empty(); 

    if (cart.length === 0) {
        cartList.append(`
            <div id="empty-cart-message" class="text-center text-muted py-3 border rounded bg-light">
                <em>Cart is empty</em>
            </div>
        `);
        $('#checkout-btn').prop('disabled', true);
        if(orderNumber) $('#cart-item-count').text('0 item');
        return;
    }

    $('#checkout-btn').prop('disabled', false);
    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;

        cartList.append(`
            <div class="cart-item d-flex align-items-center mb-2 p-2 border rounded" data-index="${index}">
                <img src="${item.image}" alt="${item.name}" class="cart-item-image img-thumbnail me-2" style="width:50px;height:50px;object-fit:cover;">
                <div class="d-flex flex-grow-1 justify-content-between align-items-center">

                    <span class="cart-item-name text-truncate me-2" 
                          style="max-width: 120px; font-size: 0.85rem; line-height:1.2;" 
                          title="${item.name}">
                        ${item.name}
                    </span>

                    <div class="btn-group btn-group-sm me-2" role="group">
                        <button class="btn btn-outline-secondary btn-decrease">-</button>
                        <button class="btn btn-outline-light" 
                            style="width: 30px; color: black; background-color: #f8f9fa; border-color: #ced4da;" disabled>
                            ${item.quantity}
                        </button>
                        <button class="btn btn-outline-secondary btn-increase">+</button>
                    </div>

                        <span class="cart-item-price fw-bold me-2" style="font-size: 0.85rem; min-width:70px; text-align:right;">
                            Rp ${subtotal.toLocaleString('id-ID')}
                        </span>

                        <button class="btn btn-sm btn-outline-danger btn-remove-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `);
        });

        updateCartItemCount();
    }

    function updateCartItemCount() {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        $('#cart-item-count').text(`${totalItems} item`);
    }

    function updateChange() {
        const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
        const discountPercent = parseFloat($('#discount').val()) || 0;
        const discountAmount = subtotal * (discountPercent / 100);
        const total = subtotal - discountAmount;
        const payment = parseFloat($('#payment').val()) || 0;
        const change = payment - total;

        if (change < 0 || !payment) {
            $('#change').text(`Rp ${change.toLocaleString('id-ID')}`).removeClass('text-success').addClass('text-danger');
        } else {
            $('#change').text(`Rp ${change.toLocaleString('id-ID')}`).removeClass('text-danger').addClass('text-success');
        }
    }

    function updateTotals() {
        const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
        const discountPercent = parseFloat($('#discount').val()) || 0;
        const discountAmount = subtotal * (discountPercent / 100);
        const total = subtotal - discountAmount;

        $('#cart-subtotal').text(`Rp ${subtotal.toLocaleString('id-ID')}`);
        $('#discount-amount').text(`Rp ${discountAmount.toLocaleString('id-ID')}`);
        $('#cart-total').text(`Rp ${total.toLocaleString('id-ID')}`);

        updateChange();
    }

    $(document).on('click', '.btn-increase', function () {
        const index = $(this).closest('.cart-item').data('index');
        cart[index].quantity++;
        renderCart();
        updateTotals();
    });

    $(document).on('click', '.btn-decrease', function () {
        const index = $(this).closest('.cart-item').data('index');
        if (cart[index].quantity > 1) cart[index].quantity--;
        else cart.splice(index, 1);
        renderCart();
        updateTotals();
    });

    $(document).on('change', '.cart-item-quantity', function () {
        const index = $(this).closest('.cart-item').data('index');
        const qty = parseInt($(this).val());
        if (qty > 0) cart[index].quantity = qty;
        renderCart();
        updateTotals();
    });

    $(document).on('click', '.btn-remove-item', function () {
        const index = $(this).closest('.cart-item').data('index');
        cart.splice(index, 1);
        renderCart();
        updateTotals();
    });

    $('#clear-cart').on('click', function () {
        Swal.fire({
            title: 'Kosongkan Keranjang?',
            text: 'Semua item akan dihapus dari keranjang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, kosongkan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                cart = [];
                orderNumber = null;
                $('#order-number-display').remove();
                renderCart();
                $('#discount').val(0);
                $('#payment').val(0);
                updateTotals(); 

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Keranjang telah dikosongkan.',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    });

    $('#discount').on('input', updateTotals);
    $('#payment').on('input', updateChange);

    $('#checkout-btn').on('click', function () {
        const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
        const discountPercent = parseFloat($('#discount').val()) || 0;
        const discountAmount = subtotal * (discountPercent / 100);
        const total = subtotal - discountAmount;
        const payment = parseFloat($('#payment').val()) || 0;
        const change = payment - total;

        if (payment < total) {
             Swal.fire('Pembayaran Kurang', 'Jumlah pembayaran tidak mencukupi total belanja.', 'warning');
             return;
        }

        $('#summary-subtotal').text(`Rp ${subtotal.toLocaleString('id-ID')}`);
        $('#summary-discount').text(`Rp ${discountAmount.toLocaleString('id-ID')}`);
        $('#summary-total').text(`Rp ${total.toLocaleString('id-ID')}`);
        $('#summary-payment').text(`Rp ${payment.toLocaleString('id-ID')}`);
        $('#summary-change').text(`Rp ${change.toLocaleString('id-ID')}`);

        $('#checkoutModal').modal('show');
    });

    $('#confirm-checkout').on('click', function () {
        Swal.fire({
            title: 'Konfirmasi Checkout',
            text: 'Apakah kamu yakin ingin menyelesaikan transaksi ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Checkout!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                prosesCheckout();
            }
        });
    });

    function prosesCheckout() {
        const cashId = $('#cash_id').val();
        const typePayment = $('#type_payment').val();
        const customerId = $('#customer_id').val() || null;
        let customerName = $('#customer_id option:selected').text()?.trim() || '';

        if (!customerId || !customerName || /^(pilih|select|general)/i.test(customerName)) {
            customerName = 'General';
        }

        const subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
        const discountPercent = parseFloat($('#discount').val()) || 0;
        const discountAmount = subtotal * (discountPercent / 100);
        const total = subtotal - discountAmount;
        const payment = parseFloat($('#payment').val()) || 0;
        const change = payment - total;

        if (!cashId) {
            Swal.fire('Warning', 'Please select a cash register!', 'warning');
            return;
        }

        if (!typePayment) {
            Swal.fire('Warning', 'Please select payment method!', 'warning');
            return;
        }

        if (payment < total) {
            Swal.fire('Pembayaran Kurang', 'Jumlah pembayaran tidak mencukupi. Transaksi dibatalkan.', 'error');
            return;
        }

        const btn = $('#confirm-checkout');
        const original = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm"></span> Processing...');
        btn.prop('disabled', true);

        $.ajax({
            url: '/sales',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                customer_id: customerId || null,
                customer_name: customerName,
                cash_id: cashId,
                type_payment: typePayment,
                percent_discount: discountPercent,
                amount_discount: discountAmount,
                input_payment: payment,
                return_payment: change,
                total_cost: total, 
                total_cost_before: subtotal, 
                items: cart.map(i => ({
                    product_id: i.id,
                    quantity: i.quantity,
                    order_price: i.price,
                    subtotal: (i.price * i.quantity)
                }))
            },
            success: function (res) {
                $('#checkoutModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Transaction Successful!',
                    text: 'Order has been saved.',
                    confirmButtonText: 'View Receipt',
                    showCancelButton: true,
                    cancelButtonText: 'New Transaction',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open(`/sales/print/${res.order_id}`, '_blank');
                    }
                    cart = [];
                    orderNumber = null;
                    $('#order-number-display').remove();
                    renderCart();
                    $('#discount').val(0);
                    $('#payment').val(0);
                    updateTotals();
                });
            },
            error: function (err) {
                console.error(err);
                let errorMsg = 'An error occurred while saving the transaction!';
                if (err.responseJSON && err.responseJSON.message) {
                    errorMsg = err.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Failed!',
                    text: errorMsg,
                });
            },
            complete: function () {
                btn.html(original);
                btn.prop('disabled', false);
            }
        });
    }

    function showReceipt(orderId) { 
        $.ajax({
            url: `/sales/${orderId}`, 
            type: 'GET',
            success: function (res) {
                $('#receipt-content').html(html);
                $('#receiptModal').modal('show');
            },
            error: function (err) {
                Swal.fire('Gagal!', 'Gagal memuat data struk!', 'error');
            }
        });
    }

    renderCart();
    updateTotals();
});