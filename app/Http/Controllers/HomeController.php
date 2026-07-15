<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       // $this->middleware('auth:user');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
       // dd('jenthan');
        return view('home');
    }

    public function PermissionerrorPage(){

        return view('backend.layouts.error');
    }



    public function testPage(){

        return view('backend.home.live_account_request');
    }
    public function withdrawPage(){

        return view('backend.home.withdraw');
    }
    public function request_live_accountPage(){

        return view('backend.home.request_live_account');
    }

    public function live_acc_detailPage(){

        return view('backend.home.live_acc_detail');
    }

    public function back(){

        return redirect()->back();
    }

}
