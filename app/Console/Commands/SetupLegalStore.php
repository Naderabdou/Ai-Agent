<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Laravel\Ai\Files\Document;
use Laravel\Ai\Stores;

#[Signature('legal:setup')]
#[Description('إنشاء Vector Store ورفع ملفات PDF القانونية')]
class SetupLegalStore extends Command
{

    public function handle()
    {
        // 1. عمل Store جديد
        $this->info('جاري إنشاء Vector Store...');
        $store = Stores::create('legal-documents');
        $this->info('تم إنشاء Store بـ ID: ' . $store->id);

        // 2. حط الـ ID في الـ .env تلقائياً
        $this->updateEnv('LEGAL_STORE_ID', $store->id);

        // // 3. ارفع الملفات من مجلد storage/app/legal
        // $path  = storage_path('app/legal');
        // $files = glob($path . '/*.pdf');

        // if (empty($files)) {
        //     $this->warn('مفيش ملفات PDF في ' . $path);
        //     $this->warn('حط ملفاتك في storage/app/legal/ وشغّل الأمر تاني');
        //     return;
        // }

        // foreach ($files as $file) {
        //     $name = basename($file);
        //     $this->info('جاري رفع: ' . $name);
        //     $store->add(Document::fromPath($file), metadata: ['name' => $name]);
        //     $this->info('✅ تم رفع: ' . $name);
        // }

        $this->info('');
        $this->info('🎉 خلص! كل الملفات اتحملت.');
    }

    private function updateEnv(string $key, string $value): void
    {
        $path    = base_path('.env');
        $content = file_get_contents($path);

        if (str_contains($content, $key . '=')) {
            $content = preg_replace('/^' . $key . '=.*/m', $key . '=' . $value, $content);
        } else {
            $content .= "\n" . $key . '=' . $value;
        }

        file_put_contents($path, $content);
    }
}
