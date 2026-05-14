<!DOCTYPE html>
<html>
<head>
    <title>Rice Dashboard</title>
</head>
<body>

<h1>Rice Dashboard</h1>

<p>Total Rice Types: {{ $totalRice }}</p>
<p>Total Quantity: {{ $totalQuantity }}</p>
<p>Total Value: ₱{{ $totalValue }}</p>

<br>

<a href="{{ route('rice.index') }}">View Rice List</a>
<br>
<a href="{{ route('rice.create') }}">Add Rice</a>

</body>
</html>