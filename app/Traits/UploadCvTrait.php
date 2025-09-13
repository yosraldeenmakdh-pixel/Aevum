<?php
namespace App\Traits ;
use Illuminate\Http\Request;

trait UploadCvTrait{

    public function uploadCv(Request $request ,$foldername ,$disk){
        $cv = time() .'_'.$request->file('cv')->getClientOriginalName() ;
        $request->file('cv')->storeAs($foldername ,$cv ,$disk) ;
        return $cv ;
    }

}

?>
