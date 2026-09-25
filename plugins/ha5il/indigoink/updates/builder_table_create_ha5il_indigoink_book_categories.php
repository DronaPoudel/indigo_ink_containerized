<?php namespace Ha5il\IndigoInk\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateHa5ilIndigoinkBookCategories extends Migration
{
    public function up()
    {
        Schema::create('ha5il_indigoink_book_categories', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name', 100);
            $table->integer('books_count')->unsigned()->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ha5il_indigoink_book_categories');
    }
}
