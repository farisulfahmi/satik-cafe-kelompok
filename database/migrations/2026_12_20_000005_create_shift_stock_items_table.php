                                                                                                                                            <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_stock_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_handover_id')->constrained('shift_handovers')->cascadeOnDelete();
            $table->string('item_name');
            $table->string('unit');
            $table->decimal('opening_stock', 8, 2);
            $table->decimal('closing_stock', 8, 2);
            $table->decimal('minimum_stock', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_stock_items');
    }
};