<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | The bookings table was built for a care-home tour scheduler. This keeps all
 | existing rows (nothing is dropped) and makes room for handyman jobs:
 |   type         enum('tour','assessment','virtual') -> string (a service key)
 |   relationship enum NOT NULL                       -> nullable string (unused)
 |   + address, city, zip, job_description, photos
 | resident_name / attendees stay as unused legacy columns.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('type', 50)->change();
            $table->string('relationship', 50)->nullable()->change();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('address')->nullable()->after('phone');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('zip', 10)->nullable()->after('city');
            $table->text('job_description')->nullable()->after('zip');
            $table->json('photos')->nullable()->after('job_description');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['address', 'city', 'zip', 'job_description', 'photos']);
        });
        // The enum columns are intentionally not restored: widening them is lossless,
        // narrowing again could not hold the new service keys.
    }
};
