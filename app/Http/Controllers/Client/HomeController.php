<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Backend\Core\CoreController as CoreController;

use Illuminate\Support\Facades\Auth;
use jeremykenedy\LaravelRoles\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $data = [

            'total_accounts' => $this->getAccountCounts()['total_accounts'],
            'active_account' => $this->getAccountCounts()['active_account'],
            'inactive_account' => $this->getAccountCounts()['inactive_account'],
            'account_queuePercentage' => $this->getAccountCounts()['queue_percentage'],

            'total_deposits' => $this->getDepositDetails()['amounts'],
            'deposit_queuePercentage' => $this->getDepositDetails()['queue_percentage'],

           'total_withdraw' => $this->getWithdrawDetails()['amounts'],
            'withdraw_queuePercentage' => $this->getWithdrawDetails()['queue_percentage'],

            'latestDeposit' => $this->getLatestDeposit(),
            'latestWithdraw' => $this->getLatestWithdraw(),

           'DepositData' => $this->getDepositAndWithdrawStats(),
        ];
//        dd($data);

        return view('client.home.index',compact('data'));
    }

    protected function LoginUser(){
        return auth()->guard('client')->user();
    }
    private function getAccountCounts()
    {
        $client = $this->LoginUser();

        $accountCounts = DB::table('accounts')
            ->where('client_id',$client->id)
            ->selectRaw("
            COUNT(*) as total_accounts,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_account,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive_account,
            SUM(CASE WHEN request_status = 'processing' THEN 1 ELSE 0 END) as account_request_queue
        ")
            ->first();

        $queuePercentage = $accountCounts->total_accounts > 0
            ? round(($accountCounts->account_request_queue / $accountCounts->total_accounts) * 100, 2)
            : 0;

        return [
            'total_accounts' => $accountCounts->total_accounts,
            'active_account' => $accountCounts->active_account,
            'inactive_account' => $accountCounts->inactive_account,
            'queue_percentage' => $queuePercentage,
        ];
    }

    private function getDepositDetails()
    {
        $client = $this->LoginUser();
        $depositData = DB::table('deposits')
            ->where('request_status','accepted')
            ->where('client_id',$client->id)
            ->where('is_delete',0)
            ->selectRaw("
            currency,
            SUM(amount) as total_amount
        ")
            ->groupBy('currency')
            ->get();

        $amounts = $depositData->map(fn($data) => "{$data->total_amount} {$data->currency}")->implode(', ');

        $depositCounts = DB::table('deposits')
            ->where('is_delete',0)
            ->selectRaw("
            COUNT(*) as total_deposit,
            SUM(CASE WHEN request_status = 'processing' THEN 1 ELSE 0 END) as deposit_request_queue
        ")
            ->first();

        $queuePercentage = $depositCounts->total_deposit > 0
            ? round(($depositCounts->deposit_request_queue / $depositCounts->total_deposit) * 100, 2)
            : 0;

        return [
            'amounts' => $amounts,
            'queue_percentage' => $queuePercentage,
        ];
    }

    private function getWithdrawDetails()
    {
        $client = $this->LoginUser();
        $withdrawData = DB::table('withdraws')
            ->where('request_status','accepted')
            ->where('client_id',$client->id)
            ->where('is_delete',0)
            ->selectRaw("
            currency,
            SUM(amount) as total_amount
        ")
            ->groupBy('currency')
            ->get();

        $amounts = $withdrawData->map(fn($data) => "{$data->total_amount} {$data->currency}")->implode(', ');

        $withdrawCounts = DB::table('withdraws')
            ->where('is_delete',0)
            ->selectRaw("
            COUNT(*) as total_withdraw,
            SUM(CASE WHEN request_status = 'processing' THEN 1 ELSE 0 END) as withdraw_request_queue
        ")
            ->first();

        $queuePercentage = $withdrawCounts->total_withdraw > 0
            ? round(($withdrawCounts->withdraw_request_queue / $withdrawCounts->total_withdraw) * 100, 2)
            : 0;

        return [
            'amounts' => $amounts,
            'queue_percentage' => $queuePercentage,
        ];
    }

    private function getLatestDeposit()
    {
        $client = $this->LoginUser();
        $depositData = DB::table('deposits')
            ->where('client_id',$client->id)
            ->where('is_delete',0)
            ->orderBy('created_at','desc')
            ->limit(10)
            ->get();


        return $depositData;
    }

    private function getLatestWithdraw()
    {
        $client = $this->LoginUser();
        $withdrawData = DB::table('withdraws')
            ->where('client_id',$client->id)
            ->where('is_delete',0)
            ->orderBy('created_at','desc')
            ->limit(10)
            ->get();

        return $withdrawData;
    }

    public function getDepositAndWithdrawStats($mode = 'recent', $monthNameFormat = 'full')
    {
        $client = $this->LoginUser();
        // Get the current date
        $currentDate = Carbon::now();

        if ($mode === 'all') {
            // Get all months up to the current month in the current year (including the current month)
            $months = collect(range(1, $currentDate->month))->map(function ($month) use ($currentDate) {
                return Carbon::create($currentDate->year, $month, 1);
            });

            // Start from the beginning of the year and end with the current month
            $startDate = Carbon::create($currentDate->year, 1, 1)->startOfMonth();
            $endDate = $currentDate->copy()->endOfMonth(); // Include the current month
        } else { // 'recent' mode
            // Get the last four months, including the current month
            $months = collect([
                $currentDate->copy()->startOfMonth(),  // Current month
                $currentDate->copy()->subMonth()->startOfMonth(),  // Previous month
                $currentDate->copy()->subMonths(2)->startOfMonth(),  // 2 months ago
                $currentDate->copy()->subMonths(3)->startOfMonth(),  // 3 months ago
            ]);

            $startDate = $months->last()->copy()->startOfMonth();  // The start of the oldest month (3 months ago)
            $endDate = $months->first()->copy()->endOfMonth();  // The end of the current month
        }

        // Query deposits for the specified months
        $depositStats = DB::table('deposits')
            ->where('is_delete',0)
            ->where('request_status', 'accepted')
            ->where('client_id',$client->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("
        DATE_FORMAT(created_at, '%Y-%m') as month_year,
        SUM(amount) / 1000 as total_amount_k
    ")
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->get()
            ->keyBy('month_year');

        // Query withdraws for the specified months
        $withdrawStats = DB::table('withdraws')
            ->where('client_id',$client->id)
            ->where('is_delete',0)
            ->where('request_status', 'accepted')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("
        DATE_FORMAT(created_at, '%Y-%m') as month_year,
        SUM(amount) / 1000 as total_withdraw_k
    ")
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->get()
            ->keyBy('month_year');

        // Format the results
        $formattedStats = $months->map(function ($date) use ($depositStats, $withdrawStats, $monthNameFormat) {
            $monthYearKey = $date->format('Y-m'); // Format as 'YYYY-MM' for querying

            // Format the month name
            $formattedMonthYear = $monthNameFormat === 'short'
                ? $date->translatedFormat('M') // e.g., 'Oct 2024'
                : $date->translatedFormat('F Y'); // e.g., 'October 2024'

            return [
                'month_year' => $formattedMonthYear,
                'total_amount_k' => isset($depositStats[$monthYearKey])
                    ? round($depositStats[$monthYearKey]->total_amount_k, 2)
                    : 0,
                'total_withdraw_k' => isset($withdrawStats[$monthYearKey])
                    ? round($withdrawStats[$monthYearKey]->total_withdraw_k, 2)
                    : 0,
            ];
        })->toArray();

        return $formattedStats;
    }

    public function getHomepageData()
    {
        try {

            $revenue = $this->getDepositAndWithdrawStats('all','short');

            return response()->json([
                'status' => 'success',

                'revenue' => $revenue,
            ]);
        }catch (\Exception $exception){
            return response()->json([
                'status' => 'error',
                'message' => 'Account not found.',
            ], 404);
        }



    }
}
