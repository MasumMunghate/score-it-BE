<?php

namespace App\Services;
use App\Models\Sport;


class MasterService
{
        public function addSport($request)
            {   
                if($request->id){
                    $checkSport = Sport::find($request->id);

                    if(!$checkSport){
                        return response()->json([
                            'status' => 0,
                            'message' => 'No sport found',
                            'data' => []
                        ]);
                    }
                    
                }else{

                }
            }
}
