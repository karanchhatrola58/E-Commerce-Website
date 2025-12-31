<?php
function handleImageUpload($file_input_name, $target_directory, $current_image = null) {
    // Check if file was uploaded
    if (!isset($_FILES[$file_input_name])) {
        return [
            'success' => false,
            'message' => 'No file uploaded.'
        ];
    }
    
    $file = $_FILES[$file_input_name];
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
        ];
        
        return [
            'success' => false,
            'message' => $error_messages[$file['error']] ?? 'Unknown upload error.'
        ];
    }
    
    // Check file size (5MB max)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $max_size) {
        return [
            'success' => false,
            'message' => 'File is too large. Maximum size is 5MB.'
        ];
    }
    
    // Check if it's actually an image
    $image_info = getimagesize($file['tmp_name']);
    if ($image_info === false) {
        return [
            'success' => false,
            'message' => 'File is not a valid image.'
        ];
    }
    
    // Allowed image types
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        return [
            'success' => false,
            'message' => 'Only JPG, PNG, GIF, and WEBP images are allowed.'
        ];
    }
    
    // Create target directory if it doesn't exist
    if (!file_exists($target_directory)) {
        if (!mkdir($target_directory, 0755, true)) {
            return [
                'success' => false,
                'message' => 'Failed to create upload directory: ' . $target_directory . '. Please check permissions.'
            ];
        }
    }
    
    // Check if directory is writable
    if (!is_writable($target_directory)) {
        return [
            'success' => false,
            'message' => 'Upload directory is not writable: ' . $target_directory . '. Please check permissions.'
        ];
    }
    
    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = uniqid('product_', true) . '.' . $file_extension;
    $target_path = $target_directory . '/' . $new_filename;
    
    // Delete old image if exists
    if ($current_image && file_exists($target_directory . '/' . $current_image)) {
        unlink($target_directory . '/' . $current_image);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return [
            'success' => true,
            'filename' => $new_filename,
            'message' => 'Image uploaded successfully.'
        ];
    } else {
        $error = error_get_last();
        $msg = 'Failed to move uploaded file. ';
        if ($error) {
            $msg .= 'Error: ' . $error['message'];
        } else {
            $msg .= 'Check if the destination directory is writable and has enough space.';
        }
        return [
            'success' => false,
            'message' => $msg
        ];
    }
}
?>