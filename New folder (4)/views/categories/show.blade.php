<!DOCTYPE html>
<html>
<head>
    <title>Category Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        h2 {
            color: #0d6efd;
        }
        table {
            background: #fff;
            border: 1px solid #dee2e6;
        }
        th {
            width: 180px;
            background-color: #e9ecef;
        }
        td {
            color: #333;
        }
        .btn {
            border-radius: 5px;
            padding: 6px 14px;
        }
        
    </style>
</head>
<body class="p-5">
<div class="container">
    <h2 class="text-center mb-4">Category Details</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td>{{ $category->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $category->name }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $category->description ?? 'No description available' }}</td>
                </tr>
               
            </table>

            <div class="text-center mt-4">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary"> Back</a>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary">Edit</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>


