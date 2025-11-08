<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      background: linear-gradient(45deg ,#562f05,60% ,#996d43);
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
      background-color: #562f05; /* soft blue */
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
      color: #f57f17; /* soft orange */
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
    <div class="card-header">Login</div>
    <div class="card-body p-4">
      @if(Session::has('error'))
      <div class="alert alert-danger">
        {{ Session::get('error') }}
      </div>
      @endif

      <form method="POST">
        @csrf
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Login</button>
        </div>
      </form>

      <div class="text-center mt-3">
        <small>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></small>
      </div>
    </div>
  </div>

</body>
</html>
