<?php
namespace App\Services\Html;
use Illuminate\Support\Facades\URL;

class HtmlBuilder extends \Collective\Html\HtmlBuilder {

    public function icon_link($url = '', $icon = '', $link_name = '', $param = '', $active = true, $ssl = false) {
        $url = $ssl == true ? URL::to_secure($url) : URL::to($url);
        $icon = '<i class="'.$icon.'" aria-hidden="true"></i>'.$link_name;
        $link = $active == true ? HTML::link($url, '#', $param) : $icon;
        $link = str_replace('#', $icon, $link);

        return $link;
    }

}