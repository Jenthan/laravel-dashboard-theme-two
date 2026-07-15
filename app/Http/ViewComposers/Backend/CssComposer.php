<?php

namespace App\Http\ViewComposers\Backend;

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

        $BaseCssPath = '/backend/assets/';
        $BasePluginPath = '/backend/assets/plugins/';
        $NewPluginPath = '/backend/assets/plugins/';

        $css = array(
            'assets' => array(

            //select2
            'select2' => $BaseCssPath.'libs/select2/css/select2.min.css',

                //   plugins
            'jquery_jvectormap' => $BaseCssPath.'libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css',
            'dataTables_bootstrap4' => $BaseCssPath. 'libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css',
            'responsive_dataTables_bootstrap4' =>  $BaseCssPath. 'libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css',
            'bootstrap' =>  $BaseCssPath. 'css/bootstrap.min.css',
            'bootstrap_icon' =>  $BaseCssPath. 'css/icons.min.css',
            'app_css' =>  $BaseCssPath. 'css/app.min.css',
            'modified_css' => $BaseCssPath. 'css/modified.css',

                //country code phone number plugin
                //'phone_number_plugin' =>  $NewPluginPath. 'CountryCodewithPhonenumber/css/intlInputPhone.min.css',


            ),
            'html' => array(
               // 'googleapis' => 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap',

            )
        );
        $view->with('css', $css);
    }
}
