<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(45deg, #562f05, 60%, #996d43);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .card-header {
            background-color: transparent;
            text-align: center;
            font-size: 1.7rem;
            font-weight: bold;
            color: #333;
            padding-top: 20px;
        }
        .form-control {
            border-radius: 25px;
            padding: 12px;
        }
        .btn-primary {
            background-color: #562f05;
            border: none;
            border-radius: 25px;
            padding: 10px;
            font-weight: bold;
            transition: 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background-color: #996d43;
        }
        .text-center a {
            color: #f57f17;
            text-decoration: none;
            font-weight: 500;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">Edit Transaction</div>
        <div class="card-body p-4">
            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <input type="text" name="user_name" class="form-control" placeholder="User Name" value="{{ $transaction->user_name }}" required>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ $transaction->email }}" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="manga_title" class="form-control" placeholder="Manga Title" value="{{ $transaction->manga_title }}" required>
                </div>
                <div class="mb-3">
                    <input type="number" name="price" class="form-control" placeholder="Price" value="{{ $transaction->price }}" required>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>