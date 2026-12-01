<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('match_data', function (Blueprint $table) {
            $table->id();
            $table->string('match_name');
            $table->date('match_date')->nullable();
            $table->string('ball_type')->nullable();
            $table->integer('overs')->nullable();
            $table->decimal('total_fees', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('matches');
    }
}
