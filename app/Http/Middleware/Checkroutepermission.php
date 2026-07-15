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

class Checkroutepermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $moduleName = $request->route('moduleName');
        $view = $request->route('view');
        $user = Auth::user();
        $status = true;
       // dd($moduleName,$view);
        //$view = 'Edit';
        //dd($user->hasPermission(strtolower($view).'.'.strtolower($moduleName)));
        if($view == 'Save'){
            $view = 'Edit';
        }elseif ($view == 'List'|| $view == 'list'){
            $view = 'Module';
        }elseif ($view == 'Show'|| $view == 'show'){
            $view = 'View';
        }
        if($view == 'Profile' || $view == 'getLoginIdAccount' || $view == 'reference' || $view == 'getdepositData' 
        || $view == 'Sitesettings' || $view == 'Generalsetting' || $view == 'Colorsetting' || $view == 'smtpsetting'
        || $view == 'smtpsetting_sec'){
            $status = false;
        }

        if($moduleName == 'Role'){
            $status = false;
        }
        if($status == true){
            if (!($user->hasPermission(strtolower($view).'.'.strtolower($moduleName)))) { // you can pass an id or slug
                return redirect()->route('backend.back');
            }
        }

        return $next($request);
    }
}
