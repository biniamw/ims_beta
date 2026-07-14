<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * One row per (day, Spa/Salon) holding the last-issued ticket number.
   * Incremented inside a locked transaction (see
   * booking::nextAssignmentTicketNumber) so two therapist assignments
   * landing at the same instant can never be handed the same ticket —
   * the plain COUNT(*)+1 the previous generator used could race.
   */
  public function up(): void
  {
    if (Schema::hasTable('ticket_counters')) {
      return;
    }

    Schema::create('ticket_counters', function (Blueprint $table) {
      $table->id();
      $table->date('counter_date');
      $table->string('booking_type', 20);
      $table->unsignedInteger('next_number')->default(0);
      $table->timestamps();
      $table->unique(['counter_date', 'booking_type']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('ticket_counters');
  }
};
