<form action="" method="post" class="styled-form">
    <label for='name'>Type name</label>
    <textarea name="name" rows="3" cols="40"></textarea>
    
    <label for='email'>Type email</label>
    <textarea name="email" rows="3" cols="40"></textarea>
    
    <label for='password'>Type password</label>
    <textarea name="password" rows="3" cols="40"></textarea>
    
    <input type="submit" name="submit" value="Add">
</form>

<style>
    .styled-form {
        width: 90%;
        max-width: 500px;
        margin: 50px auto;
        padding: 30px;
        background: linear-gradient(-45deg, #fbc2eb, #a6c1ee, #fad0c4, #c2e9fb);
        background-size: 400% 400%;
        animation: bgMove 15s ease infinite;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    @keyframes bgMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .styled-form label {
        display: block;
        margin-top: 15px;
        margin-bottom: 6px;
        font-weight: bold;
        font-size: 15px;
    }

    .styled-form textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        resize: vertical;
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.3s;
    }

    .styled-form textarea:focus {
        border-color: #7f8ff4;
        outline: none;
        background-color: #fefefe;
    }

    .styled-form input[type="submit"] {
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #7f8ff4;
        color: white;
        font-size: 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .styled-form input[type="submit"]:hover {
        background-color: #5e6be0;
    }
</style>
