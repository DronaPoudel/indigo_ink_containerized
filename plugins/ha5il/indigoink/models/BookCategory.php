<?php namespace Ha5il\IndigoInk\Models;

use Model;

/**
 * Model
 */
class BookCategory extends Model
{
    use \October\Rain\Database\Traits\Validation;
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'ha5il_indigoink_book_categories';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
