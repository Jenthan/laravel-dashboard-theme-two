<?php

if(!function_exists('isFieldTypeAllowedListSearch')){

    /**
     * Check the field type is supported to the list view search.
     * @param $fieldType
     * @return bool
     */
    function isFieldTypeAllowedListSearch($fieldType): bool
    {
        $unSupportedFiledTypes = ['customfile'
            //  'reference','seller_reference'
        ];
        return !in_array($fieldType, $unSupportedFiledTypes);

    }
}

if(!function_exists('getListViewSearchFieldHtml')){
    function getListViewSearchFieldHtml($fieldName, $fieldInfo, $searchKeys): void {
        $fieldType = $fieldInfo['type'];
        if(in_array($fieldType, ['textarea','reference','seller_reference'])){
            $fieldType = 'text';
        }
        $value = (isset($searchKeys[$fieldName]))?$searchKeys[$fieldName]:'';
        $fieldName = 'SearchKey['.$fieldName.']';
        //  dd($fieldName);

        if($fieldType == 'select'){
            echo Form::$fieldType($fieldName, $fieldInfo['options'], $value, ["class" => "form-control select-search","placeholder"=>"Select ".$fieldInfo['label']]);
        }else if($fieldType == 'checkbox'){
            Form::$fieldType($fieldName,$value,($value == 1)?true:false, ["class" => "form-control"]);
        }else{
            echo Form::$fieldType($fieldName, $value, ["class" => "form-control"]);
        }
    }
}

if(!function_exists('getListViewSearchParams')){
    function getListViewSearchParams(){
        $listParams = $_REQUEST;
        unset($listParams['page']);
        return '&'.http_build_query($listParams);
    }
}
