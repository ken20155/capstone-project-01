<?php 
namespace App\Http\Controllers\Components\UsersAccount;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\Hash;

class UsersAccount 
{
    function __construct() {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('UsersAccount');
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
        $sql = 'SELECT * FROM tbl_users WHERE user_id = ?';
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
        $sql = 'SELECT * FROM tbl_users WHERE username = ?';
        $param = [$username];
        $session = $this->session;
        $result =  $this->model->getRow($sql, $param);
        if ($result) {
            $response['success'] = false;
            $response['exist'] = true;
            $response['msg'] = 'Username already exist';
        }else{
            $data['first_name'] = $first_name;
            $data['middle_name'] = $middle_name;
            $data['last_name'] = $last_name;
            $data['fullname'] = $first_name.' '.$middle_name.' '.$last_name;
           // $data['bday'] = $bday;
            $data['email'] = $email;
            $data['phone_number'] = $phone_number;
            $data['username'] = $username;
            $data['gender'] = $gender;
            $data['user_role'] = $user_role;
            $data['position'] = $position;
            $data['specialization'] = $specialization;
            $data['credentials'] = $credentials;
            $data['added_by'] = $session['user_id'];
            $data['added_date'] = date(SQLDATETIME);
            $data['password'] = Hash::make($password);
            $res = $this->model->insert('tbl_users', $data);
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
        $data['first_name'] = $first_name;
        $data['middle_name'] = $middle_name;
        $data['last_name'] = $last_name;
        $data['fullname'] = $first_name.' '.$middle_name.' '.$last_name;
        // $data['bday'] = $bday;
        $data['email'] = $email;
        $data['phone_number'] = $phone_number;
        $data['username'] = $username;
        $data['position'] = $position;
        $data['gender'] = $gender;
        $data['specialization'] = $specialization;
        $data['credentials'] = $credentials;
        $data['user_role'] = $user_role;
        $data['edited_by'] = $session['user_id'];
        $data['edited_date'] = date(SQLDATETIME);
        if (isset($password) && $password != null && $password != '') {
            $data['password'] = Hash::make($password);
        }
        $where = [
            ['field' => 'user_id','value'=> $user_id]
        ];
        $res = $this->model->updateWhere('tbl_users', $where, $data);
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
            ['field' => 'user_id','value'=> $post['id']]
        ];
        $res = $this->model->updateWhere('tbl_users', $where, $data);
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
        $sql = "SELECT * FROM tbl_users WHERE deleted = 0 ORDER BY credentials DESC";
        $result =  $this->model->getResults($sql, []);  
        $data = [];
        $x = 1;
        if ($result) {
            foreach ($result as $key => $R) {
                $crdentials = '
                                 data-id = "'.$R->user_id.'"
                             ';
                //  if ($R->status == 'PENDING') {
                //      $status = 'primary';
                //  }elseif ($R->status == 'ACCEPTED') {
                //      $status = 'success';
                //  }else{
                //      $status = 'warning';
                //  }
                switch ($R->user_role) {
                    case 1:
                            $user_role_desc = 'Admin';
                        break;
                    case 2:
                            $user_role_desc = 'Doctor';
                        break;
                    case 3:
                            $user_role_desc = 'Parent / Guardian';
                        break;
                    case 4:
                            $user_role_desc = 'Staff';
                        break;
                    
                    default:
                            $user_role_desc = 'TV Monitor Live';
                        break;
                }
                $data[] = [
                 '#' => $x++,
                 'username' => $R->username,
                 'fullname' => $R->first_name.' '.$R->middle_name.' '.$R->last_name,
                 'position' => $R->position,
                 'specialization' => $R->specialization,
                 'credentials' => $R->credentials, 
                 'email' => $R->email,
                 'user_role_desc' => $user_role_desc,
                //'email' => $R->email,
                //'phone_number' => $R->phone_number,
                //'added_date' => date(LONGDATE,strtotime($R->added_date)),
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