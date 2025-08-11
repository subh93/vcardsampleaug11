<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $table = "companies";

    protected $fillable = [
        'name', 'slug','logo','cover_photo','phone','email','description','country_code','contact_person','theme','type_of_company','location','location_type','industry','status'
    ];
    public static $validatecreate = [
        'name' => 'required|string|regex:/^[A-Za-z\s_-]+$/',
        // 'phone' => 'required|digits:10|numeric|unique:companies,phone',
        'contact_person' => 'required|string|regex:/^[A-Za-z\s_-]+$/',
        'location' => 'required',
        'logo' => 'required',
        'description' => 'nullable',
        'status'=> 'required',
    ];

}
