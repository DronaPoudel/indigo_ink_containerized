<?php namespace Ha5il\IndigoInk\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateHa5ilIndigoinkBooks extends Migration
{
    public function up()
    {
        Schema::create('ha5il_indigoink_books', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('book_name', 100);
            $table->text('details');
            $table->integer('author_id')->unsigned()->nullable();
            $table->foreign('author_id')->references('id')->on('ha5il_indigoink_book_authors')->onDelete('set null');
            $table->date('date_published')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ha5il_indigoink_books');
    }
}
