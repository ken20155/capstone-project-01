<?php

namespace App\Http\Controllers\AuthController;

use App\Http\Controllers\Controller;
use App\Models\MainModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\Artisan;

use Request;


class AuthController extends Controller
{
    function __construct() {
        $this->model = new MainModel();
    }
    public function signin(){
        $post = Request::post();
        //dd($post);
        $post['validator'] = [
            'username' => 'required',
            'password' => 'required',
        ];
        if ($validationResponse = Helpers::validateData($post)) {
            return $validationResponse;
        }
        $username = $post['username'];
        $password = $post['password'];
        $is_mobile_app = $post['isMobileApp'];
        //dd(bcrypt($password));
        $sql = 'SELECT * FROM tbl_users WHERE username = ? ';
        $param = [$username];
        $result =  $this->model->getRow($sql, $param);
        $response['msg'] = false;
        $response['is_verify_phone'] = false;
        if ($result && Hash::check($password,$result->password)) {
            if ($result->user_role == 3 && $result->is_phone_verify == 0) {
                $response['is_verify_phone'] = true;
                $response['phoneNumber'] = $result->phone_number;
                return response()->json($response);
            }
            if ($is_mobile_app == 'true' && $result->user_role != 3) {
               return response()->json($response);
            }
            Auth::loginUsingId($result->user_id);
            $session = [
                'user_id' => $result->user_id,
                'user_role' => $result->user_role,
                'user_role_desc' => $this->userRoleDesc($result->user_role),
            ];
            session(['session' => $session]);
            Session::forget('url.intended');
            $response['user_role'] = $result->user_role;
            $response['msg'] = true;
        }
        return response()->json($response);
    }
    public function userRoleDesc($id){
        switch ($id) {
            case 1:
                return 'ADMIN';
                break;
            case 2:
                return 'DOCTOR';
                break;
            case 3:
                return 'PATIENT_PARENT';
                break;
            
            default:
                return 'ADMIN';
                break;
        }
    }
    public function signup(){
        $post = Request::post();
        $post['validator'] = [
            'username' => 'required',
            'password' => 'required',
        ];
        if ($validationResponse = Helpers::validateData($post)) {
            return $validationResponse;
        }
        extract($post);
        $sql = 'SELECT * FROM tbl_users WHERE username = ?';
        $param = [$username];
        $result =  $this->model->getRow($sql, $param);
        $response['success'] = false;
        $response['exist'] = true;
        if ($result) {
            $response['msg'] = 'Username already exist!';
            return response()->json($response);
        }
        $sql1 = 'SELECT phone_number FROM tbl_users WHERE phone_number = ? and user_role = 3';
        $param1 = [$phone_number];
        $result1 =  $this->model->getRow($sql1, $param1);
        if ($result1) {
            $response['msg'] = 'Phone Number already exist!';
            return response()->json($response);
        }

        $data['first_name'] = $first_name;
        $data['middle_name'] = $middle_name ? $middle_name : null;
        $data['last_name'] = $last_name;
        $data['phone_number'] = $phone_number;
        $data['fullname'] = $first_name.' '.$middle_name.' '.$last_name;
        // $data['bday'] = $bday;
        $data['email'] = $email ? $email : null;
        $data['position'] = 'Patient';
        // $data['address'] = $address;
        // $data['gender'] = $gender;
        $data['username'] = $username;
        $data['user_role'] = 3;
        $otp_code = random_int(1000, 9999);
        $data['otp_code'] = $otp_code;
        $data['password'] = Hash::make($password);

        if ($this->processOtpV2($data)['success']) {
            $res = $this->model->insert('tbl_users', $data);
            $create_profile = $this->createChild($post,$res['id']);
            if (!$create_profile['success']) {
                return $create_profile;
            }
            if ($res) {
                $baseurl = BASEURL;
                $response['success'] = true;
                $response['exist'] = false;
                $response['phoneNumber'] = $phone_number;
                $response['redirect'] = $baseurl.'auth/view/verify-phone-number?phoneNumber='.$phone_number;
                $response['msg'] = 'Successfully Registered!. Thank you';
            }
        }else{
            $response['success'] = false;
            $response['exist'] = false;
            $response['msg'] = $this->processOtpV2($data)['msg'];
        }

        return response()->json($response);
    }
    public function createChild($post,$user_id){

        $response = [
            'success' => false,
            'exist' => false,
            'msg' => ''
        ];

        $first_name = trim($post['first_name'] ?? '');
        $middle_name = trim($post['middle_name'] ?? '');
        $last_name = trim($post['last_name'] ?? '');
        $date_of_birth = trim($post['date_of_birth'] ?? '');

        $sex = $post['sex'] ?? '';
        $blood_type = $post['blood_type'] ?? 'Unknown';
        $allergies = trim($post['allergies'] ?? '');
        $medical_history = trim($post['medical_history'] ?? '');

        // Required validation
        if (
            $first_name === '' ||
            $last_name === '' ||
            $date_of_birth === '' ||
            !in_array($sex, ['Male', 'Female'], true)
        ) {
            $response['msg'] = 'Please complete all required fields.';
            return $response;
        }

        // Validate date format and prevent future birth dates
        $birthDate = strtotime($date_of_birth);

        if (
            !$birthDate ||
            date('Y-m-d', $birthDate) !== $date_of_birth ||
            $birthDate > strtotime(date('Y-m-d'))
        ) {
            return [
                'success' => false,
                'exist' => false,
                'msg' => 'Invalid date of birth.'
            ];
        }



        $user_id = $user_id; // Adjust based on your session structure

        // Build full name
        $full_name = implode(' ', array_filter([
            $first_name,
            $middle_name,
            $last_name
        ], function($value) {
            return $value !== '';
        }));

        // Check duplicate full name + birthday + parent
        $sql = "
            SELECT child_id
            FROM tbl_child_profiles
            WHERE user_id = ?
            AND LOWER(TRIM(CONCAT_WS(
                ' ',
                TRIM(first_name),
                NULLIF(TRIM(middle_name), ''),
                TRIM(last_name)
            ))) = LOWER(?)
            AND date_of_birth = ?
            LIMIT 1
        ";

        $result = $this->model->getRow(
            $sql,
            [$user_id, $full_name, $date_of_birth]
        );

        if ($result) {

            $response['exist'] = true;
            $response['msg'] = 'Child profile already exists with the same full name and date of birth.';

            return $response;

        }

        // Insert data
        $data = [
            'user_id' => $user_id,
            'first_name' => $first_name,
            'middle_name' => $middle_name ?: null,
            'last_name' => $last_name,
            'date_of_birth' => $date_of_birth,
            'sex' => $sex,
            'blood_type' => $blood_type ?: 'Unknown',
            'allergies' => $allergies ?: null,
            'medical_history' => $medical_history ?: null,
            'created_at' => date(SQLDATETIME)
        ];

        $res = $this->model->insert(
            'tbl_child_profiles',
            $data
        );

        if ($res) {

            $response['success'] = true;
            $response['msg'] = 'Child profile successfully added!';

        } else {

            $response['msg'] = 'Unable to save child profile. Please try again.';

        }

        return $response;

    }
    public function confirmOtp(){
        $post = Request::post();
        $post['validator'] = [
            'phone_number' => 'required',
            'otp' => 'required',
        ];
        if ($validationResponse = Helpers::validateData($post)) {
            return $validationResponse;
        }
        extract($post);
        $sql = 'SELECT * FROM tbl_users WHERE phone_number = ? and otp_code = ? and user_role = 3';
        $param = [$phone_number,$otp];
        $result =  $this->model->getRow($sql, $param);
        if ($result) {
            $data['is_phone_verify'] = 1;
            $where = [
                ['field' => 'user_id','value'=> $result->user_id]
            ];
            $res = $this->model->updateWhere('tbl_users', $where, $data);
            $response['success'] = true;
        }else{
            $response['success'] = false;
            $response['msg'] = 'Invalid OTP';
        }
        return response()->json($response);
    }
    public static function processOtp($data){
        $sms = [
                'messages' => [
                    [
                        'sender_id' => env('SENDERID'),
                        'recipient' => $data['phone_number'],
                        'content' =>'From ROA Medical - Your OTP code is '.$data['otp_code'].'. Please do not share. Expires in 10 minutes.'
                    ]
                ]
        ]; 
        $res = Helpers::smsSenderV2($sms);
        return $res;
    }
    public static function processOtpV2($data){
        try {
            $sms = [
                'action' => '/otp/send_otp',
                'recipient' => $data['phone_number'],
                'content' =>'From ROA Medical - Your OTP code is '.$data['otp_code'].'. Please do not share. Expires in 10 minutes.'
            ]; 
            $res = Helpers::smsSenderV3($sms);
            return $res;
        } catch (\Throwable $th) {
            $errorMessage = $th->getMessage();

            if (method_exists($th, 'getResponse') && $th->getResponse()) {
                $responseBody = json_decode(
                    $th->getResponse()->getBody()->getContents(),
                    true
                );

                $errorMessage = $responseBody['message'][0]
                    ?? $responseBody['message']
                    ?? $errorMessage;
            }

            return [
                'success' => false,
                'msg' => $errorMessage
            ];
        }

    }
    public function logout(){
        Auth::logout();
        Session::forget('url.intended');
        session()->invalidate();
        session()->regenerateToken();
        //return redirect('auth/view/sign-in');
         return Helpers::redirect();
    }
}
