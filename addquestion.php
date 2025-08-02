<?php
include 'include/DatabaseConnection.php';
include 'include/DatabaseFunction.php';

if (isset($_POST['submit'])) {
    $questiontext = $_POST['questiontext'];
    $userId = $_POST['users'];
    $moduleId = $_POST['module'];
    $imageName = null;

    // Ưu tiên xử lý upload ảnh
    if (!empty($_FILES["filetoUpload"]["name"])) {
        $target_dir = "upload/";
        $imageFileType = strtolower(pathinfo($_FILES["filetoUpload"]["name"], PATHINFO_EXTENSION));
        $newFileName = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $newFileName;

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $check = getimagesize($_FILES["filetoUpload"]["tmp_name"]);

        if ($check !== false && in_array($imageFileType, $allowed) && $_FILES["filetoUpload"]["size"] <= 5 * 1024 * 1024) {
            if (move_uploaded_file($_FILES["filetoUpload"]["tmp_name"], $target_file)) {
                $imageName = $newFileName;
            } else {
                echo "❌ Upload failed.";
            }
        } else {
            echo "❌ Invalid image file.";
        }
    }
    // Nếu không có upload ảnh => dùng link ảnh
    elseif (!empty($_POST['imageUrl']) && filter_var($_POST['imageUrl'], FILTER_VALIDATE_URL)) {
        $imageName = $_POST['imageUrl']; // Lưu nguyên URL
    }

    try {
        insertquestion(
            $pdo,
            $questiontext,
            $userId,
            $moduleId,
            $_POST['authorname'] ?? null,
            $imageName // Có thể là tên file hoặc link ảnh
        );

        header("Location: question.php");
        exit;
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    $users = alluser($pdo);
    $modules = allmodule($pdo);

    ob_start();
    include 'template/addquestion.html.php';
    $output = ob_get_clean();
}

include 'template/layout.html.php';
