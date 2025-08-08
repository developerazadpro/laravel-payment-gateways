<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let seconds = {{ $redirectSeconds }};
            const countdown = document.getElementById("countdown");

            // Update countdown text every second
            const timer = setInterval(() => {
                seconds--;
                countdown.textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(timer);
                    window.location.href = "/";
                }
            }, 1000);
        });
    </script>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-md text-center">
        <svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <h1 class="text-2xl font-bold text-green-600 mb-2">Payment Successful!</h1>
        <p class="text-gray-600 mb-4">Thank you for your purchase.</p>
        <p class="text-sm text-gray-500">Redirecting to homepage in <span id="countdown">{{ $redirectSeconds }}</span> seconds...</p>
    </div>
</body>
</html>
