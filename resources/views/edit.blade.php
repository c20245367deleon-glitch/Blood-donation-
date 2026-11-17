<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Publisher</title>
</head>
<body>
    <h1>Edit Publisher</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('publishers.update', $publisher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name', $publisher->name) }}" required>
        <br><br>

        <label>Address:</label>
        <input type="text" name="address" value="{{ old('address', $publisher->address) }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $publisher->email) }}">
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone', $publisher->phone) }}">
        <br><br>

        <button type="submit">Update Publisher</button>
    </form>

    <br>
    <a href="{{ route('publishers.index') }}">Back to Publishers</a>
</body>
</html>
