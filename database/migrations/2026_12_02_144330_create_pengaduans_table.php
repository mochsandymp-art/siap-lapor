
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();

            // ID masyarakat yang membuat pengaduan
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Informasi pengaduan
            $table->string('judul');
            $table->string('kategori');
            $table->text('isi');
            $table->string('lokasi');
            $table->string('foto')->nullable();

            // Status pengaduan
            $table->string('status')->default('Baru');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
