<?php

class UploadHelper {
    private static $baseDir = "../uploads/";
    private static $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private static $maxSize = 5242880; // 5MB

    /**
     * Standardize file upload process.
     * 
     * @param array $file The $_FILES['name'] array
     * @param string $subDir Sub-folder within uploads (e.g., 'places', 'assets')
     * @param string|null $oldFile Optional path of old file to delete
     * @return string|false Return relative path to DB or false on failure
     */
    public static function upload($file, $subDir = '', $oldFile = null) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Validate type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        if (!in_array($mimeType, self::$allowedTypes)) {
            return false;
        }

        // Validate size
        if ($file['size'] > self::$maxSize) {
            return false;
        }

        // Prepare directory
        $targetDir = self::$baseDir . ($subDir ? rtrim($subDir, '/') . '/' : '');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Generate unique name
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '_' . time() . '.' . $ext;
        $targetPath = $targetDir . $fileName;

        // Move file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Delete old file if provided
            if ($oldFile && file_exists("../" . $oldFile)) {
                // Prevent deleting default images if necessary
                if (strpos($oldFile, 'default') === false) {
                    unlink("../" . $oldFile);
                }
            }
            
            // Return path relative to project root
            return ($subDir ? 'uploads/' . rtrim($subDir, '/') . '/' : 'uploads/') . $fileName;
        }

        return false;
    }

    /**
     * Helper for multiple gallery uploads
     */
    public static function uploadMultiple($files, $subDir = 'places/gallery') {
        $uploadedPaths = [];
        if (!isset($files['name']) || !is_array($files['name'])) return [];

        foreach ($files['name'] as $key => $name) {
            if ($files['error'][$key] === UPLOAD_ERR_OK) {
                $fileArray = [
                    'name' => $files['name'][$key],
                    'type' => $files['type'][$key],
                    'tmp_name' => $files['tmp_name'][$key],
                    'error' => $files['error'][$key],
                    'size' => $files['size'][$key]
                ];
                
                $path = self::upload($fileArray, $subDir);
                if ($path) {
                    $uploadedPaths[] = $path;
                }
            }
        }
        return $uploadedPaths;
    }

    /**
     * Delete a file safely
     */
    public static function delete($path) {
        if ($path && file_exists("../" . $path)) {
            if (strpos($path, 'default') === false) {
                return unlink("../" . $path);
            }
        }
        return false;
    }
}
