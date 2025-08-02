<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../CW.css">
    <title><?php echo $title; ?></title>
</head>
<body>
    <header id="admin">
    <h1>ModuleHelper Admin Area - Manage Question,User,Module</h1></header>
    <nav>
        <ul>
            <!-- <li><a href="index.php">Home</a></li> -->
            <li><a href="question.php">Question List</a></li>
            <!-- <li><a href="addquestion.php">Add a new Question</a></li> -->
            <li><a href="user.php">List User</a></li>
            <li><a href="adduser.php">Add a new User</a></li>
            <li><a href="module.php">List Module</a></li>
            <li><a href="addmodule.php">Add a Module</a></li>
            <li><a href="listcontact.php">Contact List</a></li>
            <li><a href="login/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <?php echo $output; ?>
    </main>
    <footer>&copy; Võ Thành Nhân GCS220181</footer>
</body>
</html>