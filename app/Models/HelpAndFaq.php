<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpAndFaq extends Model
{
    protected $table = 'help_and_faq';

    protected $fillable = [
       'organizer_id',
       'question',
       'answer',
    ];
}
