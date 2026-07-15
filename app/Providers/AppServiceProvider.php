<?php

namespace App\Providers;

use App\Models\Backend\Chat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Exception;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            DB::connection()->getPdo();

            if (Schema::hasTable('common_settings')) {
                $mailConfig = DB::table('common_settings')->get();

                if ($mailConfig->isNotEmpty()) {
                    foreach ($mailConfig as $value) {
                        $name = 'app.' . $value->slug;
                        $data = ($value->slug === 'logo' || $value->slug === 'favicon')
                            ? $value->image
                            : $value->content;

                        Config::set($name, $data);
                    }
                }
            }
        } catch (Exception $e) {
            // Log all types of errors (both DB and other issues)
            Log::error('An error occurred: ' . $e->getMessage());
        }

    }
}
