<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PengembalianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pick an admin/petugas user for id_user processor
        $processor = User::where('role', 'admin')->first()
            ?? User::where('role', 'petugas')->first();

        if (! $processor) {
            return;
        }

        // Build source records from peminjaman rows with status in ['kembali','selesai']
        $peminjamans = Peminjaman::whereIn('status', ['kembali', 'selesai'])->get();

        if ($peminjamans->isEmpty()) {
            return;
        }

        foreach ($peminjamans as $peminjaman) {
            // For seeding, let's assume it was returned on the scheduled date or slightly after
            // If we want to simulate lateness, we can logic it out.
            // For simplicity and matching requirements, we calculate terlambat based on a mock return date.
            $tanggalHarusKembali = Carbon::parse($peminjaman->tanggal_kembali);
            $tanggalDikembalikan = $tanggalHarusKembali->copy();

            $terlambat = 0;
            $denda = 0;

            Pengembalian::updateOrCreate(
                ['id_peminjaman' => $peminjaman->id_peminjaman],
                [
                    'id_user' => $processor->id_user,
                    'tanggal_dikembalikan' => $tanggalDikembalikan->toDateString(),
                    'terlambat' => $terlambat,
                    'denda' => $denda,
                    'jumlah_kembali' => $peminjaman->jumlah_pinjam,
                ]
            );
        }
    }
}
