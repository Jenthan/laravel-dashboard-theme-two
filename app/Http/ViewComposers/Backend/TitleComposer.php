<?php

namespace App\Http\ViewComposers\Backend;
use Illuminate\View\View;
use Illuminate\Support\Facades\Route;

class TitleComposer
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
        $currentRouteName= Route::getFacadeRoot()->current()->getName();
        // dd($currentRouteName);
        
        if ($currentRouteName == 'forget.password.get') {
            $view->with('adminPageTitles', 'password forgot');
        }elseif ($currentRouteName == 'reset.password.get') {
            $view->with('adminPageTitles', 'password forgot');
        }else {
            $adminPageTitles = config('backend.adminPageTitles')[$currentRouteName];
            $breadcrumbCount = count($adminPageTitles['breadcrumb']);
            $breadcrumbHtml = '<ol class="breadcrumb float-sm-right">';
            $count = 1;
            foreach ($adminPageTitles['breadcrumb'] as $title => $routeName) {
                $active = '';
                if ($count == $breadcrumbCount) {
                    $active = 'active';
                }
                $breadcrumbHtml .= '<li class="breadcrumb-item" ' . $active . '><a href="' . route($routeName) . '">' . $title . '</a></li>';
                $count++;
            }
            $breadcrumbHtml .= '</ol>';
            $view->with('adminPageTitles', $adminPageTitles)->with('breadcrumbHtml', $breadcrumbHtml);
        }
        
    }
}
