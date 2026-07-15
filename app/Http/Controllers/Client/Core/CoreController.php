<?php

namespace App\Http\Controllers\Client\Core;
use App\Exports\Exportcsv;
use App\Http\Controllers\Controller;
use App\Models\Backend;
use App\Models\Backend\Account;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use jeremykenedy\LaravelRoles\Models\Role;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Downloadsamplecsv;
use Illuminate\Support\Facades\Mail;
class CoreController extends Controller
{
    protected $controller = false;
    protected $model = false;
    protected $recordModel = false;
    protected $params = [];
    protected $afterSaveFields = [];
    protected $request = false;
    //protected $imageManager;
    //protected $imageModel;
   /* public function __construct(ImageManager $imageMng, Admin\Images $images)
    {
        $this->controller = $this;
        $this->imageManager = $imageMng;
        $this->imageModel = $images;
    }  */
    protected $listViewPagination = 20;

    public function __construct()
    {
        $this->controller = $this;

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function Init(Request $request, $moduleName, $view, $id=false, $mode = false, $fieldName = false, $orderBy = 'ASC')
    {


        $preserveModule = false;



        if(file_exists(base_path().'/app/Http/Controllers/Client/'.$moduleName.'/'.$moduleName.'Controller.php')){
//            dd(true);
            $this->controller = app("App\Http\Controllers\Client\\".$moduleName."\\".$moduleName."Controller");
        }
        $this->controller->model =  app('App\Models\Backend\\' . $moduleName);

        $this->controller->request = $request;
        if($preserveModule){
            $moduleName = $preserveModule;
        }
        $this->controller->setParams($moduleName, $view, $id, $mode, $fieldName, $orderBy);
//        dd($this->controller->$view);

        $response = $this->controller->$view();
        return $response;
    }

    protected function setParams($moduleName, $view, $id, $mode, $fieldName, $orderBy){
       $this->params = [
           'moduleName' => $moduleName,
           'view' => $view,
           'id' => $id,
           'mode' => $mode,
           'fieldName' => $fieldName,
           'orderBy' => $orderBy
       ];
       $this->params = array_merge($this->params, $this->request->all());
    }

    protected function set($key, $value = false){
        $this->params[$key] = $value;
    }

    protected function get($key, $default = ''){
        return (isset($this->params[$key]))?$this->params[$key]:$default;
    }

    protected function getAll(){
        return $this->params;
    }

    protected function getModuleName(){
        return $this->params['moduleName'];
    }
    protected function getView(){
        return $this->params['view'];
    }

    protected function setView($view){
        $this->params['view'] = $view;
    }

    protected function getMode(){
        return $this->params['mode'];
    }

    protected function getId(){
        return $this->params['id'];
    }

    protected function getPagination(){
        return property_exists($this->model, 'listViewPagination')?$this->model->listViewPagination:$this->listViewPagination;
    }

    protected function getLoginUser(){
        return auth()->guard('client')->user();
    }

    protected function generateCustomUuid($length = 12) {
        // Define the characters to use (uppercase letters and digits only)
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        // Generate the random string
        return substr(str_shuffle(str_repeat($characters, $length)), 0, $length);
    }

    protected function List(){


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

        $clientData = $this->getLoginUser();
        $recordModels = $recordModels->where('client_id',$clientData->id);

        if(property_exists($recordModels, 'orderColumn')){
            $recordModels = $recordModels->orderBy($this->model->orderColumn, $this->model->orderType);
        }

        if($moduleName == 'Depositqueue'){
            $recordModels = $recordModels->where('request_status','processing');
        }

        if($moduleName == 'Depositrejected'){
            $recordModels = $recordModels->where('request_status','rejected');
        }

        if($moduleName == 'Depositaccepted'){
            $recordModels = $recordModels->where('request_status','accepted');
        }

        if($moduleName == 'Withdrawqueue'){
            $recordModels = $recordModels->where('request_status','processing');
        }

        if($moduleName == 'Withdrawrejected'){
            $recordModels = $recordModels->where('request_status','rejected');
        }

        if($moduleName == 'Withdrawtaccepted'){
            $recordModels = $recordModels->where('request_status','accepted');
        }

        if($moduleName == 'Accountrequestrejected'){
            $recordModels = $recordModels->where('request_status','rejected');
        }

        $recordModels = $recordModels->paginate($this->getPagination());
        $model = $this->model;
        $viewName = 'client.core.'.strtolower($view);
        if(file_exists(base_path() . '/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModels','model','moduleName','view','searchKeys'));
    }


    protected function reference(){
        $loginUser = $this->getLoginUser();

        $searchString = $this->request->input('search');
        $searchFields = explode(',',$this->request->input('fieldname'));
        
        if($this->getModuleName() === 'User'){
            $records = $this->model->where(function($query) use ($searchFields,$searchString){
                foreach($searchFields as $key => $searchField){

                    if($key == 0) {
                        if($searchField == 'chat_user_id'){
                            $query->where('stage_name', 'like', $searchString . '%');
                        }else{
                            $query->where($searchField, 'like', $searchString . '%');
                        }

                    }else{
                        $query->orWhere($searchField, 'like', $searchString . '%');
                    }
                }
            })->where('is_active','=',1);
            foreach($searchFields as $key => $searchField){
                if($key == 0) {
                    if($searchField == 'chat_user_id'){
                        $records = $records->where('id',$loginUser->id);
                    }
                }
            }
            $records = $records->get();
           // dd($records);
        }else{
            $records = $this->model->where(function($query) use ($searchFields,$searchString){
                foreach($searchFields as $key => $searchField){
                    if($key == 0) {
                        $query->where($searchField, 'like', $searchString . '%');
                    }else{
                        $query->orWhere($searchField, 'like', $searchString . '%');
                    }
                }
            });
            if ($this->getModuleName() == 'Account') {
                $records = $records->where('accounts.request_status', 'accepted')
                ->where('accounts.is_active', 1);
            }

            $records = $records->get();
        }

        if($this->getModuleName() === 'Account'){
            $loginIds = Account::where('client_id', $loginUser->id)->pluck('login_id');
            $records = $records->whereIn('login_id', $loginIds);
        }
        $response['results'] = [];
        foreach($records as $record){
            $entityValue='';
            foreach($searchFields as $key => $searchField){
                if ($key == 0){
                    if($searchField == 'chat_user_id'){
                        $searchField = 'stage_name';
                    }
                }
                if($key != 0){
                    $entityValue.= ' ';
                }
                $entityValue.= $record->$searchField;
            }
            $response['results'][] = array('id'=>$record->id,'text'=>$entityValue);
        }
        echo \GuzzleHttp\json_encode($response);exit;
    }

    protected function Show(){

        $moduleName = $this->getModuleName();

        $view = $this->getView();
        $mode = $this->getMode();
        $model = $this->model;
        if($mode){
            return $this->$mode();
        }
        $id = $this->getId();

        $this->recordModel = $this->model->find($id);
        $recordModel = $this->recordModel;

        $viewName = 'client.core.'.strtolower($view);
        if(file_exists(base_path().'/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModel','model','id','moduleName','view'));
    }


    protected function Edit(){

        $id = $this->getId();
        $moduleName = $this->getModuleName();
        $login_user = $this->getLoginUser();
        $view = $this->getView();
        $model = $this->model;
        $this->recordModel = $this->model;

        if($id) {
            $this->recordModel = $this->model->find($id);

        }
        $recordModel = $this->recordModel;

        $viewName = 'client.core.'.strtolower($view);
        if(file_exists(base_path().'/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModel','model','id','moduleName','view'));
    }


    protected function Save()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');
      //  event(new SaveFunction($moduleName));


       // dd($this->request->all());
        $this->FormValidator(); //Form Request Validations

        if($id){
            $this->recordModel = $this->model->find($id);
        }else{

            $this->recordModel = $this->model;
        }

        // Store original data before applying new changes
        $originalData = $this->recordModel->getOriginal();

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

        if($moduleName === 'User'){
            if ($this->get('password') != null) {
                $this->recordModel->password = bcrypt($this->get('password'));
            }
        }

        $changedData = [];
        foreach ($originalData as $key => $oldValue) {
            $newValue = $this->recordModel->$key;
            if ($oldValue !== $newValue) {
                $changedData[$key] = [
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                ];
            }
        }

        $this->BeforeSave($changedData,$id);

      //  dd($this->recordModel);
        $this->recordModel->save();
        if($moduleName === 'User'){
           // dd($this->recordModel);
            $role = Backend\Role::where('slug',$this->recordModel->role)->first();
            //dd($role);
            $user = Backend\User::find($this->recordModel->id);
            $user->attachRole($role->id);
            $user->email_activated = 1;
            $user->save();
        }


        $id = $this->recordModel->id;
        $this->set('id', $id);
        $this->AfterSave(); //This function will be called after create/update a record
        return redirect()->route('client.client',[$moduleName,'Show',$id])->with('success', 'Record Successfully Saved!');
    }


