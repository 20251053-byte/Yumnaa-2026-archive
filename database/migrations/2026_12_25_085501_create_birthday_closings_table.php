
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birthday_closings', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default("AND THAT'S A WRAP ON 19.");
            $table->text('message')->nullable();
            $table->string('signature')->default('Yumnaa');
            $table->string('footer')->default('END OF ARCHIVE · DECEMBER 25, 2026');
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_closings');
    }
};
