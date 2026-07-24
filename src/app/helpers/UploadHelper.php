<?php

class UploadHelper
{
    public static function uploadImage($file, $folder, $oldImage = null)
    {
        if (
            !isset($file) ||
            $file["error"] === UPLOAD_ERR_NO_FILE
        ) {
            return $oldImage;
        }

        // Kiểm tra lỗi upload
        if ($file["error"] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Kiểm tra có phải ảnh thật không
        if (getimagesize($file["tmp_name"]) === false) {
            return false;
        }

        // Kiểm tra định dạng
        $allowedExtensions = ["jpg", "jpeg", "png", "gif", "webp"];

        $extension = strtolower(
            pathinfo($file["name"], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowedExtensions)) {
            return false;
        }

        // Kiểm tra dung lượng (5MB)
        if ($file["size"] > 5 * 1024 * 1024) {
            return false;
        }

        $fileName = uniqid("", true) . "." . $extension;

        $uploadDir = __DIR__ . "/../../public/img/$folder/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . $fileName;

        if (!move_uploaded_file($file["tmp_name"], $destination)) {
            return false;
        }

        if (
            $oldImage &&
            file_exists($uploadDir . $oldImage)
        ) {
            unlink($uploadDir . $oldImage);
        }

        return $fileName;
    }

    public static function deleteImage($image, $folder)
    {
        if (empty($image)) {
            return false;
        }

        $filePath = __DIR__ . "/../../public/img/$folder/" . $image;

        if (file_exists($filePath)) {
            return unlink($filePath);
        }

        return false;
    }
}
