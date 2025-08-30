<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Product;


class ImportProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
       public string $filePath;

    /**
     * Create a new job instance.
     */
       public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         (new FastExcel)->import($this->filePath, function ($line) {
            return Product::create([
                'name' => $line['name'],
                'description' => $line['description'] ?? '',
                'price' => $line['price'] ?? 0,
                'category' => $line['category'] ?? 'Uncategorized',
                'stock' => $line['stock'] ?? 0,
                'image' => !empty($line['image']) ? $line['image'] : 'products/default.png',
            ]);
        });
    }
}
