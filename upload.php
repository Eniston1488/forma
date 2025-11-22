<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

function redirectWithError($errorType, $fileName = '') {
    $params = "error=$errorType";
    if (!empty($fileName)) {
        $params .= "&saved_name=" . urlencode($fileName);
    }
    header("Location: index.html?$params");
    exit();
}

if (empty($_POST['file_name'])) {
    redirectWithError('empty_name');
}

if (!isset($_FILES['content']) || $_FILES['content']['error'] !== UPLOAD_ERR_OK) {
    $fileName = $_POST['file_name'] ?? '';
    redirectWithError('no_file', $fileName);
}

$fileName = trim($_POST['file_name']);
$uploadedFile = $_FILES['content'];

$uploadDir = 'upload/';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        die("Не удалось создать директорию для загрузки файлов.");
    }
}

$safeFileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
$targetPath = $uploadDir . $safeFileName;

if (file_exists($targetPath)) {
    $fileInfo = pathinfo($safeFileName);
    $safeFileName = $fileInfo['filename'] . '_' . time() . '.' . ($fileInfo['extension'] ?? '');
    $targetPath = $uploadDir . $safeFileName;
}

if (move_uploaded_file($uploadedFile['tmp_name'], $targetPath)) {
    $fileSize = filesize($targetPath);
    $fullPath = realpath($targetPath);
    
    echo "<!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Файл успешно загружен</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 600px;
                margin: 50px auto;
                padding: 20px;
                background-color: #f5f5f5;
            }
            .success-container {
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .success-message {
                color: #28a745;
                font-size: 24px;
                margin-bottom: 20px;
            }
            .file-info {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 4px;
                margin: 15px 0;
            }
            .back-link {
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 4px;
            }
            .back-link:hover {
                background: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class='success-container'>
            <div class='success-message'>✓ Файл успешно загружен!</div>
            
            <div class='file-info'>
                <strong>Имя файла:</strong> " . htmlspecialchars($safeFileName) . "<br>
                <strong>Полный путь:</strong> " . htmlspecialchars($fullPath) . "<br>
                <strong>Размер файла:</strong> " . formatFileSize($fileSize) . "
            </div>
            
            <a href='index.html' class='back-link'>Загрузить другой файл</a>
        </div>
    </body>
    </html>";
} else {
    redirectWithError('upload_error', $fileName);
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>