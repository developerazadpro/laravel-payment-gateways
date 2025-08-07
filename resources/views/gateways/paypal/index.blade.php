<!-- resources/views/paypal/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>PayPal Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5 bg-light">

<div class="container">
    <h2 class="mb-4">Pay with PayPal</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('paypal.checkout') }}" method="GET">
        <div class="mb-3">
            <label for="amount" class="form-label">Enter Amount (USD):</label>
            <input type="number" name="amount" id="amount" value="10.00" step="0.01" min="0.01" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Pay Now with PayPal
        </button>
    </form>
</div>

</body>
</html>
