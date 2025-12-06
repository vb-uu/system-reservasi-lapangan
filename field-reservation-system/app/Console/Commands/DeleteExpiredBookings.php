<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeleteExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-expired-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus booking yang sudah melewati waktu selesai';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();
        
        // Hapus booking yang tanggal + end_time sudah lewat
        $deleted = \App\Models\Booking::where(function($query) use ($now) {
            $query->where('date', '<', $now->format('Y-m-d'))
                  ->orWhere(function($q) use ($now) {
                      $q->where('date', '=', $now->format('Y-m-d'))
                        ->where('end_time', '<=', $now->format('H:i:s'));
                  });
        })->delete();
        
        $this->info("Booking expired yang dihapus: {$deleted} record");
    }
}
