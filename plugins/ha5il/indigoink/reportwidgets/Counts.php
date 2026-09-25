<?php namespace Ha5il\IndigoInk\reportwidgets;

use Backend\Classes\ReportWidgetBase;
use  Ha5il\IndigoInk\Models\Book;
use  Ha5il\IndigoInk\Models\Contact;
use  Ha5il\IndigoInk\Models\Event;
use Exception;

class Counts extends ReportWidgetBase
{
    protected $defaultAlias = 'counts';

    public function render()
    {
        try {
            $this->loadData();
        } catch (Exception $ex) {
            $this->vars['error'] = $ex->getMessage();
        }

        return $this->makePartial('counts');
    }

    protected function loadData()
    {
        $this->vars['book'] = Book::count();
        $this->vars['contact'] = Contact::count();
        $this->vars['event'] = Event::count();
    }
}