    protected function Delete(){
        $id = $this->getId();
        $this->recordModel = $this->model->find($id);
        $this->recordModel;
        if(!is_null($this->recordModel)) {
            $this->recordModel->forcedelete();
        }
        $moduleName = $this->getModuleName();
        return redirect()->route('backend.backend',[$moduleName,'List']);
    }

    protected function Deleteall()
    {
        $id = $this->getId();
        $this->recordModel = $this->model->find($id);
        $this->recordModel;
        if (!is_null($this->recordModel)) {
            $this->recordModel->forcedelete();
        }
        $moduleName = $this->getModuleName();
        return redirect()->route('backend.backend', [$moduleName, 'Listall']);
    }

    /**
     * This function will be called before create/update a record
     * @return none;
     */
    protected function BeforeSave($originalData, $id){

        $moduleName = $this->getModuleName();
        $view = $this->getView();

        // Save history only if there are changes and a valid ID exists
        if ($id && count($originalData) > 0) {
            foreach ($originalData as $field => $values) {
                if($field == 'created_at' || $field == 'updated_at'){
                    continue;
                }
                $history = Backend\History::create([
                    'record_id' => $id,
                    'model_name' => $moduleName,
                    'change_on' => now(),
                    'modified_user_name' => 'client',
                    'modified_by' => \Illuminate\Support\Facades\Auth::id(), // Use Auth::id() directly
                    'type' => strtolower($view),
                ]);
                if($values['old_value'] == null){
                    $values['old_value'] = 'null';
                }
                Backend\Historydetail::create([
                    'history_id' => $history->id,
                    'previous_value' => $values['old_value'],
                    'current_value' => $values['new_value'],
                    'field_type' => $field,
                ]);
            }

        }
    }

