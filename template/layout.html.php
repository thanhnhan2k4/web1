<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CW.css">
    <title><?php echo $title; ?></title>
</head>
<body>
    <header><h1>ModuleHelper – Get Answers by Subject</h1></header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="question.php">Question List</a></li>
            <li><a href="addquestion.php">Add a new Question</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="admin/login/login.html">Admin Login</a></li>

            <?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
            <?php if (isset($_SESSION['name'])): ?>
                <li><a href="#">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="loginuser.php">User Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main>
        <?php echo $output; ?>
    </main>

    <footer class="footer">&copy; Võ Thành Nhân GCS220181</footer>
</body>
</html>
<style>
/* Canh giữa phần nav */
nav {
    display: flex;
    justify-content: center;
    background-color: #fff;
    padding: 10px 0;
}

/* Canh giữa nội dung trong nav */
nav ul {
    list-style: none;
    display: flex;
    gap: 20px;
    padding: 0;
    margin: 0;
}

/* Link menu */
nav ul li a {
    text-decoration: none;
    color: #000000ff;
    font-weight: bold;
    padding: 6px 12px;
    transition: color 0.3s ease;
}

nav ul li a:hover {
    color: #000000ff;
}
.footer {
    background-color: #111;
    color: #fff;
    text-align: center;
    padding: 15px 0;
    font-size: 14px;
    box-shadow: 0 -2px 5px rgba(0,0,0,0.2);

    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
}
</style>
