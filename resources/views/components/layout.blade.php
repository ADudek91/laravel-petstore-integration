<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PetStore Manager' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        .container { max-width: 1200px; margin: 0 auto; }
        nav { background: #ddd; padding: 10px; margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; }
        nav a:hover { text-decoration: underline; }
        .alert { padding: 10px; margin-bottom: 15px; border: 1px solid; border-radius: 4px; }
        .alert-success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .alert-error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        .btn { display: inline-block; padding: 6px 12px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        .form-group { margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <nav>
        <a href="{{ route('pets.index') }}">Dashboard</a>
        <a href="{{ route('pets.create') }}">Add New Pet</a>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
            @if(session('petId'))
                <a href="{{ route('pets.show', session('petId')) }}" class="btn">View</a>
            @endif
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="alert alert-error">
            <strong class="font-bold">Error!</strong>
            <ul class="list-disc list-inside">
                @if(session('error'))
                    <li>{{ session('error') }}</li>
                @endif
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Content Slot --}}
    <div>
        {{ $slot }}
    </div>

</div>

<footer class="text-center py-8 text-gray-500 text-sm">
    &copy; {{ date('Y') }} PetStore Recruitment Task
</footer>

</body>
</html>