    /**
     * This function will be called before create/update a record
     * @return none;
     */
    protected function AfterSave(){
//        $originalData = $this->recordModel->getOriginal(); // Original data before update
//        $modifiedData = $this->recordModel->getDirty();
//        dd($modifiedData,$originalData);
        $this->AfterSaveFieldsHandler();
    }

    /**
     * This function will be handle after save fields
     * @return none;
     */
    protected function AfterSaveFieldsHandler(){
        $moduleName = $this->getModuleName();
        $login_user = $this->getLoginUser();
        $user_type = $login_user->user_type;
        foreach($this->afterSaveFields as $fieldName){
            $options = $this->recordModel->fields[$fieldName];

            if($options['type'] == 'file' || $options['type'] == 'customfile'){
                if(is_null($this->request->$fieldName)){
                    continue;
                }
                $imagesSize = $this->recordModel->imagesSize();
                $storagePath = 'storage/'.$moduleName.'/';
                $orgFileName = $this->request->$fieldName->getClientOriginalName();
                $fileExtension = $this->request->$fieldName->getClientOriginalExtension();
                $imageRecordModel = false;
                if(!empty($this->get($fieldName.'_id'))){
                    $imageRecordModel = $this->imageModel->find($this->get($fieldName.'_id'));
                }
                if(!$imageRecordModel){
                    $imageRecordModel = $this->imageModel;
                }
                $imageRecordModel->module = $moduleName;
                $imageRecordModel->rel_id = $this->recordModel->id;
                $imageRecordModel->save();
                $baseName = $imageRecordModel->id.'_'.preg_replace("/[^A-Za-z0-9.]/",'-',basename($orgFileName,'.'.$fileExtension));
                foreach($imagesSize as $sizeName => $size){
                    $fileName = $baseName.'-'.$size['h'].'x'.$size['w'].'.'.$fileExtension;
                    if(!is_dir($storagePath.'/'.$sizeName)){
                        mkdir($storagePath.'/'.$sizeName,777);
                    }

                    $filePath = $storagePath.$sizeName.'/'.$baseName.'.'.$fileExtension;
                    $this->imageManager->make($this->request->$fieldName)->resize($size['w'],$size['h'])->save($filePath);
                    $imageRecordModel->$sizeName = $filePath;
                }
                $fileName = $this->recordModel->id.'_'.$this->request->$fieldName->getClientOriginalName();
                $this->request->$fieldName->move(public_path('storage/'.$moduleName.'/'),$fileName);
                $imageRecordModel->orginal = 'storage/'.$moduleName.'/'.$fileName;
                $imageRecordModel->save();
            }
        }
        $this->recordModel->save();
    }

