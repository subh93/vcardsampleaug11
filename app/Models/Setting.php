<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $table = 'settings';
    protected $fillable = ['id','address_update_last_date','type','updated_by','phone_visibility','whatsapp_visibility','email_visibility','website_visibility','social_visibility','tittle_visibility','location_visibility','address_visibility','qrcode_visibility','logo_visibility','company_id','user_id','desigination_visibility','profile_group_id','temp_id'];
}
