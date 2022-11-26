<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->timestamp("from");
            $table->timestamp("to");
            $table->boolean("is_accepted");
            $table->string("rejection_reason");

            $table->bigInteger("timeslot_id")->unsigned();
            $table->foreign("timeslot_id")->references("id")->on("users")->onDelete("cascade");

            $table->bigInteger("organizer_id")->unsigned();
            $table->foreign("organizer_id")->references("id")->on("users")->onDelete("cascade");

            $table->bigInteger("invitee_id")->unsigned();
            $table->foreign("invitee_id")->references("id")->on("users")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appointments');
    }
};
