<?php
namespace App\Http\Controllers\Backend\Role;

use App\Http\Controllers\Backend\Core\CoreController as CoreController;
use App\Models\Backend\Role;
use App\Models\User;
use App\Traits\CaptureIpTrait;
use Auth;
use Illuminate\Support\Facades\DB;
use jeremykenedy\LaravelRoles\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
//use jeremykenedy\LaravelRoles\Models\Role;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class RoleController extends CoreController
{
    private $availablePermissions = [];

    protected function List(){

        $roles = Role::all();
        $moduleName = $this->getModuleName();
        $view = $this->getView();
        $mode = $this->getMode();
        if($mode){
            return $this->$mode();
        }
        $recordModels = $this->model;
        $searchKeys = [];
        if(isset($_REQUEST['SearchKey'])){
            // dd($_REQUEST);
            foreach ($recordModels->fields as $key => $item){
                foreach ($item['fields'] as $index => $data){
                    foreach($_REQUEST['SearchKey'] as $fieldName => $value){
                        if ($value != ''){
                            if ($index == $fieldName){
                                if ($data['type'] == 'reference' || $data['type'] == 'seller_reference'){
                                    // dd($data['link_table'],$data['reference_entityfield']);
                                    $referenceFields = explode(',', $data['reference_entityfield']); // Split fields by comma

                                    $query = DB::table($data['link_table']); // Start building the query

                                    foreach ($referenceFields as $field) {
                                        $query->orWhere($field, 'LIKE', '%' . $value . '%'); // Add OR WHERE clause for each field
                                    }
                                    $Iddatas = $query->get(); // Execute the query
                                    $recordModels = $recordModels->whereIn($fieldName, $Iddatas->pluck('id'));
                                    //dd($recordModels);
                                    $searchKeys[$fieldName] = $value;
                                }else{
                                    $recordModels = $recordModels->where($fieldName, 'LIKE','%'.$value.'%');
                                    $searchKeys[$fieldName] = $value;
                                }
                            }
                        }
                        // dd($recordModels);
                    }
                }
            }
        }

        if(property_exists($recordModels, 'orderColumn')){
            $recordModels = $recordModels->orderBy($this->model->orderColumn, $this->model->orderType);
        }



        $recordModels = $recordModels->paginate($this->getPagination());
        $model = $this->model;
        $viewName = 'backend.core.'.strtolower($view);
        if(file_exists(base_path() . '/resources/views/backend/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'backend.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModels','roles','model','moduleName','view','searchKeys'));
    }


    protected function Save(){
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $this->FormValidator(); //Form Request Validations
        $this->recordModel = $this->model;
        // Store original data before applying new changes
        $originalData = $this->recordModel->getOriginal();

        if($id){
            $this->recordModel = $this->model->find($id);
        }
        $this->recordModel->name = $this->get('name');
        $this->recordModel->slug = $this->get('slug');
        $this->recordModel->description = $this->get('description');

        $this->BeforeSave($originalData,$id); //This function will be called before create/update a record
        $this->recordModel->save();
        $id = $this->recordModel->id;
        $this->set('id', $id);
        $this->AfterSave(); //This function will be called after create/update a record
        return redirect()->route('backend.backend',[$moduleName,'Show',$id])->with('success', 'Record Successfully Saved!');
    }

    protected function AfterSave(){
        $this->recordModel->detachAllPermissions();
        foreach($this->getAll() as $field => $value){
            if(isset($this->availablePermissions[$field])){
                $this->recordModel->attachPermission($this->availablePermissions[$field]);
            }
        }
    }
    protected function BeforeSave($originalData,$id)
    {
        parent::BeforeSave($originalData,$id);
        $availablePermissions = [];
        foreach($this->model->modules as $module){
            foreach ($this->model->rolePermissions as $permission){
                $slug = strtolower($permission).'.'.strtolower($module);
                $name = $permission.' '.$module;
                $fieldName = $permission.'_'.$module;
                $permissionModel = Permission::Where('slug','=',$slug)->first();
                if(is_null($permissionModel)){
                    $permissionModel = Permission::create([
                        'name' => $name,
                        'slug' => $slug, // optional
                        'description' => 'Can '.strtolower($name),
                        'model' => 'Permission'
                    ]);
                }
                $availablePermissions[$fieldName] = $permissionModel->id;
            }
        }
        $this->availablePermissions = $availablePermissions;
    }

    /**
     * Form Request Validator
     * @return Form Request Validations Errors
     */
    protected function FormValidator(){
        $id = $this->getId();
        $validate['description'] = "required|max:255";
        $validate['name'] = ($id)?"required|max:50|unique:roles,name,".$id:"required|max:50|unique:roles,name";
        $validate['slug'] = ($id)?"required|max:50|unique:roles,slug,".$id:"required|max:50|unique:roles,slug";
        $this->validate($this->request,$validate);
    }

    protected function Show(){
        $moduleName = $this->getModuleName();
        $view = $this->getView();
        $mode = $this->getMode();
        if($mode){
            return $this->$mode();
        }
        $id = $this->getId();
        $this->recordModel = $this->model->find($id);
        $recordModel = $this->recordModel;
        $permissions = [];
        foreach($recordModel->permissions as $permissionModel){
            $permissions[$permissionModel->slug] = $permissionModel;
        }
        $viewName = 'backend.core.'.strtolower($view);
        if(file_exists(base_path().'/resources/views/backend/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){

            $viewName = 'backend.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModel','id','moduleName','view','permissions'));
    }

    protected function Edit(){
        $id = $this->getId();
        $moduleName = $this->getModuleName();
        $view = $this->getView();
        $model = $this->model;
        $this->recordModel = $this->model;
        if($id){
            $this->recordModel = $this->model->find($id);
        }
        $recordModel = $this->recordModel;
        $permissions = [];
        foreach($recordModel->permissions as $permissionModel){
            $permissions[$permissionModel->slug] = $permissionModel;
        }
        $viewName = 'backend.core.'.strtolower($view);
        if(file_exists(base_path() . '/resources/views/backend/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'backend.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModel','model','id','moduleName','view','permissions'));
    }
}
