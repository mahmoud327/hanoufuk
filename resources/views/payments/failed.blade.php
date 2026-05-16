<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #dc3545;
            font-family: 'Arial', sans-serif;
            color: white;
        }
        .container {
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }
        .error-icon {
            font-size: 80px;
            margin: 20px 0;
            color: rgba(255, 255, 255, 0.8);
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        h1 {
            font-size: 2.5em;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        p {
            font-size: 1.5em;
            margin: 10px 0;
        }
        .retry-btn {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 1em;
            color: #dc3545;
            background-color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .retry-btn:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="error-icon">✖</div>
    <h1>Payment Failed</h1>
    <p>We were unable to process your payment.</p>
    <p>Please try again or contact support if the issue persists.</p>
    <button class="retry-btn" onclick="window.location.reload();">Retry Payment</button>
</div>
</body>
</html>
