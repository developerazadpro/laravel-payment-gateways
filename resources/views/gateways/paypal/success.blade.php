<!-- resources/views/paypal/success.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5 bg-success-subtle text-dark">

<div class="container">
    <h2 class="text-success">✅ Payment Successful!</h2>

    <p><strong>Transaction ID:</strong> {{ $response['id'] }}</p>
    <p><strong>Status:</strong> {{ $response['status'] }}</p>
    <p><strong>Payer Name:</strong> {{ $response['payer']['name']['given_name'] ?? '' }} {{ $response['payer']['name']['surname'] ?? '' }}</p>
    <p><strong>Email:</strong> {{ $response['payer']['email_address'] ?? '' }}</p>

    <h5 class="mt-4">Order Summary:</h5>
    <ul>
        @foreach ($response['purchase_units'] as $unit)
            <li><strong>Amount:</strong> {{ $unit['amount']['value'] }} {{ $unit['amount']['currency_code'] }}</li>
        @endforeach
    </ul>

    <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Back to Home</a>
</div>

</body>
</html>
