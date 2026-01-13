<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <style>
        /* CSS for Success Page */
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

        .success-box {
            background-color: #d4edda;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .success-box h1 {
            color: #28a745;
            font-size: 30px;
        }

        .success-box p {
            font-size: 18px;
            color: #155724;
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

        .btn-success {
            background-color: #28a745;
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
        <div class="success-box">
            <h1>Payment Successful!</h1>
            <p>Your order has been successfully placed.</p>
            <p>Thank you for your purchase. We will process your order shortly.</p>
        </div>
    </div>

</body>

</html>
