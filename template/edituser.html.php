<form action="" method="post" class="user-edit-form">
    <input type="hidden" name="id" value="<?= htmlspecialchars($users['id']) ?>">

    <label for="nametext">Edit your name here</label>
    <textarea name="nametext" rows="3" cols="40"><?= htmlspecialchars($users['name']) ?></textarea>
    
    <label for="emailtext">Edit your email here</label>
    <textarea name="emailtext" rows="3" cols="40"><?= htmlspecialchars($users['email']) ?></textarea>

    <input type="submit" name="submit" value="Save">
</form>

<style>
    .user-edit-form {
        background: linear-gradient(135deg, #d9a7c7, #fffcdc, #a1c4fd, #c2e9fb);
        background-size: 400% 400%;
        animation: formBgMove 10s ease infinite;
        padding: 30px;
        border-radius: 15px;
        max-width: 600px;
        margin: 50px auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    @keyframes formBgMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .user-edit-form label {
        display: block;
        margin-bottom: 8px;
        font-size: 16px;
        font-weight: 500;
    }

    .user-edit-form textarea {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        resize: vertical;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .user-edit-form input[type="submit"] {
        background-color: #3498db;
        color: white;
        font-weight: bold;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .user-edit-form input[type="submit"]:hover {
        background-color: #2980b9;
    }
</style>
