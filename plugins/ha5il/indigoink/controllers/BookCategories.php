<?php namespace Ha5il\IndigoInk\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class BookCategories extends Controller
{
    public $implement = [        'Backend\Behaviors\ListController',        'Backend\Behaviors\FormController'    ];
    
    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = [
        'ha5il.indigo-ink.manage_book_categories' 
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ha5il.IndigoInk', 'indigo-ink-books', 'indigo-ink-book-categories');
    }
}