    /**
     * Form Request Validator
     * @return Form Request Validations Errors
     */
    protected function FormValidator(){

        $id = $this->getId();
        $validate = [];

        $moduleName = $this->getModuleName();
        $login_user = $this->getLoginUser();
        $user_type = $login_user->user_type;
        $block = $this->model->fields;

        foreach ($block as $blockName => $blockFields){
            foreach($blockFields['fields'] as $fieldName => $fieldModel){
                if($fieldName == 'password' && $id && $this->request['password'] == ''){
                    continue;
                }
                if(isset($fieldModel['validation']['l_validation'])) {
                    $validationString = '';
                    $count = 0;
                    foreach($fieldModel['validation']['l_validation'] as $key => $params){
                        ($count != 0)?$validationString.='|':$count++;
                        $params = ($key === 'unique' && $id)?$params.','.$id:$params;
                        $validationString.= (!empty($params))?$key.':'.$params:$key;

                    }
                    if($fieldModel['type'] == 'file' || $fieldModel['type'] == 'customfile'){
                        if(!is_null($this->get($fieldName)) && !empty($this->get($fieldName))){
                            $validate[$fieldName] = $validationString;
                        }
                    }else {
                        $validate[$fieldName] = $validationString;
                    }
                }
            }
        }
        $this->validate($this->request,$validate);
    }


    public function fetchCountries()
    {
        $client = new Client();

        try {
            $response = $client->get('https://restcountries.com/v3.1/all');
            $countries = json_decode($response->getBody(), true);

            $filteredCountries = array_map(function ($country) {
                return [
                    'name' => $country['name']['common'],
                    'country_code' => $country['cca2'],
                ];
            }, $countries);
            // You can store the retrieved countries in your database or use them as needed
            // ...
            return response()->json($filteredCountries);
        } catch (\Exception $e) {
            return "Failed to fetch countries.";
        }
    }


    public function gotoPreviousPage()
    {
        // Use the `back` method to navigate to the previous page or route
        return redirect()->back();
    }


