<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    .contact-form {
        max-width: 600px;
        margin: 30px auto;
        background: linear-gradient(135deg, #e0f7fa, #e1bee7);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        font-family: 'Segoe UI', sans-serif;
        animation: slideFadeIn 0.6s ease-out both;
    }
    .contact-form form {
        display: flex;
        flex-direction: column;
        align-items: center; /* Căn giữa nút và các input */
    }

    .contact-form h2 {
        text-align: center;
        color: #4a148c;
        margin-bottom: 20px;
        font-size: 28px;
    }

    .contact-form p {
        text-align: center;
        margin-bottom: 10px;
    }

    .contact-form textarea {
        width: 100%;
        padding: 10px;               /* Giảm padding */
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 14px;             /* Nhỏ hơn một chút */
        resize: vertical;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        min-height: 80px;            /* Thu nhỏ chiều cao */
    }

    .contact-form textarea:focus {
        border-color: #7e57c2;
        box-shadow: 0 0 8px rgba(126, 87, 194, 0.4);
        outline: none;
    }

    .contact-form input[type="submit"] {
        background: #7e57c2;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        width: 100%;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .contact-form input[type="submit"]:hover {
        background: #5e35b1;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(94, 53, 177, 0.3);
    }

    .form-icon {
        font-size: 20px;
        color: #6a1b9a;
        margin-right: 8px;
    }

    .feedback-msg {
        text-align: center;
        font-weight: bold;
    }

    .feedback-msg.error {
        color: red;
    }

    .feedback-msg.success {
        color: green;
    }

    @keyframes slideFadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="contact-form">
    <h2><i class="fa-solid fa-envelope form-icon"></i>Contact Us</h2>

    <?php if (isset($_SESSION['name'])): ?>
        <p>👋 Hi, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>!</p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="feedback-msg error"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p class="feedback-msg success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="messagetext"><i class="fa-solid fa-comment-dots form-icon"></i>Your Message:</label>
        <textarea name="messagetext" id="messagetext" rows="5" required></textarea>
        <br>
        <input type="submit" value="Send Message">
    </form>
</div>
