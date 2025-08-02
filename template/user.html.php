<p><?= $totalusers ?> users have been submitted to the ModuleHelper.</p>

<div class="user-list">
<?php foreach ($users as $user) : ?>
    <div class="user-card">
        <blockquote>
            <p><strong>By:</strong> <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?> 
               <a class="edit-link" href="edituser.php?id=<?= $user['id'] ?>">Edit</a></p>
            <p><strong>Password:</strong> <?= htmlspecialchars($user['password'], ENT_QUOTES, 'UTF-8') ?></p>

            <form action="deleteuser.php" method="post" class="delete-form">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                <input type="submit" value="Delete">
            </form>
        </blockquote>
    </div>
<?php endforeach; ?>
</div>

<style>
    .user-list {
        background: linear-gradient(-45deg, #f6d365, #fda085, #fbc2eb, #a6c1ee);
        background-size: 400% 400%;
        animation: gradientFlow 12s ease infinite;
        padding: 30px;
        border-radius: 20px;
        max-width: 900px;
        margin: 40px auto;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        font-family: "Segoe UI", sans-serif;
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .user-card {
        background: rgba(255, 255, 255, 0.95);
        margin: 20px 0;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }

    .user-card:hover {
        transform: translateY(-4px);
    }

    .user-card blockquote {
        margin: 0;
        padding: 0;
    }

    .user-card p {
        margin: 10px 0;
        font-size: 15px;
        color: #333;
    }

    .edit-link {
        margin-left: 10px;
        background-color: #3498db;
        color: #fff;
        padding: 4px 10px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
        transition: background-color 0.3s ease;
    }

    .edit-link:hover {
        background-color: #2980b9;
    }

    .delete-form {
        margin-top: 10px;
    }

    .delete-form input[type="submit"] {
        background-color: #e74c3c;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .delete-form input[type="submit"]:hover {
        background-color: #c0392b;
    }
</style>
