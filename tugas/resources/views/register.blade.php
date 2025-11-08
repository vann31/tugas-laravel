<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
       background: linear-gradient(45deg ,#562f05,60% ,#996d43); /* soft orange to soft blue */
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
    <div class="card-header">Register</div>
    <div class="card-body p-4">
      @if(Session::has('success'))
      <div class="alert alert-success">{{ Session::get('success') }}</div>
      @endif
      @if(Session::has('error'))
      <div class="alert alert-danger">{{ Session::get('error') }}</div>
      @endif
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
        </div>
        <div class="d-grid">
          <button class="btn btn-primary" type="submit">Register</button>
        </div>
      </form>

      <div class="text-center mt-3">
        <small>Already have an account? <a href="{{ route('login') }}">Login</a></small>
      </div>
    </div>
  </div>

</body>
</html>
