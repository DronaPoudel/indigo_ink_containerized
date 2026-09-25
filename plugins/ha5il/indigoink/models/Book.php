<?php namespace Ha5il\IndigoInk\Models;

use Model;
use Event;

/**
 * Model
 */
class Book extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];

    protected $jsonable = ['details'];

    public $table = 'ha5il_indigoink_books';

    public $rules = [
        'book_name' => 'bail|required|string|max:100',
        'author_id' => 'bail|nullable',
        'date_published' => 'bail|required|date',
        'cover_image' => 'bail|required',
        'details' => 'bail|required'
    ];

    public $attachOne = [
        'cover_image' => ['System\Models\File'],
    ];

    public $belongsTo = [
        'author' => [
            'Ha5il\IndigoInk\Models\BookAuthor',
            'key' => 'author_id'
        ],
        'category' => [
            'Ha5il\IndigoInk\Models\BookCategory',
            'key' => 'category_id'
        ]
    ];

    public function beforeCreate()
    {
        $this->author_id ?: $this->author_id = null;
        $this->category_id ?: $this->category_id = null;
    }

    public function afterCreate()
    {
        if($this->category_id) {
            Event::fire('ha5il.indigoink.updateBooksCategoriesCount', [[$this->category_id]]);
        }
    }

    public function beforeUpdate()
    {
        $this->author_id ?: $this->author_id = null;
        $this->category_id ?: $this->category_id = null;
    }
    
    public function afterUpdate()
    {
        if($this->getOriginal('category_id') != $this->category_id) {
            Event::fire('ha5il.indigoink.updateBooksCategoriesCount', [[$this->getOriginal('category_id'), $this->category_id]]);
        }
    }

    public function afterDelete()
    {
        Event::fire('ha5il.indigoink.updateBooksCategoriesCount', [[$this->category_id]]);
    }

    public function afterRestore()
    {
        Event::fire('ha5il.indigoink.updateBooksCategoriesCount', [[$this->category_id]]);
    }

    public function getAuthorIdOptions()
    {
        return BookAuthor::lists('name', 'id');
    }

    public function getCategoryIdOptions()
    {
        return BookCategory::lists('name', 'id');
    }
}
