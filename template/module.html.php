<p><?= $totalmodule ?> modules have been submitted to the ModuleHelper.</p>

<div class="module-list">
<?php foreach ($modules as $module) : ?>
    <div class="module-card">
        <blockquote>
            <p><strong>Module Name:</strong> <?= htmlspecialchars($module['name'], ENT_QUOTES, 'UTF-8') ?></p>

            <a class="edit-link" href="editmodule.php?id=<?= $module['id'] ?>">Edit</a>

            <form action="deletemodule.php" method="post" class="delete-form">
                <input type="hidden" name="id" value="<?= $module['id'] ?>">
                <input type="submit" value="Delete">
            </form>
        </blockquote>
    </div>
<?php endforeach; ?>
</div>

<style>
    .module-list {
        background: linear-gradient(-45deg, #c2e9fb, #a1c4fd, #d4fc79, #96e6a1);
        background-size: 400% 400%;
        animation: gradientFlow 14s ease infinite;
        padding: 30px;
        border-radius: 20px;
        max-width: 800px;
        margin: 40px auto;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        font-family: "Segoe UI", sans-serif;
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .module-card {
        background: #ffffffcc;
        margin: 20px 0;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }

    .module-card:hover {
        transform: translateY(-4px);
    }

    .module-card p {
        font-size: 15px;
        margin-bottom: 10px;
        color: #333;
    }

    .edit-link {
        display: inline-block;
        margin-bottom: 10px;
        padding: 6px 14px;
        background-color: #3498db;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        transition: background-color 0.3s ease;
    }

    .edit-link:hover {
        background-color: #2c80b4;
    }

    .delete-form {
        display: inline-block;
        margin-left: 10px;
    }

    .delete-form input[type="submit"] {
        padding: 6px 14px;
        background-color: #e74c3c;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .delete-form input[type="submit"]:hover {
        background-color: #c0392b;
    }
</style>
