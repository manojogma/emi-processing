<!DOCTYPE html>
<html>
<head>
    <title>Laravel App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Loan App</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
