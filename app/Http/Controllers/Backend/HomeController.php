<?php

namespace App\Http\Controllers\Backend;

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

class HomeController extends CoreController
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'total_clients' => 0,
            'active_clients' => 0,
            'inactive_clients' => 0,
            'active_percentage' => 0,

            'total_accounts' => 0,
            'active_account' => 0,
            'inactive_account' => 0,
            'account_queuePercentage' => 0,

            'total_deposits' => 0,
            'deposit_queuePercentage' => 0,

            'total_withdraw' => 0,
            'withdraw_queuePercentage' => 0,

            'latestAccounts' => [],

            'ClientAccountStats' => [],

            'ClientAccounts' => [],

            'DepositData' => [],
        ];

        return view('backend.home.index', compact('data'));
    }

    private function getClientCounts()
    {
        $clientCounts = DB::table('clients')
            ->selectRaw("
            COUNT(*) as total_clients,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_clients,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive_clients
        ")
            ->first();

        $activePercentage = $clientCounts->total_clients > 0
            ? round(($clientCounts->active_clients / $clientCounts->total_clients) * 100, 2)
            : 0;

        return [
            'total_clients' => $clientCounts->total_clients,
            'active_clients' => $clientCounts->active_clients,
            'inactive_clients' => $clientCounts->inactive_clients,
            'active_percentage' => $activePercentage,
        ];
    }

    private function getAccountCounts()
    {
        $accountCounts = DB::table('accounts')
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
        $depositData = DB::table('deposits')
        ->where('request_status','accepted')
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
        $withdrawData = DB::table('withdraws')
        ->where('request_status','accepted')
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

    private function getLatestAccounts()
    {
        return DB::table('accounts')
            ->leftJoin('clients', 'clients.id', '=', 'accounts.client_id')
            ->where('accounts.is_active', 1)
            ->where('accounts.request_status', 'accepted')
            ->select('accounts.*', 'clients.first_name as client_name')
            ->orderBy('accounts.created_at', 'desc')
            ->limit(7)
            ->get();
    }

    public function getClientAccountStats($mode = 'recent', $year = null)
    {
        if ($mode === 'yearly') {
            // Use the provided year or default to the current year
            $year = $year ?? now()->year;

            // Get all months of the year up to the current month
            $months = collect(range(1, now()->month))->map(function ($month) use ($year) {
                return Carbon::create($year, $month, 1);
            });

            $startDate = Carbon::create($year, 1, 1)->startOfDay();
            $endDate = now()->endOfMonth(); // End of the current month
        } else {
            // Default to recent three months, including the current month
            $months = collect([
                now()->subMonths(2)->startOfMonth(),
                now()->subMonths(1)->startOfMonth(),
                now()->startOfMonth(),
            ]);

            $startDate = now()->subMonths(2)->startOfMonth();
            $endDate = now()->endOfMonth(); // End of the current month
        }

        // Query to get data within the specified range
        $clientStats = DB::table('clients')
            ->leftJoin('accounts', 'clients.id', '=', 'accounts.client_id')
            ->whereBetween('clients.created_at', [$startDate, $endDate])
            ->where('accounts.is_active', 1)
            ->where('accounts.request_status', 'accepted')
            ->selectRaw("
            DATE_FORMAT(clients.created_at, '%Y-%m') as month,
            COUNT(DISTINCT clients.id) as total_clients,
            COUNT(DISTINCT CASE WHEN accounts.id IS NOT NULL THEN clients.id END) as clients_with_accounts
        ")
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy('month'); // Key by month for easier merging

        // Fill missing months with zero data and format months
        $formattedStats = $months->map(function ($date) use ($clientStats) {
            $monthKey = $date->format('Y-m'); // Query key
            $formattedMonth = $date->translatedFormat('M'); // Example: "Jan"

            if (isset($clientStats[$monthKey])) {
                return [
                    'month' => $formattedMonth,
                    'total_clients' => $clientStats[$monthKey]->total_clients,
                    'clients_with_accounts' => $clientStats[$monthKey]->clients_with_accounts,
                ];
            }

            return [
                'month' => $formattedMonth,
                'total_clients' => 0,
                'clients_with_accounts' => 0,
            ];
        })->toArray();

        return $formattedStats;
    }

    public function getAccountStats($mode = 'recent', $year = null)
    {
        // Use the current year if $year is not provided
        $year = $year ?? now()->year;

        // Default to recent three months, including the current month, or use the provided year for yearly stats
        if ($mode === 'yearly') {
            // Get the start and end date of the current year
            $startDate = Carbon::create($year, 1, 1)->startOfDay();
            $endDate = Carbon::create($year, 12, 31)->endOfDay();
        } else {
            // Default to the current month and previous two months (recent 3 months)
            $startDate = now()->subMonths(2)->startOfMonth();
            $endDate = now()->endOfMonth();
        }

        // Query to get the count of accounts grouped by request_status for the current year
        $accountStats = DB::table('accounts')
            ->leftJoin('clients', 'clients.id', '=', 'accounts.client_id')
            // ->where('accounts.is_active', 1)
            ->where('clients.is_active', 1)
            ->whereYear('accounts.created_at', $year) // Ensure we only get current year's data for accounts
            ->whereBetween('accounts.created_at', [$startDate, $endDate]) // Filter by the date range
            ->selectRaw("accounts.request_status, COUNT(DISTINCT accounts.id) as total_accounts") // Count accounts
            ->groupBy('accounts.request_status')
            ->get();

        // Get the predefined status names
        $status_names = get_request_status();

        // Initialize an empty array to store the formatted stats with all statuses
        $formattedStats = [];

        // Add the statuses from the query result
        foreach ($accountStats as $item) {
            $status = $item->request_status;
            if (isset($status_names[$status])) {
                // If the status exists in the mapping, replace it with the human-readable name
                $formattedStats[$status] = [
                    'request_status' => $status_names[$status],
                    'total_accounts' => $item->total_accounts,
                ];
            }
        }

        // Add missing statuses with total_accounts = 0
        foreach ($status_names as $statusKey => $statusName) {
            if (!isset($formattedStats[$statusKey])) {
                // If a status is not in the results, set total_accounts to 0
                $formattedStats[$statusKey] = [
                    'request_status' => $statusName,
                    'total_accounts' => 0,
                ];
            }
        }

        // Return the formatted stats as an array
        return array_values($formattedStats);
    }

    public function getAcceptedAccountStatsForYear($year = null)
    {
        // Use the provided year or default to the current year
        $year = $year ?? now()->year;

        // Get all months up to the current month of the specified year
        $months = collect(range(1, now()->month))->map(function ($month) use ($year) {
            return Carbon::create($year, $month, 1);
        });

        // Query to get count of accepted accounts grouped by month
        $accountStats = DB::table('accounts')
            ->whereYear('accounts.created_at', $year) // Filter by the year
            ->where('accounts.is_active', 1)
            ->where('accounts.request_status', 'accepted') // Filter by accepted request status
            ->where('accounts.is_active', 1) // Ensure accounts are active
            ->selectRaw("DATE_FORMAT(accounts.created_at, '%Y-%m') as month, COUNT(DISTINCT accounts.id) as total_accepted_accounts")
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy('month'); // Key by month for easier merging

        // Fill missing months with zero data
        $formattedStats = $months->map(function ($date) use ($accountStats) {
            $monthKey = $date->format('Y-m'); // Format month for query key
            $formattedMonth = $date->translatedFormat('M'); // Format month for output (e.g., "Jan")

            // If stats for this month are available, return them; otherwise, return zeros
            if (isset($accountStats[$monthKey])) {
                return [
                    'month' => $formattedMonth,
                    'total_accepted_accounts' => $accountStats[$monthKey]->total_accepted_accounts,
                ];
            }

            // Return zero values if there are no stats for this month
            return [
                'month' => $formattedMonth,
                'total_accepted_accounts' => 0,
            ];
        })->toArray();

        return $formattedStats;
    }


    public function getDepositStatsForThreeMonths()
    {
        // Get the current date
        $currentDate = Carbon::now();

        // Define the three months (current month, previous month, and the month before that)
        $months = collect([
            $currentDate->copy()->startOfMonth(),
            $currentDate->copy()->subMonth()->startOfMonth(),
            $currentDate->copy()->subMonths(2)->startOfMonth(),
        ]);

        // Get the start date of the three months and the end date of the current month
        $startDate = $currentDate->copy()->subMonths(2)->startOfMonth();
        $endDate = $currentDate->copy()->endOfMonth();

        // Query to get the deposit data for the last 3 months where request_status is accepted
        $depositStats = DB::table('deposits')
        ->where('is_delete',0)
            ->where('request_status', 'accepted')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("
            DATE_FORMAT(created_at, '%Y-%m') as month_year,
            SUM(amount) / 1000 as total_amount_k
        ")
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')")) // Group by formatted month
            ->orderBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->get()
            ->keyBy('month_year'); // Key by month_year for easier merging

        // Format the results, ensuring the current month and two previous months are included
        $formattedStats = $months->map(function ($date) use ($depositStats) {
            $monthYearKey = $date->format('Y-m'); // Format as 'YYYY-MM' for querying

            // Format the month in a human-readable format like 'Jan', 'Feb', etc.
            $formattedMonthYear = $date->translatedFormat('F Y');

            // Check if there is deposit data for this month
            if (isset($depositStats[$monthYearKey])) {
                return [
                    'month_year' => $formattedMonthYear,
                    'total_amount_k' => round($depositStats[$monthYearKey]->total_amount_k, 2), // Rounded to 2 decimals
                ];
            }

            // If no deposit data, set the total amount to 0
            return [
                'month_year' => $formattedMonthYear,
                'total_amount_k' => 0,
            ];
        })->toArray();

        return $formattedStats;
    }

    public function getDepositAndWithdrawStats($mode = 'recent', $monthNameFormat = 'full')
    {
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
            // Get the last three months, including the current month
            $months = collect([
                $currentDate->copy()->startOfMonth(),
                $currentDate->copy()->subMonth()->startOfMonth(),
                $currentDate->copy()->subMonths(2)->startOfMonth(),
            ]);

            $startDate = $months->last()->copy()->startOfMonth();
            $endDate = $months->first()->copy()->endOfMonth();
        }

        // Query deposits for the specified months
        $depositStats = DB::table('deposits')
        ->where('is_delete',0)
            ->where('request_status', 'accepted')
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


    public function indexOne()
    {
        return view('backend.vendor.addStore'); // For Tab 1, use 'tab2' for Tab 2
    }

    public function indexTwo(Request $request)
    {
        $vendorId = $request->get('vendor_id');
        dd($vendorId);
        return view('backend.vendor.addStore'); // For Tab 1, use 'tab2' for Tab 2
    }

    public function PermissionerrorPage(){

        return view('backend.layouts.error');
    }

    public function getHomepageData()
    {
        try {
            $yearlyClientData = $this->getClientAccountStats('yearly');

            $yearlyClientDatas = collect($this->getClientAccountStats('yearly'));
            $revenue = $this->getDepositAndWithdrawStats('all','short');

            $accountData = $this->getAcceptedAccountStatsForYear();

            return response()->json([
                'status' => 'success',
                'clientData' => $yearlyClientData,
                'accountData' => $accountData,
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
