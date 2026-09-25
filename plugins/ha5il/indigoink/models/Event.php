<?php namespace Ha5il\IndigoInk\Models;

use Model;

/**
 * Model
 */
class Event extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];

    public $table = 'ha5il_indigoink_events';

    protected $fillable = [
        'title',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'description'
    ];

    public $rules = [
        'title' => 'bail|required|string|max:100',
        'event_date' => 'bail|required|date',
        'start_time' => 'bail|nullable',
        'end_time' => 'bail|nullable',
        'location' => 'bail|required|max:50',
        'description' => 'bail|required',
        'cover_image' => 'bail|required'
    ];

    public $attachOne = [
        'cover_image' => ['System\Models\File'],
    ];
}
