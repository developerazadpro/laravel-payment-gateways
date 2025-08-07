<!-- resources/views/paypal/cancel.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5 bg-warning-subtle text-dark">

<div class="container">
    <h2 class="text-warning">⚠️ Payment Cancelled</h2>
    <p>You cancelled the PayPal payment.</p>

    <a href="{{ route('paypal.create') }}" class="btn btn-primary mt-3">Try Again</a>
</div>

</body>
</html>
