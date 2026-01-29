<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Responsive Login Page</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
    }

    .container {
      background: #ffffff;
      width: 90%;
      max-width: 400px;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-size: 14px;
      color: #555;
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 8px 0 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #2575fc;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #1e63d6;
    }

    .footer-text {
      text-align: center;
      font-size: 14px;
      margin-top: 12px;
      color: #444;
    }

    @media (max-width: 480px) {
      .container {
        padding: 20px;
      }
      h2 { font-size: 22px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
        @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    <form action="{{route('register.adminlogin')}}" method="POST">
      @csrf
      <label for="email">Email</label>
      <input type="email" id="email" placeholder="Enter your email" name="email" required />

      <label for="password">Password</label>
      <input type="password" id="password" placeholder="Enter your password" name="password" required />

      <button type="submit">Login</button>
    </form>
    <p class="footer-text">Forgot your password?</p>
  </div>
</body>
</html>
