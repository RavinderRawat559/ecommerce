<?php

namespace App\Traits;

use Illuminate\Http\Request;


trait ImageUploadTrait
{
    public function uploadImage(Request $request, $inputName, $path)
    {
        if ($request->hasFile($inputName)) {
            $image = $request->{$inputName};
            $ext =   $image->getClientOriginalExtension();
            $imageName = 'media_'.uniqid().'.'.$ext;
            $image->move(public_path($path), $imageName);

            return $path . '/' . $imageName;
        }
        return null;
    }


    public function uploadMultiImage(Request $request, $inputName, $path)
    {
        $imagePath = [];
        if ($request->hasFile($inputName)) {
            $images = $request->{$inputName};
            
            foreach($images as $image){
            $ext =   $image->getClientOriginalExtension();
            $imageName = 'media_'.uniqid().'.'.$ext;
            $image->move(public_path($path), $imageName);
        
            $imagePath[] = $path.'/'. $imageName;
               
        }
        return  $imagePath;
    }
    
    }

    
         
    public function updateImage(Request $request, $inputName, $path, $oldImage = null)
    {
        
        if ($request->hasFile($inputName)) {
          
            if ($oldImage && file_exists(public_path($oldImage))) {
                unlink(public_path($oldImage));
            }

          
            return $this->uploadImage($request, $inputName, $path);
        }

        return $oldImage;
    }
    
}