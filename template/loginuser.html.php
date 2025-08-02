<h2 class="login-title">Login</h2>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="login-form">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" value="Login">
</form>

<style>
    .login-title {
        text-align: center;
        font-size: 28px;
        color: #333;
        margin-bottom: 16px;
        font-weight: bold;
    }

    .login-form {
        background: #fff;
        padding: 24px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        max-width: 360px;
        margin: 0 auto;
        animation: fadeIn 0.5s ease;
    }

    .login-form label {
        display: block;
        margin-top: 12px;
        font-weight: 600;
        color: #444;
    }

    .login-form input[type="email"],
    .login-form input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .login-form input[type="email"]:focus,
    .login-form input[type="password"]:focus {
        border-color: #5ec6ff;
        box-shadow: 0 0 5px rgba(94, 198, 255, 0.4);
        outline: none;
    }

    .login-form input[type="submit"] {
        width: 100%;
        margin-top: 20px;
        padding: 12px;
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.4s ease;
    }

    .login-form input[type="submit"]:hover {
        background: linear-gradient(to right, #2575fc, #6a11cb);
    }

    .error {
        color: #e74c3c;
        text-align: center;
        font-weight: bold;
        margin-bottom: 12px;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
