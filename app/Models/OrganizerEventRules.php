<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerEventRules extends Model
{
    protected $table = 'organizers_event_rules';

    protected $fillable = [
        'event_id',
      'sport_id',
      'entry_type_id',
      'rules',
      'rules_document_url',
      'more_rules_regulations',
       'status'
    ];
            

}
