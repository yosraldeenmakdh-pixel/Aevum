<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'job id' => $this->id ,
            'owner name' => optional($this->whenLoaded('owner'))->name ,
            'owner rating' => optional($this->whenLoaded('owner'))->rating ?? 'UnRated' ,
            'worker name' => optional($this->whenLoaded('work'))->name ?? 'No One' ,
            'category' => optional($this->whenLoaded('category'))->name ,
            'title' => $this->title ,
            'description' => $this->description ,
            'qualifications'=>$this->qualifications ,
            'experience level'=>$this->experience_lvl ,
            'scope'=>$this->scope ,
            'duration'=>$this->duration ,
            'payment'=>$this->hourly_payment ?? $this->fixed_price ,
            'status'=>$this->status ,
            'applicants count'=>$this->applicants_count ,
            'skills' => $this->whenLoaded('skills', fn() => $this->skills()->pluck('name')) ,
            'posted at'=>$this->created_at->diffForHumans()
        ] ;
    }
}
