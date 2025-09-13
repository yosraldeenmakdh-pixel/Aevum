<?php
namespace App\Traits ;
use Illuminate\Http\Request;

trait UploadPhotoTrait{

    public function uploadPhoto(Request $request ,$foldername ,$disk){
        $photo = time().'_'. $request->file('photo')->getClientOriginalName() ;
        $request->file('photo')->storeAs($foldername,$photo,$disk) ;
        return $photo ;
    }
}
?>
