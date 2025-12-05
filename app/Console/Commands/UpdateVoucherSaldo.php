<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Voucher;

class UpdateVoucherSaldo extends Command
{
    protected $signature = 'voucher:reset-saldo';
    protected $description = 'Reset voucher saldo to 15,000 daily at midnight';

    public function handle()
    {
        $updated = Voucher::query()->update([
            'saldo' => 15000,
            'sisa_saldo' => 15000,
            'tanggal_berlaku' => now(),
        ]);

        $this->info("Successfully reset saldo for {$updated} vouchers.");
    }
}