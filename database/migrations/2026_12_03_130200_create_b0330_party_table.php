<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0330_party', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('chart_no');
            $table->unsignedInteger('visit_count')->default(0);
            $table->date('next_visit')->nullable();
            $table->string('location_name');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0330_party');
    }
};
