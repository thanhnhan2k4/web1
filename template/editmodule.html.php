<form action="" method="post" class="edit-form">
    <input type="hidden" name="id" value="<?= htmlspecialchars($modules['id']) ?>">

    <label for="nametext">Edit your module here</label>
    <textarea name="nametext" rows="3" cols="40"><?= htmlspecialchars($modules['name']) ?></textarea>

    <input type="submit" name="submit" value="Save">
</form>

<style>
    .edit-form {
        background: linear-gradient(-45deg, #fceabb, #f8b500, #e53935, #8e24aa);
        background-size: 400% 400%;
        animation: bgMove 10s ease infinite;
        padding: 30px;
        border-radius: 15px;
        max-width: 500px;
        margin: 50px auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    @keyframes bgMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .edit-form label {
        display: block;
        margin-bottom: 10px;
        font-size: 16px;
        font-weight: 500;
    }

    .edit-form textarea {
        width: 100%;
        padding: 12px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        resize: vertical;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .edit-form input[type="submit"] {
        background-color: #27ae60;
        color: white;
        font-weight: bold;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .edit-form input[type="submit"]:hover {
        background-color: #219150;
    }
</style>
