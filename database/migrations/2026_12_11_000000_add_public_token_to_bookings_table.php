<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('public_token', 64)->nullable()->unique()->after('booking_number');
        });

        // Give every existing booking an unguessable token
        DB::table('bookings')->whereNull('public_token')->orderBy('id')->each(function ($row) {
            DB::table('bookings')->where('id', $row->id)->update(['public_token' => Str::random(40)]);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['public_token']);
            $table->dropColumn('public_token');
        });
    }
};
