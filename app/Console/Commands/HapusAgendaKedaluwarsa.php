<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Agenda;
use Carbon\Carbon;

class HapusAgendaKedaluwarsa extends Command
{
    protected $signature = 'agenda:hapus-kedaluwarsa';

    protected $description = 'Menghapus agenda yang sudah lewat lebih dari 2 hari';

    public function handle()
    {
        $batasTanggal = Carbon::today()->subDays(2);

        $jumlah = Agenda::whereDate('tanggal', '<', $batasTanggal)
            ->delete();

        $this->info("$jumlah agenda berhasil dihapus.");
    }
}