<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
</head>

<body style="font-family:Arial;background:#eee;margin:0;">

<div style="background:#111;color:white;padding:15px;">
    <h2>Cart</h2>
    <a href="/products" style="color:orange;">Back</a>
</div>

<div style="padding:20px;">

@if(count($products)==0)
    <h2>Cart boşdur</h2>
@endif

@foreach($products as $p)

<div style="background:white;margin:10px;padding:10px;border-radius:10px;display:flex;align-items:center;">

    <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placehold.co/100x100?text=No+Image' }}"
     style="width:80px;height:80px;object-fit:cover;">

    <div>
        <h3>{{ $p->name }}</h3>
        <p>{{ $p->price }} AZN x {{ $p->qty }}</p>

        <a href="/cart/add/{{ $p->id }}">➕</a>
        <a href="/cart/minus/{{ $p->id }}">➖</a>
    </div>

</div>

@endforeach

<h2>Total: {{ $total }} AZN</h2>
<a href="/checkout"
   style="display:block;margin-top:20px;background:green;color:white;text-align:center;padding:10px;border-radius:6px;">
   Checkout
</a>

</div>

</body>
</html>