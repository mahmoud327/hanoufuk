<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;


class Faq extends Model
{
    use HasTranslations;
    public $translatable = ['title','description'];
    protected $guarded = ['id'];
    protected $table = "faqs";




}

