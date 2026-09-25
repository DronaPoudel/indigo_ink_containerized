<?php namespace Ha5il\IndigoInk\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateHa5ilIndigoinkBooks extends Migration
{
    public function up()
    {
        Schema::table('ha5il_indigoink_books', function($table)
        {
            $table->integer('category_id')->nullable()->unsigned();
            $table->foreign('category_id')->references('id')->on('ha5il_indigoink_book_categories')->onDelete('set null');
        });
    }
    
    public function down()
    {
        Schema::table('ha5il_indigoink_books', function($table)
        {
            $table->dropColumn('category_id');
        });
    }
}
