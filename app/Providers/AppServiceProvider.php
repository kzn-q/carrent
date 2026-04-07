<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Bootstrap pagination
        Paginator::useBootstrap();

        /*
         * إصلاح Storage URL لـ XAMPP + php artisan serve
         *
         * المشكلة: php artisan serve يضبط APP_URL على 127.0.0.1:8000
         * حتى لو في .env مكتوب localhost/carrent-pro/public
         * هذا يخلي Storage::url() يرجع URL غلط.
         *
         * الحل: نضبط url ديال disk 'public' ديناميكياً
         * بناءً على الـ request الفعلي — هكذا يشتغل مع:
         *   - php artisan serve  → http://127.0.0.1:8000/storage
         *   - Apache/XAMPP       → http://localhost/carrent-pro/public/storage
         *   - أي بيئة أخرى       → تلقائياً
         */
        $this->app->booted(function () {
            if ($this->app->runningInConsole()) {
                return; // مكنديروش هذا في console commands
            }

            try {
                $request = request();
                if ($request) {
                    // نبنيو base URL من الـ request الفعلي
                    $baseUrl = $request->getSchemeAndHttpHost()
                             . $request->getBaseUrl();

                    // نحدثو config ديال storage disk
                    config([
                        'filesystems.disks.public.url' => $baseUrl . '/storage'
                    ]);
                }
            } catch (\Throwable $e) {
                // نتجاهلو الخطأ ونتركو القيمة الافتراضية
            }
        });
    }
}