    public function MassDelete()
    {
        $moduleName = $this->getModuleName();
        $records = $this->request->all();
        $deleteIds = $this->request->get('massDelete');
        $array = explode(',', $deleteIds);

        // Optionally, convert the array elements to integers
        $array = array_map('intval', $array);
        $status = true;

        foreach ($array as $value) {
            $this->recordModel = $this->model->find($value);
            try {
                if (!is_null($this->recordModel)) {
                    $this->recordModel->forcedelete();
                }
            }catch (\Exception $e) {
                $status = false;
                continue;
            }

        }

        return redirect()->route('client.client',[$moduleName,'List'])->with('success', 'Record Deleted Successfully!');
    }

    public function MassApprove()
    {
        $moduleName = $this->getModuleName();
        $records = $this->request->all();
        $deleteIds = $this->request->get('mass_approve');
        $name = $this->request->get('updated_field');
        $array = explode(',', $deleteIds);

        // Optionally, convert the array elements to integers
        $array = array_map('intval', $array);
        $status = true;

        foreach ($array as $value) {
            $this->recordModel = $this->model->find($value);
            try {
                if (!is_null($this->recordModel)) {
                    $this->recordModel->update([$name => 1]);
                }
            }catch (\Exception $e) {
                $status = false;
                continue;
            }

        }

        return redirect()->route('client.client',[$moduleName,'List'])->with('success', 'Record Updated Successfully!');

    }

    public function DownloadSampleCsvfile()
    {
        $moduleName = $this->getModuleName();
        $this->recordModel = $this->model;
        $header = [];
        foreach($this->recordModel->fields as $blockName => $blockModel){
            foreach ($blockModel['fields'] as $fieldName => $fieldOptions ) {
                $header[] = $fieldName;
            }
        }

        $fileName = $moduleName.''.'.csv';
        return Excel::download(new Downloadsamplecsv($header), $fileName);
    }

    public function getCsvrequiredfields(){
        $moduleName = $this->getModuleName();
        $this->recordModel = $this->model;
        $header = [];
        foreach($this->recordModel->fields as $blockName => $blockModel){
            foreach ($blockModel['fields'] as $fieldName => $fieldOptions ) {
                if($fieldOptions['required'] == true){
                    $header[] = $fieldName;
                }
            }
        }

        return $header;
    }

