<?php
$target_dir = "upload/";

if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$originalName = $_FILES["filetoUpload"]["name"];
$imageFileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

// Đặt tên mới tránh trùng
$newFileName = uniqid() . '.' . $imageFileType;
$target_file = $target_dir . $newFileName;

$uploadOk = 1;

// Kiểm tra file là ảnh
$check = getimagesize($_FILES["filetoUpload"]["tmp_name"]);
if ($check === false) {
    echo " File is not an image.";
    $uploadOk = 0;
}

// Kiểm tra dung lượng
if ($_FILES["filetoUpload"]["size"] > 5 * 1024 * 1024) {
    echo " File is too large.";
    $uploadOk = 0;
}

// Chỉ cho phép định dạng ảnh
$allowed = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($imageFileType, $allowed)) {
    echo " Only JPG, JPEG, PNG & GIF files are allowed.";
    $uploadOk = 0;
}

// Nếu ok, upload
if ($uploadOk == 1) {
    if (move_uploaded_file($_FILES["filetoUpload"]["tmp_name"], $target_file)) {
        echo " Uploaded successfully: $newFileName";
        // Gán lại tên ảnh để lưu DB nếu cần
        $_POST['uploaded_image'] = $newFileName;
    } else {
        echo " Error uploading your file.";
    }
}
?>
