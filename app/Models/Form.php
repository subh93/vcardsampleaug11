<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'open_form';
    protected $fillable = [
        'brand_id', 'company_id', 'created_by_user_id', 'module','tags','form_name','form_title','max_submission','closing_date','form_desc','after_submission','form_data','status',
    ];
}
