<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Generate transaksi dummy untuk 2 bulan terakhir, supaya chart pendapatan
     * mingguan di dashboard admin & laporan PDF langsung ada datanya.
     */
    public function run(): void
    {
        $buyers = User::where('role', 'user')->get();
        $cards = Card::all();

        if ($buyers->isEmpty() || $cards->isEmpty()) {
            $this->command?->warn('Lewati TransactionSeeder: butuh minimal 1 user pembeli dan beberapa kartu (jalankan UserSeeder & CardSeeder dulu).');
            return;
        }

        // Kosongkan data lama supaya tidak dobel kalau seeder dijalankan berkali-kali
        Transaction::query()->delete();

        // 2 bulan terakhir, termasuk bulan berjalan
        for ($bulanKe = 1; $bulanKe >= 0; $bulanKe--) {
            $bulan = now()->subMonths($bulanKe);
            $jumlahTransaksiBulanIni = rand(20, 35);

            for ($i = 0; $i < $jumlahTransaksiBulanIni; $i++) {
                $tanggal = $bulan->copy()
                    ->startOfMonth()
                    ->addDays(rand(0, $bulan->daysInMonth - 1))
                    ->addHours(rand(9, 21))
                    ->addMinutes(rand(0, 59));

                // Kalau kebetulan hasilnya di masa depan (bulan berjalan), mundurkan ke hari ini
                if ($tanggal->isFuture()) {
                    $tanggal = now()->subHours(rand(1, 72));
                }

                $card = $cards->random();
                $buyer = $buyers->random();

                // ~75% sukses, ~15% masih pending, ~10% gagal — biar laporan realistis
                $roll = rand(1, 100);
                $status = $roll <= 75 ? 'success' : ($roll <= 90 ? 'pending' : 'failed');

                // created_at/updated_at tidak ada di $fillable Transaction, jadi diisi
                // langsung sebagai properti (bukan lewat create()) supaya tanggalnya
                // benar-benar tersebar 2 bulan terakhir, bukan selalu "sekarang".
                $transaction = new Transaction([
                    'user_id' => $buyer->id,
                    'card_id' => $card->id,
                    'amount' => $card->price,
                    'status' => $status,
                ]);
                $transaction->timestamps = false;
                $transaction->created_at = $tanggal;
                $transaction->updated_at = $tanggal;
                $transaction->save();
            }
        }

        $this->command?->info('TransactionSeeder selesai: data dummy 2 bulan terakhir berhasil dibuat.');
    }
}
