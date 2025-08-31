    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('activities', function (Blueprint $table) {
            if (!Schema::hasColumn('activities', 'message')) {
                $table->string('message')->after('type')->nullable();
            }
            if (Schema::hasColumn('activities', 'description')) {
                // keep both for backfill; drop later if desired
            }
        });

        // Backfill message from description if needed
        if (Schema::hasColumn('activities', 'description')) {
            DB::table('activities')->whereNull('message')->update([
                'message' => DB::raw('description')
            ]);
        }
    }

    public function down()
    {
        Schema::table('activities', function (Blueprint $table) {
            if (Schema::hasColumn('activities', 'message')) {
                $table->dropColumn('message');
            }
        });
    }
};


