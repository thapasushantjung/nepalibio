<?php
/**
 * File upload helper functions.
 */

/**
 * Handle file upload for images and documents.
 *
 * @param string $fieldName  The $_FILES field name
 * @param int    $userId     User ID for organizing uploads
 * @param string $type       'images' or 'docs'
 * @return string|null       The relative URL path to the uploaded file, or null on failure
 */
function handleUpload(string $fieldName, int $userId, string $type = 'images'): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $file = $_FILES[$fieldName];
    $config = App\Core\App::getInstance()->config();

    // Validate file size
    if ($file['size'] > $config['upload_max_size']) {
        return null;
    }

    // Validate file type
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ($type === 'images') ? $config['allowed_images'] : $config['allowed_docs'];

    if (!in_array($ext, $allowed)) {
        return null;
    }

    // Create user upload directory
    $uploadDir = $config['upload_dir'] . '/' . $userId;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate unique filename
    $filename = uniqid($type . '_', true) . '.' . $ext;
    $destination = $uploadDir . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return '/assets/uploads/' . $userId . '/' . $filename;
    }

    return null;
}

/**
 * Delete an uploaded file.
 */
function deleteUpload(string $relativePath): bool
{
    $config = App\Core\App::getInstance()->config();
    $fullPath = $config['base_path'] . '/public' . $relativePath;

    if (file_exists($fullPath)) {
        return unlink($fullPath);
    }

    return false;
}
