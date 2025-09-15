<?php

namespace App\Services;
use App\Models\Sport;
use App\Models\SportType;
use App\Models\EntryTypes;
use App\Models\WeightCategories;
use App\Models\GenderParticipation;

class MasterService
{
       public function addSport($request)
        {   
            if ($request->id) {
                $checkSport = Sport::find($request->id);

                if (!$checkSport) {
                    return null; // agar record nahi mila
                }

                $checkSport->name = $request->name;
                $checkSport->is_bout_type = $request->is_bout_type;
                $checkSport->status = $request->status;
                $checkSport->icon = $request->icon; // agar update me icon bhi hai to
                $checkSport->save();

                return $checkSport;
            } else {
                $sportInfo = $request->all();
                $data = Sport::create($sportInfo);
                return $data;
            }
        }
        public function sportType($request)
        {
                if($request->id){
                    $findSportType = SportType::find($request->id);

                    if(!$findSportType){
                        return null;
                    }

                    $findSportType->title  = $request->name;
                    $findSportType->status = $request->status;
                    $findSportType->save();

                    return $findSportType;  // update hone ke baad return
                } else {
                    $requestData = $request->all();
                    $data = SportType::create($requestData);
                    return $data;
                }
        }
        public function entryType($request)
        {
            if($request->id)
            {
                $entryType = EntryTypes::find($request->id);

                if(!$entryType){
                    return null;
                }

                
            }
        }
        public function ageCategory($request)
        {
            if ($request->id) {
                $findId = AgeCategories::find($request->id);
                if (!$findId) {
                    return "ID not found";
                }
                $findId->title    = $request->title;
                $findId->min_age  = $request->min_age;
                $findId->max_age  = $request->max_age;
                $findId->status   = $request->status ?? $findId->status; 
                $findId->save();
                return $findId;
            } else {
                $requestData = $request->all();
                $requestData['status'] = "ACTIVE"; 

                $data = AgeCategories::create($requestData);
                return $data;
            }
        }
        public function weightCategory($request){
           if($request->id){
                $checkId = WeightCategories::find($request->id);
                if(!$checkId){
                    return 'Id is not present';
                }
              $checkId->title = $request->title;
              $checkId->min_weight = $request->min_weight;
              $checkId->max_weight = $request->max_weight;
              $checkId->status = $request->status;
               $checkId->save();
              return $checkId;
           }else{
            $requestData = $request->all();
            $requestData['status'] = "ACTIVE";
            $data = WeightCategories::create($requestData);
            return $data;
           }
        }   
         public function gendarParticipant($request){
           if($request->id){
                $checkId = GenderParticipation::find($request->id);
                if(!$checkId){
                    return 'Id is not present';
                }
              $checkId->title = $request->title;
              $checkId->status = $request->status;
               $checkId->save();
              return $checkId;
           }else{
            $requestData = $request->all();
            $requestData['status'] = "ACTIVE";
            $data = GenderParticipation::create($requestData);
            return $data;
           }
        } 
}
