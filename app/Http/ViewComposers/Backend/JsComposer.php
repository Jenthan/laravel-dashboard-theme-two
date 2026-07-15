<?php

namespace App\Http\ViewComposers\Backend;
use Illuminate\View\View;

class JsComposer
{

    public function __construct()
    {
    }

    /**
     * Bind data to the view.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view)
    {
        $BaseJsPath = '/backend/assets/';
        $BaseJsPluginPath = '/backend/assets/plugins/';
        $js['header'] = array(
            'assets' => array(
                //Loader
                'jquery' => $BaseJsPath . 'libs/jquery/jquery.min.js',
               // 'select-2' => $BasePluginPath . 'select2/js/select2.full.min.js',

            )
        );


        $js['footer'] = array(
            'assets' => array(
                //jquery
//              'jquery' => $BaseJsPath . 'libs/jquery/jquery.min.js',

               //bootstrap
               'bootstrap' => $BaseJsPath . 'libs/bootstrap/js/bootstrap.bundle.min.js',

               //plugins
                'metismenu' => $BaseJsPath . 'libs/metismenu/metisMenu.min.js',
                'simplebar' => $BaseJsPath . 'libs/simplebar/simplebar.min.js',
                'node-waves' => $BaseJsPath . 'libs/node-waves/waves.min.js',
                    // select2
                 'select2Js' => $BaseJsPath . 'libs/select2/js/select2.min.js',

                    //<!-- custom file input plugin -->
                'custom-file' => $BaseJsPath . 'libs/bs-custom-file-input/bs-custom-file-input.min.js',
                //highcharts js

                'apexcharts' =>  $BaseJsPath . 'libs/apexcharts/apexcharts.min.js',
                'Linecharts' =>  $BaseJsPath . 'libs/chart.js/chart.umd.js',
              //  'apexcharts' =>  $BaseJsPluginPath . 'apexcharts-bundle/js/apexcharts.min.js',
                // <!-- jquery.vectormap map -->
                'jquery-jvectormap' =>  $BaseJsPath . 'libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js',
                'jquery_vectormap_2' =>  $BaseJsPath . 'libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js',

               // <!-- Required datatable js -->

                'dataTables_1' =>  $BaseJsPath . 'libs/datatables.net/js/jquery.dataTables.min.js',
                'dataTables_2' =>  $BaseJsPath . 'libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js',

                // <!-- Responsive examples -->

                'dataTables_responsive' =>  $BaseJsPath . 'libs/datatables.net-responsive/js/dataTables.responsive.min.js',
                'dataTables_responsive_2' =>  $BaseJsPath . 'libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js',

                'form-element' =>  $BaseJsPath . 'js/pages/form-element.init.js',
//                'index' =>  $BaseJsPath . 'js/pages/dashboard.init.js',
                'toggle-password' =>  $BaseJsPath . 'plugins/bootstrap-toggle-password/togglepassword_admin.js',

                //app JS
                'app' =>  $BaseJsPath . 'js/app.js',

               'base' =>  $BaseJsPath . 'js/base.js',

            )
        );
        if(config('settings.googleMapsAPIStatus')){
            $js['html']['google-maps'] = '//maps.googleapis.com/maps/api/js?key='.config("settings.googleMapsAPIKey").'&libraries=places&dummy=.js';
        }
        $view->with('js', $js);
    }
}
