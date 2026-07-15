<?php
namespace App\Services\Html;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class FormBuilder extends \Collective\Html\FormBuilder {

    /**
     * Create a submit button with default classes
     *
     * @param null $value
     * @param array $options
     * @return string
     */
    public function submit($value = null, $options = [])
    {
        $options['class'] = 'btn btn-cons btn-awesome' . (isset($options['class']) ? ' ' . $options['class'] : '');

        return parent::submit($value, $options);
    }
    public function generateField($name, $value = null, $options = []){
//        dd($value,$options);
    }

    /**
     * Create a form label element.
     *
     * @param  string $name
     * @param  string $value
     * @param  array  $options
     * @param  bool   $escape_html
     *
     * @return \Illuminate\Support\HtmlString
     */
    public function labelRequired($name, $value = null, $options = [], $required = false, $fieldOptions ,$escape_html = true)
    {
        //dd($fieldOptions);
        $this->labels[] = $name;
        $options = $this->html->attributes($options);

        $value = $this->formatLabel($name, $value);



        if ($escape_html) {
            $value = $this->html->entities($value);
        }
        $label = '<label class="col-sm-3 col-form-label" for="' . $name . '"' . $options . '>';
        if($required){
            $label .= '<span class="required">*</span>';
        }else{
            $label .= '<span></span>';
        }
        if(isset($fieldOptions['sub_label'])){

            $small = '<br/> <small class="d-block">'.$fieldOptions['sub_label'].'</small>';
            $label .= $value.$small."</label>";
        }else{
            $label .= $value."</label>";
        }




       // dd($label);

        return $this->toHtmlString($label);
    }

    public function customfile($name, $value,$options = [])
    {
        $type = 'file';
        $this->type = $type;

        if (!isset($options['name'])) {
            $options['name'] = $name;
        }

        // We will get the appropriate value for the given field. We will look for the
        // value in the session for the value in the old input data then we'll look
        // in the model instance if one is set. Otherwise we will just use empty.
        $id = $this->getIdAttribute($name, $options);

        if (! in_array($type, $this->skipValueTypes)) {
            $value = $this->getValueAttribute($name, $value);
        }

        // Once we have the type, value, and ID we can merge them into the rest of the
        // attributes array so we can convert them into their HTML attribute format
        // when creating the HTML element. Then, we will return the entire input.
        $merge = compact('type', 'value', 'id');

        $options = array_merge($options, $merge);

        $html = '<input' . $this->html->attributes($options) . '>';

        return $this->toHtmlString($html);
    }

    /**
     * Create a form input field.
     *
     * @param  string $type
     * @param  string $name
     * @param  string $value
     * @param  array  $options
     *
     * @return \Illuminate\Support\HtmlString
     */
    public function input($type, $name, $value = null, $options = [])
    {
        $this->type = $type;
        try{
            if (!isset($options['name'])) {

                $options['name'] = $name;
            }
        }catch(\Exception $e){
            dd($type, $name, $value, $options);
        }catch(\Throwable $e){
            dd($type, $name, $value, $options);
        }


        // We will get the appropriate value for the given field. We will look for the
        // value in the session for the value in the old input data then we'll look
        // in the model instance if one is set. Otherwise we will just use empty.
        $id = $this->getIdAttribute($name, $options);

        if (! in_array($type, $this->skipValueTypes)) {
            $value = $this->getValueAttribute($name, $value);
        }

        // Once we have the type, value, and ID we can merge them into the rest of the
        // attributes array so we can convert them into their HTML attribute format
        // when creating the HTML element. Then, we will return the entire input.
        $merge = compact('type', 'value', 'id');

        $options = array_merge($options, $merge);

        return $this->toHtmlString('<input' . $this->html->attributes($options) . '>');
    }

