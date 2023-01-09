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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean("email_notifications");
            $table->string("faculty");
            $table->boolean("is_professor"); //ture -> professor | false -> student
            $table->boolean("needs_password_change");
            $table->boolean("is_pending");
            $table->boolean("is_admin");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn("email_notifications");
            $table->dropColumn("faculty");
            $table->dropColumn("is_professor"); //ture -> professor | false -> student
            $table->dropColumn("needs_password_change");
            $table->dropColumn("is_pending");
            $table->dropColumn("is_admin");
        });
    }
};
