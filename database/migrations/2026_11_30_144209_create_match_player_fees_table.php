<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchPlayerFeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('match_player_fees', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('match_id');
            $table->unsignedBigInteger('player_id');

            $table->decimal('actual_fee', 10, 2)->default(0);
            $table->decimal('paid_fee', 10, 2)->default(0);
            $table->decimal('pending_fee', 10, 2)->default(0);

            $table->enum('payment_status', [
                'Pending',
                'Partial',
                'Completed'
            ])->default('Pending');

            $table->timestamps();

            $table->foreign('match_id')
                ->references('id')
                ->on('matches')
                ->onDelete('cascade');

            $table->foreign('player_id')
                ->references('id')
                ->on('players')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('match_player_fees');
    }
}