    public function reference($name, $value = [], $options = []){
        $this->type = 'reference';
        $htmlOptions = $options['c_attributes'];
        if (! isset($htmlOptions['name'])) {
            $htmlOptions['name'] = $name;
        }
        // We will get the appropriate value for the given field. We will look for the
        // value in the session for the value in the old input data then we'll look
        // in the model instance if one is set. Otherwise we will just use empty.
        $id = $this->getIdAttribute($name, $options);
        $html = '<select '.$this->html->attributes($htmlOptions).' id="'.$id.'"  data-model="'.$options['reference_model'].'" data-entityfield="'.$options['reference_entityfield'].'">';
        if(!isset($htmlOptions['required'])){
            $html .= "<option value=''>".__('Select a '.$options['reference_model'])."'</option>";

        }

        foreach($value as $key => $value){
            $html .= "<option value='$key' selected>$value</option>";
        }
        $html.= '</select>';
        if(Auth::user()->getTable() == 'clients'){

            if($options['reference_model'] == 'Account' && $options['reference_entityfield'] == 'login_id'){

                $html .= "<script>
                    jQuery(document).ready(function($) {
                        jQuery('#" . $id . "').select2({
                            placeholder: 'Select a " . $options['reference_model'] . "',
                            ajax: {
                                url: '" . route('client.client', [$options['reference_model'], 'reference']) . "',
                                data: function(params) {
                                    var query = {
                                        search: params.term,
                                        fieldname: '" . $options['reference_entityfield'] . "'
                                    };
                                    return query;
                                },
                                processResults: function(data) {
                                    data = jQuery.parseJSON(data);
                                    return {
                                        results: jQuery.map(data.results, function(item) {
                                            return {
                                                text: item.text,
                                                id: item.text
                                            };
                                        })
                                    };
                                }
                            }
                        });
                    });
                </script>";
            }else{
                $html .= "<script>
                    jQuery(document).ready(function($) {
                        jQuery('#" . $id . "').select2({
                            placeholder: 'Select a " . $options['reference_model'] . "',
                            ajax: {
                                url: '" . route('client.client', [$options['reference_model'], 'reference']) . "',
                                data: function(params) {
                                    var query = {
                                        search: params.term,
                                        fieldname: '" . $options['reference_entityfield'] . "'
                                    };
                                    return query;
                                },
                                processResults: function(data) {
                                    data = jQuery.parseJSON(data);
                                    return {
                                        results: jQuery.map(data.results, function(item) {
                                            return {
                                                text: item.text,
                                                id: item.id
                                            };
                                        })
                                    };
                                }
                            }
                        });
                    });
                </script>";
            }

        }else{

            if($options['reference_model'] == 'Account' && $options['reference_entityfield'] == 'login_id'){

                $html .= "<script>
                    jQuery(document).ready(function($) {
                        jQuery('#" . $id . "').select2({
                            placeholder: 'Select a " . $options['reference_model'] . "',
                            ajax: {
                                url: '" . route('backend.backend', [$options['reference_model'], 'reference']) . "',
                                data: function(params) {
                                    var query = {
                                        search: params.term,
                                        fieldname: '" . $options['reference_entityfield'] . "'
                                    };
                                    return query;
                                },
                                processResults: function(data) {
                                    data = jQuery.parseJSON(data);
                                    return {
                                        results: jQuery.map(data.results, function(item) {
                                            return {
                                                text: item.text,
                                                id: item.text
                                            };
                                        })
                                    };
                                }
                            }
                        });
                    });
                </script>";
            }else{
                $html .= "<script>
                    jQuery(document).ready(function($) {
                        jQuery('#" . $id . "').select2({
                            placeholder: 'Select a " . $options['reference_model'] . "',
                            ajax: {
                                url: '" . route('backend.backend', [$options['reference_model'], 'reference']) . "',
                                data: function(params) {
                                    var query = {
                                        search: params.term,
                                        fieldname: '" . $options['reference_entityfield'] . "'
                                    };
                                    return query;
                                },
                                processResults: function(data) {
                                    data = jQuery.parseJSON(data);
                                    return {
                                        results: jQuery.map(data.results, function(item) {
                                            return {
                                                text: item.text,
                                                id: item.id
                                            };
                                        })
                                    };
                                }
                            }
                        });
                    });
                </script>";
            }
        }

        return $this->toHtmlString($html);
    }

}
