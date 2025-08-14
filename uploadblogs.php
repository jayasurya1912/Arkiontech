<?php 
if (isset($_FILES['upload'])) {
    $file = $_FILES['upload'];

    $fileName = basename($file['name']);
    $fileTmp = $file['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($fileExt, $allowed)) {
        $newFileName = uniqid() . '.' . $fileExt;
        $uploadDir = 'uploads/';
        $uploadPath = $uploadDir . $newFileName;

        // Create upload directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($fileTmp, $uploadPath)) {
            echo json_encode([
                "uploaded" => true,
                "url" => $uploadPath
            ]);
        } else {
            echo json_encode([
                "uploaded" => false,
                "error" => [
                    "message" => "Failed to move uploaded file."
                ]
            ]);
        }
    } else {
        echo json_encode([
            "uploaded" => false,
            "error" => [
                "message" => "Invalid file type. Allowed types: jpg, jpeg, png, gif, webp."
            ]
        ]);
    }
} else {
    echo json_encode([
        "uploaded" => false,
        "error" => [
            "message" => "No file uploaded."
        ]
    ]);
}

?>