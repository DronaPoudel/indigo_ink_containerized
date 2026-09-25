<?php

namespace Ha5il\IndigoInk\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use View;
use Ha5il\IndigoInk\Models\Book;
use Ha5il\IndigoInk\Models\BookAuthor;
use Ha5il\IndigoInk\Models\BookCategory;
use Ha5il\IndigoInk\Models\Contact;
use Ha5il\IndigoInk\Models\Event;
use Faker;
use Illuminate\Database\Eloquent\Collection;

class Development extends Controller
{
    public $requiredPermissions = [
        'ha5il.indigo-ink.access_development'
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ha5il.IndigoInk', 'indigo-ink-development');
    }

    public function index()
    {
        return View::make('ha5il.indigoink::backend.development');
    }

    public function seed()
    {
        $faker = Faker\Factory::create();
        for ($i = 0; $i < 10; $i++) {
            $bookAuthor = new BookAuthor;
            $bookAuthor->name = $faker->name;
            $bookAuthor->about_author = $faker->paragraph;
            $bookAuthor->save();

            $bookCategory = new BookCategory;
            $bookCategory->name = str_replace('.', '', $faker->sentence($nbWords = 1));
            $bookCategory->save();

            $contact = new Contact;
            $contact->name = $faker->name;
            $contact->email = $faker->email;
            $contact->subject = $faker->sentence;
            $contact->content = $faker->paragraph($nbSentences = rand(1, 5), $variableNbSentences = true);
            $contact->save();

            $event = new Event;
            $event->rules['cover_image'] = null;
            $event->title = $faker->sentence;
            $event->event_date = $faker->dateTimeBetween($startDate = 'now', $endDate = '+1 years', $timezone = null);
            $event->location = $faker->name;
            $event->description = $faker->paragraph($nbSentences = rand(3, 10), $variableNbSentences = true);
            $event->save();
        }

        $authorIds = BookAuthor::pluck('id');
        $bookCategoryIds = BookCategory::pluck('id');
        for ($i = 0; $i < 20; $i++) {
            $bookDetails = new Collection();
            $detailSections = rand(1, 5);
            for ($j = 0; $j < $detailSections; $j++) {
                $bookDetails->push([
                    'heading' => str_replace('.', '', $faker->sentence($nbWords = 1)),
                    'content' => $faker->paragraph($nbSentences = rand(3, 10), $variableNbSentences = true)
                ]);
            }
            $book = new Book;
            $book->rules['cover_image'] = null;
            $book->book_name = str_replace('.', '', $faker->sentence);
            $book->author_id = $authorIds[rand(0, count($authorIds) - 1)];
            $book->category_id = rand(0, 1) ? $bookCategoryIds[rand(0, count($bookCategoryIds) - 1)] : null;
            $book->date_published = $faker->dateTimeBetween($startDate = 'now', $endDate = '+1 years', $timezone = null);
            $book->details = $bookDetails;
            $book->save();
        }
        return redirect()->back();
    }

    public function delete()
    {
        Book::where('id', '!=', 0)->delete();
        BookAuthor::where('id', '!=', 0)->delete();
        BookCategory::where('id', '!=', 0)->delete();
        Contact::where('id', '!=', 0)->delete();
        Event::where('id', '!=', 0)->delete();
        return redirect()->back();
    }
}
