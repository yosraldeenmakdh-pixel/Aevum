<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class JobCollection extends ResourceCollection
{
    public $paginate ;

    public function __construct($jobs ,$paginate) {
        parent::__construct($jobs) ;
        $this->paginate = $paginate;
    }

    public function toArray(Request $request): array
    {
        return [
            'jobs'=> JobResource::collection($this->collection) ,
            'paginate'=>[
                'total' => $this->paginate->total(),
                'count' => $this->paginate->count(),
                'per_page' => $this->paginate->perPage(),
                'current_page' => $this->paginate->currentPage(),
                'total_pages' => $this->paginate->lastPage()
            ]
        ] ;
    }
}
