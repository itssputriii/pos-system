<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $sale->order_number }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="shortcut icon" href="../assets/images/favicon.ico" />
    <link rel="stylesheet" href="{{ asset('css/receipt.css') }}">
</head>
<body> 
    <div class="receipt">
        <h4>Sakura Kitchen</h4>
        <div class="header-info">
            Jl. Sakura No.98, Seoul<br>
            Phone: 0878 5124 9212<br>
            skchen@sakurakitchen.com
        </div>

        <div class="divider"></div>

        <p>Order No: <strong>{{ $sale->order_number }}</strong></p>
        <p>Date: {{ $sale->transaction_time }}</p>
        <p>Cashier: {{ $sale->cash->name ?? '-' }}</p>
        <p>Customer: {{ $sale->customer_name }}</p>
        <p>Payment Method: {{ ucfirst($sale->type_payment) }}</p>

        <div class="divider"></div>

        @if($sale->orderItems && $sale->orderItems->count() > 0)
            @foreach ($sale->orderItems as $item)
                <p>
                    {{ $item->product->name ?? '-' }}<br>
                    {{ $item->quantity }} × Rp {{ number_format($item->order_price ?? 0, 0, ',', '.') }}
                    <span class="float-end">
                        Rp {{ number_format(($item->quantity ?? 0) * ($item->order_price ?? 0), 0, ',', '.') }}
                    </span>
                </p>
            @endforeach
        @else
            <p class="text-muted">No items in this order.</p>
        @endif

        <div class="divider"></div>

        <p>Subtotal:<span class="float-end">Rp {{ number_format($sale->total_cost_before, 0, ',', '.') }}</span></p>
        <p>Discount:<span class="float-end">Rp {{ number_format($sale->amount_discount, 0, ',', '.') }}</span></p>
        <p><strong>Total:<span class="float-end">Rp {{ number_format($sale->total_cost, 0, ',', '.') }}</span></strong></p>
        <p>Payment:<span class="float-end">Rp {{ number_format($sale->input_payment, 0, ',', '.') }}</span></p>
        <p>Change:<span class="float-end">Rp {{ number_format($sale->return_payment, 0, ',', '.') }}</span></p>

        <div class="divider"></div>
        <div class="footer">Thank you for your purchase!</div>

        <div class="text-center mt-3 d-flex justify-content-center gap-2">
            <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
        </div>
    </div>
</body>
</html>
