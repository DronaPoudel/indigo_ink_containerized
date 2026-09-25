<?php namespace Ha5il\IndigoInk\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateHa5ilIndigoinkEvents extends Migration
{
    public function up()
    {
        Schema::create('ha5il_indigoink_events', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title', 100);
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location', 50);
            $table->text('description');
            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ha5il_indigoink_events');
    }
}
