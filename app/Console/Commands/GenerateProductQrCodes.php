<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateProductQrCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:generate-qr-codes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR codes for products that don\'t have one';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $products = Product::whereNull('qr_code')->orWhere('qr_code', '')->get();
        
        if ($products->isEmpty()) {
            $this->info('All products already have QR codes.');
            return 0;
        }

        $this->info("Generating QR codes for {$products->count()} products...");

        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        foreach ($products as $product) {
            $product->qr_code = 'PRD-' . strtoupper(Str::random(8));
            $product->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('QR codes generated successfully!');

        return 0;
    }
}
