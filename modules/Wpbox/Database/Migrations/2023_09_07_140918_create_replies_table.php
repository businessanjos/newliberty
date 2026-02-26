<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRepliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('replies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->text('behavior');
            $table->text('welcome_message')->nullable();
            $table->text('description')->nullable();
            $table->string('text')->nullable();
            $table->integer('type')->default(1)->comment("1- Just a quick reply, 2-on exact match, 3-on contains");
            $table->string('trigger')->default("");
            $table->string('external_assistant_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
            $table->timestamps();
            $table->integer('used')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('replies');
    }
}
