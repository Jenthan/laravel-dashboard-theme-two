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
use App\Models\Backend\Vendorstorereview;
use App\Models\Backend\Vendorstoreviewcount;
use App\Models\Backend\Vendorstoresort;

class Storesort extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storesort:cron';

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
        Vendorstoresort::truncate();
        // $catalogs = Catalog::all();
 
        $catalogs =  DB::table('vendorstores')
        ->join('business', 'business.id', '=', 'vendorstores.vendor_business_id')
        ->where('vendorstores.is_active', '=', 1)
        ->select('vendorstores.*','vendorstores.admin_point as store_admin_point', DB::raw('DATE(vendorstores.created_at) as created_date'))
        ->get();
        
        foreach($catalogs as $catalog){
            $input['store_id'] = $catalog->id; //
            $input['store_admin_point'] = $catalog->store_admin_point; //
 
            $product_review = DB::table('vendorstorereviews')
            ->join('vendorstores', 'vendorstores.id', '=', 'vendorstorereviews.store_id')
            ->where('vendorstorereviews.store_id', '=', $catalog->id)
            ->where('vendorstorereviews.is_active', '=', 1)
            ->select('vendorstorereviews.store_rate as reviewRate','vendorstorereviews.*')
            ->get();
            $review_count =  DB::table('vendorstorereviews')
            ->join('vendorstores', 'vendorstores.id', '=', 'vendorstorereviews.store_id')
            ->where('vendorstorereviews.store_id', '=', $catalog->id)
            ->where('vendorstorereviews.is_active', '=', 1)
            ->select('vendorstorereviews.store_rate as reviewRate','vendorstorereviews.*')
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
            $catalogview_count = Vendorstoreviewcount::where('store_id',$catalog->id)->first();
          //  dd($catalogview_count);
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
 
           
           $input['total'] = ( $input['store_admin_point'] +  $input['rating_point'] + $input['pageview_point'] + $input['lastadded_point'] );
 
           Vendorstoresort::create($input);
        }
    }
}
