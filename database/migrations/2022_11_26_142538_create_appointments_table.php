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

            $table->foreignId("timeslot_id")->constrained("timeslots")->onDelete("cascade");
            $table->foreignId("organizer_id")->constrained("users")->onDelete("cascade");
            $table->foreignId("invitee_id")->constrained("users")->onDelete("cascade");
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
