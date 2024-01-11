<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'company_id', 'brand_code', 'email', 'phone', 'contact_person', 'logo', 'status', 'created_by'
    ];
    public $sortable = ['id','name', 'company_id', 'brand_code', 'email', 'phone', 'contact_person', 'logo', 'status', 'created_by','created_at','updated_at'];
    public static $validatecreate = [
        'name' => 'required|string|regex:/(^[A-Za-z_-]+$)/',
        'brand_code' => 'nullable|string',
        'phone' => 'required',
        'email' => 'required',
        'contact_person' => 'nullable|string',
        'logo' => 'nullable',
        'created_by' => 'nullable|string|max:255',
        'company_id' => 'nullable|int',
        'status' => 'required'
    ];
    public static $validateupdate = [
        'name' => 'required|string|regex:/(^[A-Za-z_-]+$)/',
        'brand_code' => 'nullable|string',
        'phone' => 'required',
        'email' => 'required',
        'contact_person' => 'nullable|string',
        'logo' => 'nullable',
        'created_by' => 'nullable|string|max:255',
        'company_id' => 'nullable|int',
        'status' => 'required'
    ];
}
