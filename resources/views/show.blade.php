<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Publisher Details</title>
</head>
<body>
    <h1>Publisher Details</h1>

    <p><strong>ID:</strong> {{ $publisher->id }}</p>
    <p><strong>Name:</strong> {{ $publisher->name }}</p>
    <p><strong>Address:</strong> {{ $publisher->address ?? 'N/A' }}</p>
    <p><strong>Email:</strong> {{ $publisher->email ?? 'N/A' }}</p>
    <p><strong>Phone:</strong> {{ $publisher->phone ?? 'N/A' }}</p>

    <a href="{{ route('publishers.index') }}">Back to Publishers</a>
</body>
</html>
