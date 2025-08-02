<form action="" method="post" enctype="multipart/form-data" class="question-edit-form">
    <input type="hidden" name="id" value="<?= htmlspecialchars($questions['id']) ?>">

    <label for="questiontext">Edit your question here</label>
    <textarea name="questiontext" rows="3" cols="40"><?= htmlspecialchars($questions['questiontext']) ?></textarea>

    <?php if (!empty($questions['image'])): ?>
        <div class="uploaded-image-preview">
            <p>Current Image:</p>
            <img src="../upload/<?= htmlspecialchars($questions['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Current Image" style="max-width: 100%; height: auto; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); margin-bottom: 10px;">
        </div>
    <?php endif; ?>

    <label for="filetoUpload">Upload Image (optional)</label>
    <input type="file" name="filetoUpload">

    <label for="module">Select Module</label>
    <select name="module">
        <option value="">Select a module</option>
        <?php foreach ($modules as $module): ?>
            <option value="<?= htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8'); ?>" <?= $module['id'] == $questions['moduleid'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($module['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Save">
</form>


<style>
.question-edit-form {
    background: linear-gradient(135deg, #c2e9fb, #fceabb, #e6dee9);
    background-size: 400% 400%;
    animation: gradientSlide 12s ease infinite;
    padding: 30px;
    border-radius: 15px;
    max-width: 600px;
    margin: 50px auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', sans-serif;
    color: #333;
}

@keyframes gradientSlide {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.question-edit-form label {
    display: block;
    margin: 15px 0 8px;
    font-weight: 600;
}

.question-edit-form textarea,
.question-edit-form select,
.question-edit-form input[type="file"] {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 15px;
    background-color: #fff;
}

.question-edit-form input[type="submit"] {
    background-color: #27ae60;
    color: white;
    font-weight: bold;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.question-edit-form input[type="submit"]:hover {
    background-color: #219150;
}
</style>
