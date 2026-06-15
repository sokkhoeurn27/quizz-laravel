<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Create Category</h1>
            <a href="{{ url('/categories') }}" class="btn btn-secondary">Back to List</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/categories') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Create Category</button>
        </form>

        @if (session('createdCategory'))
            @php $createdCategory = session('createdCategory'); @endphp
            <div class="card mt-4">
                <div class="card-header">
                    Created Category
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $createdCategory['name'] }}</h5>
                    <p class="card-text"><strong>Price:</strong> {{ $createdCategory['price'] }}</p>
                    <p class="card-text"><strong>Description:</strong> {{ $createdCategory['description'] ?? 'No description' }}</p>
                    <p class="card-text"><strong>Created At:</strong> {{ $createdCategory['created_at'] }}</p>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
