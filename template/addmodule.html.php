<form action="" method="post" class="form-box">
    <label for='name'>Type name</label>
    <textarea name="name" rows="3" cols="40" required></textarea>
    <input type="submit" name="submit" value="Add">
</form>

<style>
    .form-box {
        max-width: 500px;
        margin: 80px auto;
        padding: 30px;
        background: linear-gradient(-45deg, #fbc2eb, #a6c1ee, #fad0c4, #c2e9fb);
        background-size: 400% 400%;
        animation: gradientBG 12s ease infinite;
        border-radius: 16px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        font-family: "Segoe UI", sans-serif;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .form-box label {
        font-weight: 600;
        font-size: 15px;
        display: block;
        margin-bottom: 8px;
        color: #333;
    }

    .form-box textarea {
        width: 100%;
        padding: 10px 14px;
        font-size: 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
        resize: vertical;
        transition: border-color 0.3s ease;
        box-sizing: border-box;
    }

    .form-box textarea:focus {
        border-color: #7f8ff4;
        outline: none;
        background-color: #fefefe;
    }

    .form-box input[type="submit"] {
        margin-top: 20px;
        padding: 10px 20px;
        font-size: 15px;
        border: none;
        border-radius: 8px;
        background-color: #7f8ff4;
        color: #fff;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .form-box input[type="submit"]:hover {
        background-color: #5e6be0;
    }
</style>
