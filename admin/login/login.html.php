<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Secure Access</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      font-family: 'Segoe UI', Tahoma, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(-45deg, #74ebd5, #9face6, #fbc2eb, #a6c1ee);
      background-size: 400% 400%;
      animation: gradientBG 10s ease infinite;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .secure-form {
      background: rgba(255, 255, 255, 0.9);
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
      text-align: center;
      max-width: 400px;
      width: 100%;
    }

    .secure-form h2 {
      margin-bottom: 15px;
      color: #333;
    }

    .secure-form label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #555;
    }

    .secure-form input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 16px;
      transition: box-shadow 0.3s ease;
    }

    .secure-form input[type="password"]:focus {
      border-color: #74ebd5;
      box-shadow: 0 0 6px rgba(116, 235, 213, 0.5);
      outline: none;
    }

    .secure-form input[type="submit"] {
      padding: 12px 20px;
      background: linear-gradient(to right, #667eea, #764ba2);
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.4s ease;
    }

    .secure-form input[type="submit"]:hover {
      background: linear-gradient(to right, #764ba2, #667eea);
    }
  </style>
</head>
<body>

  <form method="POST" action="validate.php" class="secure-form">
    <h2>Secure Access</h2>
    <label for="password">Please enter the password to access secure pages</label>
    <input type="password" name="password" id="password" required>
    <input type="submit" value="Submit">
  </form>

</body>
</html>
