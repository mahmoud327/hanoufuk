<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Apple Pay Checkout</title>
    <link rel="stylesheet" href="https://tap-sdks.b-cdn.net/apple-pay/build-1.1.2/main.css" />
    <script src="https://tap-sdks.b-cdn.net/apple-pay/build-1.1.2/main.js"></script>
    <style>
        /* Basic reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            text-align: center;
            padding: 2rem;
            max-width: 400px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h1 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 1rem;
        }
        p {
            color: #555;
            margin-bottom: 2rem;
            font-size: 1rem;
        }
        #apple-pay-button {
            margin-top: 20px;
        }
        /* Optional footer styling */
        .footer {
            margin-top: 1.5rem;
            color: #888;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Secure Apple Pay Checkout</h1>
    <p>Use Apple Pay for a fast, easy, and secure payment experience.</p>
    <div id="apple-pay-button"></div>
    <div class="footer">
        <p>Powered by Apple Pay & Tap Payments</p>
    </div>
</div>

<script type="text/javascript">
    const { render, abortApplePaySession } = window.TapApplepaySDK;
    const successCallbackUrl = "{{ route('callback-applePayBooking') }}";
    render(
        {
            debug: true,
            scope: 'TapToken',
            publicKey: 'pk_live_ojBrkNnZ235cMgefKyThGUqp',
            environment: 'production',
            merchant: {
                domain: 'aman.glowing.app',
                id: '42551554'
            },
            acceptance: {
                supportedBrands: ['mada','masterCard', 'visa']
            },
            features: {
                supportsCouponCode: true,
                shippingContactFields: ['name', 'phone', 'email']
            },
            transaction: {
                currency: 'SAR',
                amount: '{{request()->total ?? 100}}',
            },
            customer: {
                name: [
                    {
                        locale: 'en',
                        first: "{{request()->name ?? "name"}}",
                        last: 'tester',
                        middle: '{{request()->name ?? "name"}}'
                    }
                ],
                contact: {
                    email: '{{request()->customer_email??"test@gmail.com"}}',
                    phone: {
                        number: '{{request()->phone_number??"100000000"}}',
                        countryCode: '+966'
                    }
                }
            },
            interface: {
                locale: 'en',
                theme: 'dark',
                type: 'buy',
                edges: 'curved'
            },
            onCancel: () => {
                let transactionData = JSON.stringify(data)
                let user_id = "{{ request()->user_id }}";
                let order_id = "{{ request()->order_id }}"
                let total = "{{ request()->total }}"

                const params = new URLSearchParams({
                    status: 'error',
                    data: transactionData,
                    transactionId: data.id,
                    user_id: user_id,
                    total: total,
                    order_id: order_id,
                    type: "applePay",
                });
                window.location.href = `${successCallbackUrl}?${params.toString()}`;
            },
            onError: (error) => {
                let transactionData = JSON.stringify(data)
                let user_id = "{{ request()->user_id }}";
                let order_id = "{{ request()->order_id }}"
                let total = "{{ request()->total }}"

                const params = new URLSearchParams({
                    status: 'error',
                    data: transactionData,
                    transactionId: data.id,
                    user_id: user_id,
                    total: total,
                    order_id: order_id,
                    type: "applePay",
                });
                window.location.href = `${successCallbackUrl}?${params.toString()}`;
            },
            onReady: () => {
                console.log('onReady');
            },
            onSuccess: async (data, event) => {
                let transactionData = JSON.stringify(data)
                let user_id = "{{ request()->user_id }}";
                let order_id = "{{ request()->order_id }}"
                let total = "{{ request()->total }}"

                const params = new URLSearchParams({
                    status: 'success',
                    data: transactionData,
                    transactionId: data.id,
                    user_id: user_id,
                    total: total,
                    order_id: order_id,
                    type: "applePay",
                });
                window.location.href = `${successCallbackUrl}?${params.toString()}`;
            },
            onMerchantValidation: (status) => {
                console.log('onMerchantValidation', status);
            },
            onPaymentMethodSelected: async (paymenMethod) => {
                return {
                    newTotal: {
                        label: 'Glowing',
                        amount: '{{request()->total ?? 10}}',
                    }
                }
            },
            onShippingMethodSelected: async (shippingMehod) => {
                return {
                    newTotal: {
                        label: 'Glowing',
                        amount: '20.00'
                    }
                }
            },
            onShippingContactSelected: async (shippingContact) => {
                return {
                    newTotal: {
                        label: 'Glowing',
                        amount: '20'
                    }
                }
            },
        },
        'apple-pay-button'
    )
</script>
</body>
</html>
