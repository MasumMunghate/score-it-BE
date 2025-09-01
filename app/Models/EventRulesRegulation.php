<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRulesRegulation extends Model
{
    protected $table = 'events_rules_regulation';

    protected $fillable = [
       'event_id',
       'sport_id',
       'entry_type_id',
       'rules',
       'rules_document_url',
       'status'
    ];
   

}
