<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegisterFreelancerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public $token , $code ;

    public function __construct($resource, $token = null , $code = null)
    {
        parent::__construct($resource);
        $this->token = $token;
        $this->code = $code ;
    }

    public static $wrap = null;


    public function toArray(Request $request): array
    {
        return [
            'Freelancer'=>[
                'Name'=>$this->name ,
                'Email'=>$this->email ,
                'Date'=>$this->created_at->format('Y-m-d') ,
            ] ,
            'Code'=>$this->code ,
            'Token'=>$this->token

        ] ;
    }
}
