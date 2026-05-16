<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STC Pay Code Confirmation</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .confirmation-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .confirmation-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
        }
        .confirmation-text {
            text-align: center;
            font-size: 16px;
            color: #6c757d;
        }
        .form-group {
            margin-top: 20px;
        }
        .btn-submit {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }
        .btn-submit:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .error-message {
            color: red;
            margin-top: 10px;
        }
        @media only screen and (max-width: 768px) {
            .confirmation-container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="confirmation-container">
    <h2 class="confirmation-title">Confirm STC Pay Code</h2>
    <p class="confirmation-text">Please enter the 4-digit STC Pay code sent to your mobile number.</p>

    <form id="stcPayForm" method="post" action="{{route('callback')}}">
        <div class="form-group">
            <label for="stcCode">STC Pay Code</label>
            <input required type="number" class="form-control" name="otp" placeholder="Enter 4-digit code" maxlength="6">
        </div>
        <input type="hidden" class="form-control" name="charge_id" value="{{request()->charge_id}}">
        <input type="hidden" class="form-control" name="type" value="stc">
       @if(request()->has('otp_error'))
            <p class="error-message">{{ request()->otp_error }}</p>
        @endif
        <button type="submit" class="btn btn-submit w-100 mt-3">Submit</button>
    </form>
</div>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
