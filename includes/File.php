<?php
class File {

    public function read($filePath) {
        if (!file_exists($filePath)) {
            throw new Exception("File not found: " . $filePath);
        }
        return file_get_contents($filePath);
    }

    public function write($filePath, $content) {
        return file_put_contents($filePath, $content);
    }

    public function isImage($filePath) {
        $imageTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];
        $detectedType = exif_imagetype($filePath);
        return in_array($detectedType, $imageTypes);
    }

    public function checkSize($filePath, $maxSize) {
        return filesize($filePath) <= $maxSize;
    }
}