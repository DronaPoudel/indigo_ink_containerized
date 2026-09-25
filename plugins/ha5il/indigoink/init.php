<?php

use Ha5il\Indigoink\Models\Book;
use Ha5il\Indigoink\Models\BookCategory;

Event::listen('ha5il.indigoink.updateBooksCategoriesCount', function ($categoryIds) {
    foreach ($categoryIds as $categoryId) {
        $booksCount = Book::whereCategoryId($categoryId)
            ->count();
        BookCategory::whereId($categoryId)
            ->update([
                'books_count' => $booksCount
            ]);
    }
});
