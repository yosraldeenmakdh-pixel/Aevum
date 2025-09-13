<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FreelancerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ID'=>$this->id ,
            'Name'=>$this->name ,
            'Email'=>$this->email ,
            'Type'=>$this->type ,
            'Date'=>$this->created_at->format('Y-m-d')
        ] ;
    }
}
