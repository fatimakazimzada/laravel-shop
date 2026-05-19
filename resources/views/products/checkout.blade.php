<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
</head>

<body style="font-family:Arial;text-align:center;padding:50px;">

<h2>💳 Kartla Ödəniş</h2>

<form action="/checkout/confirm" method="POST">
    @csrf

    <input type="text" placeholder="Card Number" style="padding:10px;width:250px;"><br><br>
    <input type="text" placeholder="MM/YY" style="padding:10px;"><br><br>
    <input type="text" placeholder="CVC" style="padding:10px;"><br><br>

    <button style="background:green;color:white;padding:10px 20px;">
        Pay Now
    </button>

</form>

</body>
</html>