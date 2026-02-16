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
        Schema::create('airs', function (Blueprint $table) {
            $table->id();
            $table->string('Location');
            $table->float('Temp');
            $table->decimal('pH', 10, 2);
            $table->decimal('ppt', 10, 2);
            $table->decimal('mScm', 10, 2);
            $table->decimal('saltpercent', 10, 2);
            $table->float('saltppt');
            $table->decimal('saltSG', 10, 4);
            $table->float('mV');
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
        Schema::dropIfExists('airs');
    }
};
