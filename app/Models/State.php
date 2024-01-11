<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class State extends Model
{
    use Sortable;
    protected $table = 'states';

    protected $fillable = [
        'name', 
        'capital',
        'slug', 
        'area', 
        'population_in_crores', 
        'population_last_updated', 
        'state_government', 
        'state_government_last_updated',
        'language_name', 
        'gdp_in_crores_USD', 
        'gdp_last_updated',
        'district_count', 
        'other_name', 
        'state_code', 
        'neighbour_state', 
        'literacy_rate', 
        'literacy_last_updated',  
        'latitude_min', 
        'latitude_max', 
        'longitude_max', 
        'longitude_min',  
        'country_id', 
        'created_at', 
        'updated_at', 
        'created_by', 
        'updated_by',
        'zero_mile_lattitude',  
        'zero_mile_longitude',  
        'polygon_map_values',   
         'other_fields' ,

    ];
    
    
}
