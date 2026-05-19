<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>
</head>

<body style="margin:0;font-family:Arial;background:#f4f4f4;">

<div style="background:#111;color:white;padding:15px;display:flex;justify-content:space-between;">
    <h2>🛍 Mini Shop</h2>

    <div>
        <a href="/products/create" style="color:white;margin-right:10px;">Add Product</a>
        <a href="/cart" style="color:orange;margin-right:10px;">Cart</a>
        <a href="/login" style="color:white;">Sign In</a>
    </div>
</div>

<div style="display:flex;flex-wrap:wrap;justify-content:center;padding:20px;">

@foreach($products as $p)

<div style="width:240px;background:white;margin:10px;border-radius:10px;overflow:hidden;">

    <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placehold.co/600x400?text=No+Image' }}"
     style="width:100%;height:180px;object-fit:cover;">
     
    <div style="padding:10px;">

        <h3>{{ $p->name }}</h3>

        <p style="font-size:12px;color:gray;">
            {{ $p->description }}
        </p>

        <b style="color:green;">{{ $p->price }} AZN</b>

        <a href="/cart/add/{{ $p->id }}"
           style="display:block;margin-top:10px;background:orange;text-align:center;padding:8px;border-radius:6px;">
            Add to Cart
        </a>

    </div>

</div>

@endforeach

</div>

</body>
</html>