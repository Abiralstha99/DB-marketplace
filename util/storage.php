<!-- Author : Abiral Shrestha
This file contains cloudinary config and helper functions -->

<?php

require_once __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

use Cloudinary\Configuration\Configuration;

Configuration::instance($_ENV['CLOUDINARY_URL']);

use Cloudinary\Api\Upload\UploadApi;

// Author: Abiral Shrestha
// Uploads an image to cloudinary
function uploadImage($filePath) {
    // Upload to Cloudinary
    $result = (new UploadApi())->upload($filePath);
     // Return the image URL and public ID for database storage.
    return [
        'image_url' => $result['secure_url'],
        'public_id' => $result['public_id']
    ];
}

// Author: Abiral Shrestha
// Deletes an image from Cloudinary.
function deletePhoto($publicId) {
    $result = (new UploadApi())->destroy($publicId);
    // return the confirmation as a boolean value
    return $result['result'] === 'ok';
}