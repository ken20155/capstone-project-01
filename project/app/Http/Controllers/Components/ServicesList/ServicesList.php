<?php 
namespace App\Http\Controllers\Components\ServicesList;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\Hash;

class ServicesList 
{
    function __construct() {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('ServicesList');
        $this->session = Helpers::session()['session'];
    }
    public static function js(){
        return [
            'js/sample'
        ];
    }
    public function defaultPage($params){
        $data = [];
        return [
            'test' => 'ken'
        ];
    }
    public function viewDataUser(){
        $post = Helpers::post();
        extract($post);
        $sql = 'SELECT * FROM tbl_services WHERE services_id = ?';
        $param = [$id];
        $row =  $this->model->getRow($sql, $param);
        $d['data'] = $row;
        return [
            'action' => 'Edit',
            'body' =>  view('modal-content.view', $d)->render(),
            'footer' =>  '<button type="submit" class="btn btn-primary btn-sm">Save</button>',
        ];
    }
    public function addNewUser(){
        $post = Helpers::post();
        extract($post);
        $d['data'] = false;
        return [
            'action' => 'Add New',
            'body' =>  view('modal-content.view', $d)->render(),
            'footer' =>  '<button type="submit" class="btn btn-primary btn-sm">Save</button>',
        ];
    }
    public function crudAction(){
        $post = Helpers::post();
        if ($post['action'] == 'add') {
            return $this->createUser($post);
        }else{
            return $this->updateUser($post);
        }
    }
    public function createUser($post){
        extract($post);
        $sql = 'SELECT * FROM tbl_services WHERE `service_name` = ?';
        $param = [$service_name];
        $session = $this->session;
        $result =  $this->model->getRow($sql, $param);
        if ($result) {
            $response['success'] = false;
            $response['exist'] = true;
            $response['msg'] = 'Service Name already exist';
        }else{
            $data['service_name'] = $service_name;
            $data['category'] = $category;
            $data['rate'] = $rate;
            $data['remarks'] = $remarks;
            $data['description'] = $description;
            $data['created_at'] = date(SQLDATETIME);
            $res = $this->model->insert('tbl_services', $data);
            if ($res) {
                $response['success'] = true;
                $response['exist'] = false;
                $response['msg'] = 'Successfully Added!';
            }
        }
        return $response;
    }
    public function updateUser($post){
        extract($post);
        $session = $this->session;
        $data['service_name'] = $service_name;
        $data['category'] = $category;
        $data['rate'] = $rate;
        $data['remarks'] = $remarks;
        $data['description'] = $description;
        $data['updated_at'] = date(SQLDATETIME);
        $where = [
            ['field' => 'services_id','value'=> $services_id]
        ];
        $res = $this->model->updateWhere('tbl_services', $where, $data);
        if ($res) {
            $response['success'] = true;
            $response['exist'] = false;
            $response['msg'] = 'Successfully Updated!';
        }else{
            $response['success'] = true;
            $response['exist'] = false;
            $response['msg'] = 'Successfully Updated!';
        }
        return $response;
    }
    public function deleteDataUser(){
        $post = Helpers::post();
        $data['deleted'] = 1;
        $where = [
            ['field' => 'services_id','value'=> $post['id']]
        ];
        $res = $this->model->updateWhere('tbl_services', $where, $data);
        if ($res) {
            $response['success'] = true;
            $response['msg'] = 'Deleted Successfully';
        }else{
            $response['success'] = false;
            $response['msg'] = 'Error';
        }
        return response()->json($response);
    }
    public function listUsers(){
        $post = Helpers::post();
        //dd($post);
        $and = '';
        if (!empty($post['category']) && is_array($post['category'])) {
            $categories = array_map(function ($category) {
                return "'" . addslashes($category) . "'";
            }, $post['category']);

            $placeholders = implode(',', $categories);
            $and .= " AND category IN ($placeholders) ";
        }

        $sql = "SELECT * FROM tbl_services WHERE deleted = 0 $and";
        $result =  $this->model->getResults($sql, []);  
        $data = [];
        $x = 1;
        if ($result) {
            foreach ($result as $key => $R) {
                $crdentials = '
                                 data-id = "'.$R->services_id.'"
                             ';
                //  if ($R->status == 'PENDING') {
                //      $status = 'primary';
                //  }elseif ($R->status == 'ACCEPTED') {
                //      $status = 'success';
                //  }else{
                //      $status = 'warning';
                //  }
                $data[] = [
                 '#' => $x++,
                 'service_name' => $R->service_name,
                 'category' => $R->category,
                 'rate' => $R->rate,
                 'remarks' => $R->remarks,
                 'description' => $R->description, 
                 'remarks' => $R->remarks, 
                 'action' => '

                     
                        <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                           <button type="button" class="btn btn-outline-secondary waves-effect waves-light" '.$crdentials.' id = "viewAccount"><i class="dripicons-document-edit"></i> / <i class="dripicons-preview"></i></button>
                           <button type="button" class="btn btn-outline-danger waves-effect waves-light" '.$crdentials.' id = "deleteData"><i class="dripicons-trash"></i></button>
                        </div>
                 ',
                ];
             }
        }
        return Helpers::generateDataTable($data);
    }
    public function acceptUser(){
        $post = Helpers::post();
        extract($post);
        $sql = 'SELECT * FROM tbl_users WHERE user_id = ?';
        $param = [$id];
        $row =  $this->model->getRow($sql, $param);
        $full_name =  $row->first_name.' '.$row->middle_name.' '.$row->last_name;
        $data['to_email'] = $row->email;
        $data['to_full_name'] = $full_name;
        $data['subject'] = 'Message From DTI Negosyo Center';
        $data['msg'] = 'Hello '.$full_name.', Your Application has been Accepted you can now login your account. Please click the link <a href="'.env('APP_URL').'auth/view/sign-in">Click me!</a>';
        $mail = Helpers::emailSender($data);
        if ($mail['success']) {
            $response['msg'] = $full_name.' application has been accepted successfully!';
            $response['success'] = true;
            $res['status'] = 'ACCEPTED';
            $res['id'] = $id;
            $this->updateStatus($res);
            return response()->json($response);
        }else{
            return $mail;
        }
    }
    public function declineUser(){
        $post = Helpers::post();
        extract($post);
        $sql = 'SELECT * FROM tbl_users WHERE user_id = ?';
        $param = [$id];
        $row =  $this->model->getRow($sql, $param);
        $full_name =  $row->first_name.' '.$row->middle_name.' '.$row->last_name;
        $data['to_email'] = $row->email;
        $data['to_full_name'] = $full_name;
        $data['subject'] = 'Message From DTI Negosyo Center';
        $data['msg'] = 'Hello '.$full_name.', Your Application has been declined';
        $mail = Helpers::emailSender($data);
        if ($mail['success']) {
            $response['msg'] = $full_name.' application has been declined successfully!';
            $response['success'] = true;
            $res['status'] = 'DECLINED';
            $res['id'] = $id;
            $this->updateStatus($res);
            return response()->json($response);
        }else{
            return $mail;
        }
    }
    public function updateStatus($res){
        $data['status'] = $res['status'];
        $where = [
            ['field' => 'user_id','value'=> $res['id']]
        ];
        $this->model->updateWhere('tbl_users', $where, $data);
    }
}