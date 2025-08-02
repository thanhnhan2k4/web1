<div class="question-wrapper">
    <p><?= $totalquestions ?> questions have been submitted to the ModuleHelper.</p>

    <?php foreach ($questions as $question) : ?>
        <div class="question-card">
            <blockquote>
                <p class="question-text">
                    <?= htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <div class="question-meta">
                    <strong>By:</strong> <?= htmlspecialchars($question['usname'] ?? 'Anonymous user', ENT_QUOTES, 'UTF-8') ?><br>
                    <strong>Email:</strong> <?= htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8') ?><br>
                    <strong>Date:</strong> <?= htmlspecialchars(date('l, jS M Y', strtotime($question['questiondate'])), ENT_QUOTES, 'UTF-8') ?><br>

                    <?php if (!empty($question['image'])) : ?>
                        <img class="question-image" src="../upload/<?= htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Question Image">
                    <?php endif; ?>

                    <strong>Module:</strong> <?= htmlspecialchars($question['modname'], ENT_QUOTES, 'UTF-8') ?>
                </div>

                <form action="deletequestion.php" method="post" class="delete-form">
                    <input type="hidden" name="id" value="<?= $question['id'] ?>">
                    <input type="submit" value="Delete">
                </form>
            </blockquote>
        </div>
    <?php endforeach; ?>
</div>

<style>
    .question-wrapper {
        padding: 30px;
        background: linear-gradient(-45deg, #fbc2eb, #a6c1ee, #fad0c4, #c2e9fb);
        background-size: 400% 400%;
        animation: gradientMove 15s ease infinite;
        border-radius: 20px;
        margin: 40px auto;
        max-width: 900px;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .question-card {
        background: rgba(255, 255, 255, 0.95);
        margin: 20px 0;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }

    .question-card:hover {
        transform: translateY(-4px);
    }

    .question-text {
        font-size: 18px;
        margin-bottom: 15px;
        color: #333;
    }

    .question-meta {
        font-size: 14px;
        color: #555;
        margin-bottom: 10px;
    }

    .question-image {
        display: block;
        margin: 10px 0;
        max-width: 120px;
        border-radius: 6px;
        border: 1px solid #ccc;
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
