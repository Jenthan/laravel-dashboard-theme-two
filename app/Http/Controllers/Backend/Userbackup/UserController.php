<?php

namespace App\Http\Controllers\Backend\Userbackup;

use App\Http\Controllers\Backend\Core\CoreController as CoreController;
use App\Models\Profile;
use App\Models\User as PerantUser;
use App\Traits\CaptureIpTrait;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use jeremykenedy\LaravelRoles\Models\Role;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Backend\User;

class UserController extends CoreController
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function Save()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

        // dd($this->request->all());
        $this->FormValidator(); //Form Request Validations

        if($id){
            $this->recordModel = $this->model->find($id);
        }else{

            $this->recordModel = $this->model;
        }

        foreach($this->recordModel->fields as $blockName => $blockModel){
            foreach ($blockModel['fields'] as $fieldName => $fieldOptions ) {
                if ($fieldOptions['type'] == 'file' || $fieldOptions['type'] == 'customfile') {
                    if (is_null($this->get($fieldName)) || empty($this->get($fieldName))) {
                        continue;
                    }
                    $fileName = time() . '_' . $fieldName . '.' . $this->get($fieldName)->getClientOriginalExtension();
                    $this->get($fieldName)->move(public_path('storage/' . $this->getModuleName() . '/'), $fileName);
                    $this->recordModel->$fieldName = 'storage/' . $this->getModuleName() . '/' . $fileName;
                } else {
                    $this->recordModel->$fieldName = $this->get($fieldName);
                }

                if($this->recordModel->$fieldName == ''){
                    $this->recordModel->$fieldName = null;
                }
            }
        }

        $this->BeforeSave();
        if($id){
            $userData = User::find($id);
            $userData->full_name = $this->recordModel->full_name;
            $userData->stage_name = $this->recordModel->stage_name;
            $userData->employee_code = $this->recordModel->employee_code;
            $userData->avatar = $this->recordModel->avatar; //
            $userData->email = $this->recordModel->email;
            $userData->user_type = $this->recordModel->user_type;
            $userData->branch = $this->recordModel->branch;
            $userData->local_address = $this->recordModel->local_address;
            $userData->permanent_address = $this->recordModel->permanent_address;
            $userData->mobile_no = $this->recordModel->mobile_no;
            $userData->is_active = $this->recordModel->is_active;
            $userData->team_lead_user_id = $this->recordModel->team_lead_user_id;

            if ($this->request->get('password')) {
                $userData->password = bcrypt($this->request->get('password'));
            }
            if ($this->request->get('avatar')) {
                $userData->avatar = $this->recordModel->avatar;
            }

        }else{
            $this->recordModel->save();
            $id = $this->recordModel->id;
        }

        if($moduleName === 'User'){
            //dd($this->recordModel->user_type);
            $role = \App\Models\Backend\Role::where('slug',$this->recordModel->user_type)->first();
            //dd($role);
            $user = User::find($id);
            $user->attachRole($role->id);
            $user->save();
        }


        $this->set('id', $id);
        $this->AfterSave(); //This function will be called after create/update a record
        return redirect()->route('backend.backend',[$moduleName,'Show',$id])->with('success', 'Record Successfully Saved!');
    }

    protected function FormValidatorsss(){
        $id = $this->getId();
        $validate['email'] = ($id)?'required|email|max:250|unique:users,email,'.$id:'unique:users,email';
        $validate['first_name'] = 'required|max:150';
        $validate['last_name'] = 'required|max:150';
        $validate['role'] = 'required';
        $validate['password'] = ($id)?'':'required|min:6';
       // $validate['country'] = 'required';
        if(!is_null($this->get('avatar')) && !empty($this->get('avatar'))){
//            'avatar'                => 'image|mimes:jpeg,png,jpg,webp|max:1024|dimensions:ratio=1/1,min_width=100',
//                'avatar'                => 'image|mimes:jpeg,png,jpg,webp|max:1024',
            $validate['avatar'] = 'image|mimes:jpeg,png,jpg,webp|max:1024';
        }
        $this->validate($this->request,$validate);
    }




}
