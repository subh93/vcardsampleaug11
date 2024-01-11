<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class Country extends Model
{
    use Sortable;
    protected $table    = 'countries';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'language_name', 'slug', 'iso', 'iso3', 'currency_code', 'currency_name', 'postal_code', 'phone_prefix', 'language', 'country_url', 'latitude_max', 'latitude_min', 'longitude_max', 'longitude_min', 'continents', 'zone', 'capital', 'population_in_crores', 'population_last_updated', 'gdp_in_crores_USD', 'gdp_last_updated', 'government', 'government_last_updated', 'prime_minister_last_updated', 'zero_mile_lattitude', 'president_last_updated', 'prime_minister', 'president', 'state_count', 'other_name', 'created_by', 'updated_by', 'deleated_at', 'created', 'modified', 'zero_mile_longitude', 'polygon_map_values', 'other_fields', 'created_at', 'updated_at'];

}
