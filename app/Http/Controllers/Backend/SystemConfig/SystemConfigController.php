<?php

namespace App\Http\Controllers\Backend\SystemConfig;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Backend\SystemConfig;
use Input;
use File;

class SystemConfigController extends Controller
{
    protected $systemConfig;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(SystemConfig $systemConfig)
    {
        $this->systemConfig = $systemConfig;
    }
    public function edit(Request $request, $type, $subtype){
        $configPrefix = $type.'.'.$subtype.'.';
        $configs = $this->systemConfig->where('name','like','%'.$configPrefix)->get();
        $configsByName = array();
        foreach($configs as $config){
            $configsByName[$config->name] = $config;
        }
        $configFields = $this->systemConfig->$type[$subtype];
        $recordModels = $this->systemConfig->where('type',$type)->where('subtype',$subtype)->get();
        $recordValues = [];
        foreach($recordModels as $key => $recordModel){
            $recordValues[$recordModel->fieldname] = $recordModel->value;
        }
        return View('backend.systemconfig.edit', compact('configsByName', 'configFields','type','subtype','recordValues'));
    }

    public function update(Request $request, $type, $subtype){
        $validate = [];

        foreach($this->systemConfig->$type[$subtype] as $fieldName => $options){
            if(isset($this->systemConfig->$type[$subtype][$fieldName]['validation']['l_validation'])) {
                if($options['type'] == 'file' || $options['type'] == 'customfile'){
                    $name = $type.'_'.$subtype.'_'.$fieldName;
                    $recordModel = SystemConfig::where('name',$name)->first();
                    if(is_null($recordModel)){
                        $validate[$fieldName] = $this->systemConfig->$type[$subtype][$fieldName]['validation']['l_validation'];
                    }
                }else {
                    $validate[$fieldName] = $this->systemConfig->$type[$subtype][$fieldName]['validation']['l_validation'];
                }
            }
        }
        $this->validate($request,$validate);
        foreach($this->systemConfig->$type[$subtype] as $fieldName => $options){
                $name = $type.'_'.$subtype.'_'.$fieldName;
                $recordModel = SystemConfig::where('name',$name)->first();
                if(is_null($recordModel)){
                    $recordModel = new SystemConfig();
                }

                if($options['type'] == 'file' || $options['type'] == 'customfile'){
                    if(is_null($request->$fieldName)){
                        continue;
                    }
                    $fileName = $fieldName.'.'.$request->$fieldName->getClientOriginalExtension();
                    $request->$fieldName->move(public_path('storage/config/'),$fileName);
                    $fieldValue = 'storage/config/'.$fileName;
                }else{
                    $fieldValue = $request->$fieldName;
                }
                $recordModel->name = $name;
                $recordModel->type = $type;
                $recordModel->value = $fieldValue;
                $recordModel->subtype = $subtype;
                $recordModel->fieldname = $fieldName;
                $recordModel->save();
        }
        return back()
            ->with('success','Configuration successfully updated.');
    }
}
