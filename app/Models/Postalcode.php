<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postalcode extends Model
{
    use HasFactory;

    protected $table        = 'postal_codes';
    protected $primaryKey   = 'id';
    public static $params   = ['headers' => [ 'Accept' => 'application/json',]];
    protected $fillable     = ['id', 'postal_code','place_name','country','city','district','state','latitude','longitude','createdby_userid','updatedby_userid','status'];
}