<?php

namespace App\Http\ViewComposers\Login;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CssComposer
{
    protected $user;
    protected $theme;

    public function __construct()
    {
        $this->user = Auth::user();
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

        $BaseCssPath = '/backend/assets_backup/css/';
        $BasePluginPath = '/backend/assets_backup/plugins/';
        $NewPluginPath = '/backend/assets/plugins/';



        $css = array(
            'assets' => array(
                //   plugins
                'simpleBar' => $BasePluginPath.'simplebar/css/simplebar.css',
                'perfect-scrollbar' => $BasePluginPath. 'perfect-scrollbar/css/perfect-scrollbar.css',
                'metisMenu' =>  $BasePluginPath. 'metismenu/css/metisMenu.min.css',
                'dataTables' =>  $BasePluginPath. 'datatable/css/dataTables.bootstrap5.min.css',
                'jquery-jvectormap' => $BasePluginPath. 'vectormap/jquery-jvectormap-2.0.2.css',
                'highcharts' =>  $BasePluginPath. 'highcharts/css/highcharts-white.css',

                //Loader
                'pacemin' =>  $BaseCssPath. 'pace.min.css',

                //Bootstrap
                'bootstrap-min' =>  $BaseCssPath. 'bootstrap.min.css',
                'bootstrap-extended' =>  $BaseCssPath. 'bootstrap-extended.css',
                'maincss' => $BaseCssPath.'app.css',
                'icon-css' => $BaseCssPath.'icons.css',

                //country code phone number plugin
                'phone_number_plugin' =>  $NewPluginPath. 'CountryCodewithPhonenumber/css/intlInputPhone.min.css',

            ),
            'html' => array(
                'googleapis' => 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap',

            )
        );
        $view->with('css', $css);
    }
}
