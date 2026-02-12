<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crew_member_id')->constrained()->onDelete('cascade');
            $table->string('month', 7);
            $table->decimal('gross_pay', 10, 2);
            $table->decimal('tax_amount', 10, 2);
            $table->decimal('net_pay', 10, 2);
            $table->timestamps();

            $table->unique(['crew_member_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_entries');
    }
};
