<?php

namespace App\Filters ;

class ApiFilter{

//                            transfer the syntax from to :
//                                GET /jobs?
//                                category[eq]=5 &
//                                fixedPrice[gte]=100 &
//                                fixedPrice[lte]=500 &
//                                applicants[gt]=10
//
//                                         ||
//                                         ||
//                                         ||
//                                         VV
//
//                                ['category_id', '=', 5],
//                                ['fixed_price', '>=', 100],
//                                ['fixed_price', '<=', 500],
//                                ['applicants_count', '>', 10]
//

    protected $allowedParams = [] ;
    protected $columnsMap = [] ;
    protected $operatorsMap = [] ;

    public function transform($request){

        $result = [] ;

        foreach ($this->allowedParams as $param => $operators) {
            $query = $request->query($param) ;

            if(!isset($query))
                continue ;

            $column = $this->columnsMap[$param] ?? $param ;

            foreach ($operators as $item) {
                if(!isset($query[$item]))
                    continue ;
                $result[] = [$column ,$this->operatorsMap[$item] ,$query[$item]] ;
            }

        }
        return $result ;
    }
}

?>
