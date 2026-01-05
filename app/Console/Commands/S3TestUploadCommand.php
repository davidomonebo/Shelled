<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class S3TestUploadCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 's3:test-upload';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tests uploading a file to AWS S3.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            Storage::disk('s3')->put('test.txt', 'Hello from Laravel!');
            $this->info('File test.txt uploaded to S3 successfully!');
        } catch (\Exception $e) {
            $this->error('S3 Upload Failed: ' . $e->getMessage());
        }
    }
}
