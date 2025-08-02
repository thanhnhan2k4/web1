<style>
    form {
        max-width: 600px;
        margin: 30px auto;
        background: #ffffff;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 0.6s ease both;
    }

    form label {
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        color: #333;
    }

    form textarea,
    form select,
    form input[type="file"],
    form input[type="submit"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    form textarea:focus,
    form select:focus,
    form input[type="file"]:focus {
        border-color: #007BFF;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        outline: none;
    }

    form input[type="submit"] {
        background-color: #007BFF;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        border: none;
        transition: background-color 0.3s ease, transform 0.2s;
    }

    form input[type="submit"]:hover {
        background-color: #0056b3;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<form action="" method="post" enctype="multipart/form-data">
    <label for="questiontext">Type your question here</label>
    <textarea name="questiontext" rows="3" cols="40" required></textarea>

    <label for="filetoUpload">Upload an image (optional)</label>
    <input type="file" name="filetoUpload" accept="image/*">

    <label for="imageUrl">Or paste an image URL (optional)</label>
    <input type="text" name="imageUrl" placeholder="https://example.com/image.jpg">

    <label for="users">Select a user</label>
    <select name="users" required>
        <option value="">Select a user</option>
        <?php foreach ($users as $user): ?>
            <option value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="module">Select a module</label>
    <select name="module" required>
        <option value="">Select a module</option>
        <?php foreach ($modules as $module): ?>
            <option value="<?= htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8'); ?>">
                <?= htmlspecialchars($module['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Add">
</form>


