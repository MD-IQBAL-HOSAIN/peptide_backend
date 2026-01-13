<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <style>
        /* CSS for Cancel Page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        header {
            background-color: #343a40;
            color: white;
            padding: 10px 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
        }
        .container {
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        .cancel-box {
            background-color: #f8d7da;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .cancel-box h1 {
            color: #dc3545;
            font-size: 30px;
        }
        .cancel-box p {
            font-size: 18px;
            color: #721c24;
        }
        .btn {
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            display: inline-block;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px;
            position: absolute;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

<header>
    <h1>Payment Gateway</h1>
</header>

<div class="container">
    <div class="cancel-box">
        <h1>Payment Failed!</h1>
        <p>Something went wrong during payment. Please try again.</p>
        <p>If the issue persists, feel free to contact us for assistance.</p>
        <a href="{{ url('api/checkout') }}" class="btn btn-danger">Retry Payment</a>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2025 Payment Gateway, All Rights Reserved.</p>
</footer>

</body>
</html>
