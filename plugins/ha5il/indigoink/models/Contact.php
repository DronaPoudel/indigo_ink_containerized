<?php namespace Ha5il\IndigoInk\Models;

use Model;

/**
 * Model
 */
class Contact extends Model
{
    use \October\Rain\Database\Traits\Validation;

    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];

    public $table = 'ha5il_indigoink_contact';
    
    protected $fillable = [
        'name',
        'email',
        'subject',
        'content'
    ];

    public $rules = [
        'name' => 'bail|required|string|max:100',
        'email' => 'bail|nullable|e-mail|max:100',
        'subject' => 'bail|nullable|string|max:100',
        'content' => 'bail|required|string|max:1000'
    ];
}
