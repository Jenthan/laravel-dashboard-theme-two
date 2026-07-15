<?php

namespace App\Http\Middleware;


use App\Models\Backend\Commonsetting;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Exception;

class NotificationUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Ensure database connection works
            DB::connection()->getPdo();

            // Handle notifications for deposits and withdraws
            $this->setNotification('deposits', 'deposit_queue');
            $this->setNotification('withdraws', 'withdraw_queue');
        } catch (\Exception $e) {
            // Handle database connection failure
            $this->setDefaultNotifications();

            // Log the error for debugging
            Log::error('Database connection failed: ' . $e->getMessage());
        }

        return $next($request);
    }

    /**
     * Set notifications for a given table and config key.
     *
     * @param string $table
     * @param string $configKey
     */
    private function setNotification(string $table, string $configKey): void
    {
        if (Schema::hasTable($table)) {
            $notificationData = DB::table($table)
                ->where('request_status', 'processing')
                ->limit(5)
                ->get();

            Config::set("notifications.{$configKey}", $notificationData);
            Config::set("notifications.{$configKey}_count", $notificationData->count());
        } else {
            $this->setDefaultNotification($configKey);
        }
    }

    /**
     * Set default notifications for a given config key.
     *
     * @param string $configKey
     */
    private function setDefaultNotification(string $configKey): void
    {
        Config::set("notifications.{$configKey}", []);
        Config::set("notifications.{$configKey}_count", 0);
    }

    /**
     * Set default notifications for deposits and withdraws.
     */
    private function setDefaultNotifications(): void
    {
        $this->setDefaultNotification('deposit_queue');
        $this->setDefaultNotification('withdraw_queue');
    }

}
