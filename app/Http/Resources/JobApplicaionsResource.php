<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicaionsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'Title'=>$this->title ,
            'Description'=>$this->description ,
            'Experience level' =>$this->experience_lvl ,
            'Salary' => $this->hourly_payment ?? $this->fixed_price ,
            'Number of applicants for the job' => $this->applicants_count ,
            'Job Owner Name'=>optional($this->whenLoaded('owner'))->name ,
            'Job Owner Email'=>optional($this->whenLoaded('owner'))->email ,
        ];
    }
}
