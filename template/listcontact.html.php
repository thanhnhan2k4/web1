<h2>Contact Messages</h2>

<?php
// Đảm bảo $messages tồn tại và là mảng
if (!isset($messages) || !is_array($messages)) {
    $messages = [];
}
?>

<div class="message-wrapper">
<?php if (!empty($messages)): ?>
    <?php foreach ($messages as $message): ?>
        <div class="message-card">
            <p><strong>User:</strong> <?= htmlspecialchars($message['username']) ?> (<?= htmlspecialchars($message['email']) ?>)</p>
            <p><?= nl2br(htmlspecialchars($message['messagetext'])) ?></p>
            <form action="deletecontact.php" method="post" onsubmit="return confirm('Are you sure you want to delete this message?');">
                <input type="hidden" name="id" value="<?= $message['id'] ?>">
                <input type="submit" value="Delete">
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No messages found.</p>
<?php endif; ?>
</div>

<style>
    .message-wrapper {
        background: linear-gradient(-45deg, #f6d365, #fda085, #84fab0, #8fd3f4);
        background-size: 400% 400%;
        animation: gradientMove 12s ease infinite;
        padding: 40px;
        border-radius: 20px;
        max-width: 900px;
        margin: 30px auto;
        font-family: 'Segoe UI', sans-serif;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .message-card {
        background-color: #ffffffdd;
        padding: 20px;
        margin-bottom: 20px;
        border-left: 5px solid #3498db;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }

    .message-card:hover {
        transform: translateY(-4px);
    }

    .message-card p {
        margin: 10px 0;
        font-size: 15px;
        color: #333;
    }

    .message-card form {
        margin-top: 10px;
    }

    .message-card input[type="submit"] {
        background-color: #e74c3c;
        color: white;
        padding: 8px 16px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .message-card input[type="submit"]:hover {
        background-color: #c0392b;
    }
</style>
