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
        Schema::create('appointments_users', function (Blueprint $table) {
            //$table->id();
            //$table->timestamps();
            $table->integer("appointment_id");
            $table->foreign("appointment_id")->references("id")->on("users")->onDelete("cascade");

            $table->integer("attendee_id");
            $table->foreign("attendee_id")->references("id")->on("users")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appointments_users');
    }
};
