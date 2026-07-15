<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Backend\Catalog;
use App\Models\Backend\Event;
use App\Models\Backend\Vendorstore;
use App\Models\Backend\Catalogsort;
use App\Models\Backend\Catalogreview;
use App\Models\Backend\Catalogviewcount;
use App\Models\Backend\Eventreview;


class ProductSort extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'productsort:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Catalogsort::truncate();
       // $catalogs = Catalog::all();

        $catalogs = DB::table('catalogs')
        ->join('countries', 'countries.id', '=', 'catalogs.country_id')
        ->join('cities', 'cities.id', '=', 'catalogs.city_id')
        ->join('catalogcategories', 'catalogcategories.id', '=', 'catalogs.category_id')
        ->join('vendors', 'vendors.id', '=', 'catalogs.created_by')
        ->join('business', 'business.id', '=', 'catalogs.business_id')
        ->join('vendorstores', 'vendorstores.id', '=', 'catalogs.store_id')
        ->where('catalogs.is_active', '=', 1)
        ->select('catalogs.*','catalogs.admin_point as catalog_admin_point', DB::raw('DATE(catalogs.created_at) as created_date'),'vendorstores.admin_point as store_admin_point',
        )
        ->get();
        foreach($catalogs as $catalog){
            $input['catalog_id'] = $catalog->id; //
            $input['catalog_admin_point'] = $catalog->catalog_admin_point; //
            $input['store_admin_point'] = $catalog->store_admin_point; //

            $product_review = DB::table('productreviews')
            ->join('vendors', 'vendors.id', '=', 'productreviews.vendor_id')
            ->join('catalogs', 'catalogs.id', '=', 'productreviews.product_id')
            ->where('productreviews.product_id', '=', $catalog->id)
            ->where('productreviews.is_active', '=', 1)
            ->select('productreviews.product_rate as reviewRate','productreviews.*')
            ->get();
            $review_count = DB::table('productreviews')
            ->join('vendors', 'vendors.id', '=', 'productreviews.vendor_id')
            ->join('catalogs', 'catalogs.id', '=', 'productreviews.product_id')
            ->where('productreviews.product_id', '=', $catalog->id)
            ->where('productreviews.is_active', '=', 1)
            ->select('productreviews.product_rate as reviewRate','productreviews.*')
            ->count();
            $review_total = 0;
            $review_rate = 0;
            if($review_count > 0){
                    foreach($product_review as $reviews){
                    $review_count += 1;
                    $review_total = $reviews->reviewRate + $review_total;
                }
                $formatted_review_rate = $review_total /$review_count;
                $review_rate = number_format($formatted_review_rate, 1);
            }
            
            $input['rating_point'] = $review_rate;  //
            $catalogview_count = Catalogviewcount::where('catalog_id',$catalog->id)->first();
            if($catalogview_count != null){
                $view_points = ($catalogview_count->view_count)/100;
                $view_point = number_format($view_points, 1);
                $input['pageview_point'] = $view_point;  //
            }else{
               
                $input['pageview_point'] = 0;
            }
            

            $created_date = $catalog->created_date;
             
            // Extract year, month, and day separately
            $year = date('Y', strtotime($created_date));
            $month = date('m', strtotime($created_date));
            $day = date('d', strtotime($created_date));

            $dateSum = (($year*365)+($month*30)+$day);

            //current date 

             // Get the current date
            $currentYear = date('Y');
            $currentMonth = date('m');
            $currentDay = date('d');

            // Calculate the "currentDateSum" for the current date
            $currentDateSum = ($currentYear * 365) + ($currentMonth * 30) + $currentDay;

            $last_added_point = $dateSum - $currentDateSum;
            $input['lastadded_point'] = $last_added_point;  //

            if($catalog->list_price_exp_date){
                $exp_dateString = $catalog->list_price_exp_date;
                list($exp_year, $exp_month, $exp_day) = explode("-", $exp_dateString);
            // dd($exp_year, $exp_month, $exp_day);
                $exp_year = (int)$exp_year;
                $exp_month = (int)$exp_month;
                $exp_day = (int)$exp_day;
                $exp_dateSum = (($exp_year*365)+($exp_month*30)+$exp_day);

                $end_deal_point = $currentDateSum - $exp_dateSum ;
                if($end_deal_point <= 0){
                    $input['deal_end_point'] = $end_deal_point; //
                    
                }else{
                    $input['deal_end_point'] = -100;
                }
           }else{
                $input['deal_end_point'] = -50;
           }
           $input['total'] = ( $input['catalog_admin_point'] + $input['store_admin_point'] +  $input['rating_point'] + $input['pageview_point'] + $input['lastadded_point'] + $input['deal_end_point'] );

           Catalogsort::create($input);
        }
    }
}
