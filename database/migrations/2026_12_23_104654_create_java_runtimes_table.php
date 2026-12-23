<?php

use App\Enums\JavaRuntimeOS;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('java_runtimes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->enum('type', JavaRuntimeOS::cases());
            $table->string('os');
            $table->string('sha1Hash');
            $table->integer('size');
            $table->string('url');
            $table->string('version');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('java_runtimes');
    }
};
