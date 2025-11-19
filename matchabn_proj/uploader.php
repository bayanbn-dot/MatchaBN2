<?php
// اتصال قاعدة البيانات
$conn = new mysqli("localhost", "root", "", "test");

// مجلد رفع الصور داخل المشروع
$uploadDir = "uploads";

// اسم الملف الأصلي
$fileName = basename($_FILES["fileToUpload"]["name"]);

// المسار الكامل
$targetFile = $uploadDir . $fileName;

// نوع الملف
$fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// التحقق من نوع الصورة
$allowedTypes = ["jpg", "jpeg", "png", "gif"];
if (!in_array($fileType, $allowedTypes)) {
    die("Only image files allowed!");
}

// رفع الملف
if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {

    // حفظ المسار في قاعدة البيانات
    $sql = "INSERT INTO users (profile_image) VALUES ('$targetFile')";
    $conn->query($sql);

    echo "File uploaded and path saved successfully!";
} else {
    echo "Error uploading file!";
}
?>