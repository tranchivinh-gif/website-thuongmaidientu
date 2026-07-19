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

        $extension = strtolower(
            pathinfo($file["name"], PATHINFO_EXTENSION)
        );

        $fileName = uniqid() . "." . $extension;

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
            // $oldFile = $uploadDir . $oldImage;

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
