<?php

namespace App\Http\ViewComposers\Login;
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
        $BaseJsPath = '/backend/assets_backup/js/';
        $BaseJsPluginPath = '/backend/assets_backup/plugins/';
        $NewJsPluginPath = '/backend/assets/plugins/';
        $js['header'] = array(
            'assets' => array(
                //Loader
                'pace' => $BaseJsPath . 'pace.min.js',
                'jQueryui' => $BaseJsPath . 'jquery.min.js',

                // 'select-2' => $BasePluginPath . 'select2/js/select2.full.min.js',

            )
        );


        $js['footer'] = array(
            'assets' => array(
                //Botstarp
                'bootstrap.bundle' => $BaseJsPath . 'bootstrap.bundle.min.js',


                //plugins
                'simplebar' => $BaseJsPluginPath . 'simplebar/js/simplebar.min.js',
            //   'country_code' => $NewJsPluginPath . 'intlInputPhone.min.js',
               'metismenu' => $BaseJsPluginPath . 'metismenu/js/metisMenu.min.js',
               'perfect-scrollbar' => $BaseJsPluginPath . 'perfect-scrollbar/js/perfect-scrollbar.js',

                // Vector map JavaScript
                'jquery-jvectormap' => $BaseJsPluginPath . 'vectormap/jquery-jvectormap-2.0.2.min.js',
                'jquery-jvectormap-world' => $BaseJsPluginPath . 'vectormap/jquery-jvectormap-world-mill-en.js',

                //highcharts js

                'highcharts' =>  $BaseJsPluginPath . 'highcharts/js/highcharts.js',
                'apexcharts' =>  $BaseJsPluginPath . 'apexcharts-bundle/js/apexcharts.min.js',
                'jquery-dataTables' =>  $BaseJsPluginPath . 'datatable/js/jquery.dataTables.min.js',
                'dataTables-bootstrap5' =>  $BaseJsPluginPath . 'datatable/js/dataTables.bootstrap5.min.js',
                'index' =>  $BaseJsPath . 'index.js',

                //app JS
                'app' =>  $BaseJsPath . 'app.js',

                'base' =>  $BaseJsPath . 'base.js',

            )
        );
        if(config('settings.googleMapsAPIStatus')){
            $js['html']['google-maps'] = '//maps.googleapis.com/maps/api/js?key='.config("settings.googleMapsAPIKey").'&libraries=places&dummy=.js';
        }
        $view->with('js', $js);
    }
}
