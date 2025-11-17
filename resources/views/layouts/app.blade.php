<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Product Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column gap-3">
    <nav class="navbar px-3 bg-body-tertiary">
        <div class="container-xxl">
            <a class="navbar-brand text-primary" href="{{ route('products.index') }}">Product Manager</a>

            <div>
                <a class="btn btn-primary" href="{{ route('products.create') }}">Create Product</a>
            </div>
        </div>
    </nav>

    <div class="container-xxl px-3">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            @yield('content')
        </div>
    </div>

</body>

</html>