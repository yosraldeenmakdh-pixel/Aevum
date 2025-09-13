<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SpecificJobApplicationsResource extends JsonResource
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
            'Title'=>$this->title ,
            'Description'=>$this->description ,
            'total jobs'=>$this->total_jobs ,
            'total hours'=>$this->total_hours ,
            'Rate'=>$this->rating ,
            'Skills'=>$this->skills->pluck('name')
        ];
    }
}
