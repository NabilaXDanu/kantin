<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Order Confirmation</h1>
    <p>Dear {{ $order->user->name }},</p>
    <p>Thank you for your order at Modern Canteen! Your order #{{ $order->id }} has been received.</p>

    <h2>Order Details</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="border: 1px solid #ddd; padding: 8px;">Product</th>
                <th style="border: 1px solid #ddd; padding: 8px;">Price</th>
                <th style="border: 1px solid #ddd; padding: 8px;">Quantity</th>
                <th style="border: 1px solid #ddd; padding: 8px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->product ? $item->product->name : 'Product not available' }}</td>
                    <td style="border: 1px solid #ddd; padding: 8px;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td style="border: 1px solid #ddd; padding: 8px;">{{ $item->quantity }}</td>
                    <td style="border: 1px solid #ddd; padding: 8px;">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="border: 1px solid #ddd; padding: 8px; text-align: right;"><strong>Total:</strong></td>
                <td style="border: 1px solid #ddd; padding: 8px;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
    <p><strong>Order Status:</strong> {{ ucfirst($order->status) }}</p>

    <p>You can view your order details at any time in your account: <a href="{{ route('orders.show', $order) }}">View Order</a></p>

    <p>Thank you for choosing Modern Canteen!</p>
</body>
</html>