<style>
    blockquote {
        background: #f9f9f9;
        border-left: 5px solid #4CAF50;
        padding: 15px 20px;
        margin: 20px 0;
        border-radius: 10px;
        position: relative;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        animation: fadeInUp 0.5s ease both;
    }

    blockquote:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    blockquote img {
        border-radius: 6px;
        margin-top: 10px;
        max-width: 120px;
        transition: transform 0.3s ease;
    }

    blockquote img:hover {
        transform: scale(1.05);
    }

    blockquote a {
        color: #2196F3;
        text-decoration: none;
        font-weight: bold;
        margin-left: 10px;
        transition: color 0.3s;
    }

    blockquote a:hover {
        color: #0d8ae0;
    }

    blockquote form input[type="submit"] {
        background: #f44336;
        border: none;
        color: white;
        padding: 6px 12px;
        margin-top: 10px;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    blockquote form input[type="submit"]:hover {
        background: #d32f2f;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<p><?=$totalquestions?> questions have been submitted to the ModuleHelper.</p>

<?php foreach ($questions as $question) : ?>
    <blockquote>
        <?= htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8') ?>
        <a href="editquestion.php?id=<?=$question['id']?>">Edit</a>
        <br>
        <strong>By:</strong>    
        <?= htmlspecialchars($question['usname'] ?? 'Anonymous user', ENT_QUOTES, 'UTF-8'); ?>
        <br>
        <strong>Date:</strong> 
        <?= htmlspecialchars(date('l, jS M Y', strtotime($question['questiondate'])), ENT_QUOTES, 'UTF-8'); ?>
        <br>
        <?php if (!empty($question['image'])):
    $imgSrc = (filter_var($question['image'], FILTER_VALIDATE_URL)) 
        ? $question['image'] 
        : 'upload/' . $question['image'];
?>
    <img src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>" alt="Image" style="max-width: 150px;">
<?php endif; ?>

        <br>
        <strong>Module:</strong> 
        <?= htmlspecialchars($question['modname'], ENT_QUOTES, 'UTF-8') ?>

        <form action="deletequestion.php" method="post">
            <input type="hidden" name="id" value="<?= $question['id'] ?>">
            <input type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach; ?>
