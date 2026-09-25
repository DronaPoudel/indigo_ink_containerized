<?php namespace Ha5il\IndigoInk\Models;

use Model;

/**
 * Model
 */
class BookAuthor extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'ha5il_indigoink_book_authors';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'bail|required|string|max:100',
        'about_author' => 'bail|required|string'
    ];
}
