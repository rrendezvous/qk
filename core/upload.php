<?php

// Saves an uploaded image under a name made by the server.
// Returns the new file name, or null if the file is not an accepted image.
function save_image_upload(array $file, string $dir, string $prefix): ?string
{
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

    if ($file['size'] > 5 * 1024 * 1024) {
        return null;
    }

    // Read the type from the file's contents, never from the name or the browser.
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($extensions[$info[2]])) {
        return null;
    }

    $fileName = $prefix . bin2hex(random_bytes(16)) . '.' . $extensions[$info[2]];

    return move_uploaded_file($file['tmp_name'], $dir . $fileName) ? $fileName : null;
}
