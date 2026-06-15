<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Category Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="container py-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Category Detail</h4>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">Back to list</a>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>Name</h5>
                    <p class="mb-0">{{ $category->name }}</p>
                </div>
                <div class="mb-3">
                    <h5>Price</h5>
                    <p class="mb-0">{{ $category->price }}</p>
                </div>
                <div class="mb-3">
                    <h5>Description</h5>
                    <p class="mb-0">{{ $category->description }}</p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>
