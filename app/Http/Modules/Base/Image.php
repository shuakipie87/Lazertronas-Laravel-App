<?php

namespace App;

use File;

class Image
{
    /* upload image into path */
    static function uploadImage($item, $photoFile, $imagePath) {
        $imageName = $item->id.'-'.str_replace(' ', '_', $photoFile->getClientOriginalName());
        $photoFile->move(public_path().$imagePath, $imageName);
        return $imageName;
    }

    /* remove image */
    static function removeImage($photoName, $imagePath) {
        $img = public_path().$imagePath.$photoName;
        if (File::exists($img)) {
            File::delete($img);
        }
    }

    /* get img html tag */
    static function getImgHtml($photoName, $imagePath, $alt = null) {
        $img = $imagePath.$photoName;
        if (File::exists(public_path().$img) && !empty($photoName)) {
            return "<img src='".$img."' alt='".$alt."' />";
        }
        return NULL;
    }
}