    public function Importfile(){
        $moduleName = $this->getModuleName();
        $this->recordModel = $this->model;
        $loginUser = \Illuminate\Support\Facades\Auth::user();
        //dd($loginUser);
        $data = [];
        $this->request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ], [
            'csv_file.required' => 'Please upload a CSV file.',
            'csv_file.file' => 'The uploaded file is not valid.',
            'csv_file.mimes' => 'The file must be in CSV format.',
        ]);

        if (!$this->request->file('csv_file')->isValid()) {
            return redirect()->route('backend.backend', [$moduleName, 'List'])
                ->with('error', 'Invalid file format. CSV files only.');
        }

        $file = $this->request->file('csv_file');
        $handle = fopen($file, "r");
        $i = 0;
        $header = [];
        $notstore_array = [];
        $notstoreData = [];
        $storedData = [];

        $requiredColumns = $this->getCsvrequiredfields();
        // dd($requiredColumns);

        while (($col = fgetcsv($handle, 10000, ",")) !== false) {
            // dd('abc');
            if ($i == 0) {
                $header = $col;
                $i++;
                // dd($header);
            }else{
                //dd($col[0]);
                if (empty($col[0])) {
                    $i++;
                    continue;
                }

                $rowData = array_combine($header, $col);
                $skipRow = false;

                foreach ($requiredColumns as $requiredColumn) {
                    if (empty($rowData[$requiredColumn])) {
                        $notstoreData[] = $rowData;
                        $notstore_array[] = ['row_no' => $i + 1];
                        $skipRow = true;
                        break;
                    }
                }

                if ($skipRow) {
                    $i++;
                    continue;
                }
                if($moduleName === 'Lead'){
                    //dd($rowData['assign_team_lead_user']);
                    $rowData['payment_status'] = 0;
                    $team_lead_user = Backend\User::where('stage_name',$rowData['assign_team_lead_user'])
                        ->where('user_type','salesmanager')->orWhere('user_type','ratationmanager')->first();
                    if($team_lead_user){
                        $now =  date('Y-m-d H:i:s');
                        $rowData['assign_team_lead_user_id'] = $team_lead_user->id;
                        $rowData['team_leads_assign_time'] = $now;
                    }else{
                        $skipRow = true;
                    }

                }
                if ($skipRow) {
                    $notstoreData[] = $rowData;
                    $notstore_array[] = ['row_no' => $i + 1];
                    $i++;
                    continue;
                }
                //dd($notstoreData);
                $save_status = $this->saveCsvRecoard($rowData);
                //dd($save_status);
                if($save_status == false){
                    $notstoreData[] = $rowData;
                    $notstore_array[] = ['row_no' => $i + 1];
                    $i++;
                    continue;
                }
                $storedData[] = $rowData;
                $i++;
            }

        }
        // dd('fail');
        fclose($handle);

       if (count($notstoreData) > 0){
           $fileName = $moduleName . '_notsave.csv';
           return Excel::download(new Exportcsv($header, $notstoreData), $fileName);
       }


        return redirect()->route('backend.backend', [$moduleName, 'List'])
            ->with('success', 'File imported successfully.')
            ->with('product_notstore_array', $notstore_array);
    }

    public function saveCsvRecoard($rowData)
    {
        try {
            // Get the model name and instantiate a new model for each row
            $moduleName = $this->getModuleName();
            $this->recordModel = new $this->model; // Instantiate a new model for each row

            foreach ($this->recordModel->fields as $blockName => $blockModel) {
                foreach ($blockModel['fields'] as $fieldName => $fieldOptions) {
                    if (array_key_exists($fieldName, $rowData)) {
                        // Set the field value from the CSV data
                        $this->recordModel->$fieldName = $rowData[$fieldName];
                    } else {
                        // Set null for fields not in the CSV
                        $this->recordModel->$fieldName = null;
                    }
                }
            }

            // Call before save hooks
          //  $this->BeforeSave();

            // Save the new model instance (this will save each row individually)
            $this->recordModel->save();

            return true;

        } catch (\Exception $e) {
            // Log any errors and return false if something goes wrong
            Log::error('Error saving CSV record: ' . $e->getMessage());
            return false;
        }
    }

    protected function Profile(){
        $moduleName = $this->getModuleName();
        $login_user = $this->getLoginUser();
        $view = $this->getView();
        $model = $this->model;
        $id = $this->getId();
        $this->recordModel = $this->model;

        if ($id){
            $this->recordModel = $this->model->find($id);
        }
        $recordModel = $this->recordModel;

        return view('client.client.update', compact('moduleName', 'login_user', 'view','model','id','recordModel'));
    }

    protected function Profileupdate(){

        $id = $this->getId();
        $moduleName = $this->getModuleName();
        $login_user = $this->getLoginUser();
        $view = $this->getView();
        $model = $this->model;
        $this->recordModel = $this->model;

        if($id) {
            $this->recordModel = $this->model->find($id);

        }
        $recordModel = $this->recordModel;

        $viewName = 'client.core.'.strtolower($view);
        if(file_exists(base_path().'/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModel','model','id','moduleName','view'));
    }

    protected function ProfileSave()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');
        //  event(new SaveFunction($moduleName));



        // dd($this->request->all());
       // $this->FormValidator(); //Form Request Validations

        if($id){
            $this->recordModel = $this->model->find($id);
        }else{

            $this->recordModel = $this->model;
        }

        // Store original data before applying new changes
        $originalData = $this->recordModel->getOriginal();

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

        $changedData = [];
        foreach ($originalData as $key => $oldValue) {
            if ($key !== 'avatar') {
                continue; // Skip keys other than 'avatar'
            }
            $newValue = $this->recordModel->$key;
            if ($oldValue !== $newValue) {
                if ($oldValue == null){
                    $oldValue = 'null';
                }
                $changedData[$key] = [
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                ];
            }
        }

        //dd($changedData);
        $this->BeforeSave($changedData,$id);
        //  dd($this->recordModel);

        if ($moduleName == 'Client'){
            $datas = Backend\Client::find($id);
            $datas->avatar = $this->recordModel->avatar;
            $datas->update();
        }


        $id = $this->recordModel->id;
        $this->set('id', $id);
       // $this->AfterSave(); //This function will be called after create/update a record
        return redirect()->route('client.client',[$moduleName,'Show',$id])->with('success', 'Record Successfully Saved!');
    }

    protected function senddepositrequeststatusupdate($email){
        $nameUrl = '/login';
        $url = config('app.url') . $nameUrl ;
        $domain =config('app.url');
        $logo = $domain.'/'.config('app.logo', 'assets/images/logo-icon.png');
        // $user->delete();
        // dd($url,$domain);

        $companyName = config('app.company_name', 'Default Company');
        $contactusEmail = config('app.contactusMail', 'contactus@contactus.com');
        $faqContant = 'You can also chat with a real live human during our operating hours.
                    they can answer questions about account or help you with your meditation practice.';
        $buttonContant = 'We hope our clients will lead you, like many other before you.Now your deposit request status is updated Login your account start to made deposits. ';
        $subjectContant = 'Deposit Request status';
        $currentYear = date('Y');



        try {
            Mail::send('email.accountstatus', [
                'url' => $url,
                'companyName' => $companyName,
                'contactusEmail' => $contactusEmail,
                'faqContent' => $faqContant,
                'buttonContent' => $buttonContant,
                'year' =>  $currentYear,

            ], function ($message) use ($email) {
                $message->to($email);
                $message->subject('Deposit Request status');
            });
            return true;
            // return response()->json(['status' => 'success', 'message' => 'Email sent successfully']);
        } catch (\Exception $e) {
            //$user->delete();
            return false;
            // return redirect()->back()->with('success','Account Request created but EMail can not sent successfully');
        }


    }

    protected function sendwithdrawrequeststatusupdate($email){
        $nameUrl = '/login';
        $url = config('app.url') . $nameUrl ;
        $domain = config('app.url');
        $logo = $domain.'/'.config('app.logo', 'assets/images/logo-icon.png');
        // $user->delete();
        // dd($url,$domain);

        $companyName = config('app.company_name', 'Default Company');
        $contactusEmail = config('app.contactusMail', 'contactus@contactus.com');
        $faqContant = 'You can also chat with a real live human during our operating hours.
                    they can answer questions about account or help you with your meditation practice.';
        $buttonContant = 'We hope our clients will lead you, like many other before you.Now your withdraw request status is updated Login your account start to made withdraw. ';
        $subjectContant = 'Withdraw Request status';
        $currentYear = date('Y');



        try {
            Mail::mailer('deposit')->send('email.accountstatus', [
                'url' => $url,
                'companyName' => $companyName,
                'contactusEmail' => $contactusEmail,
                'faqContent' => $faqContant,
                'buttonContent' => $buttonContant,
                'year' =>  $currentYear,

            ], function ($message) use ($email) {
                $message->to($email);
                $message->from(env('MAIL_FROM_ADDRESS_SEC'), env('MAIL_FROM_NAME_SEC'));
                $message->subject('Withdraw Request status');
            });
            return true;
            // return response()->json(['status' => 'success', 'message' => 'Email sent successfully']);
        } catch (\Exception $e) {
            //$user->delete();
            return false;
            // return redirect()->back()->with('success','Account Request created but EMail can not sent successfully');
        }


    }
}
