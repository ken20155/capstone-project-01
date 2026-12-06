<?php 
namespace App\Http\Controllers\Components\MyChildren;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class MyChildren
{
    function __construct() {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('MyChildren');
        $this->session = Helpers::session()['session'];
    }
    public static function js(){
        return [
            'js/sample'
        ];
    }
    public function defaultPage($params){
        $params_url = Helpers::allr();
        $data = [];
        $session = $this->session;
        $content = '';
        if (!isset($params_url['page'])) {
            $content = $this->allMyChildred();
        }
        if (isset($params_url['page']) && $params_url['page'] == 'view-childred') {
            $content = $this->viewChildred();
        }
        if (isset($params_url['page']) && $params_url['page'] == 'edit-childred') {
            $content = $this->editChildred();
        }
        if (isset($params_url['page']) && $params_url['page'] == 'add-childred') {
            $content = $this->addChildred();
        }
        if (isset($params_url['page']) && $params_url['page'] == 'all-my-childred') {
            $content = $this->allMyChildred();
        }

        $data['body_content'] = $content;
        return $data;
    }
    private function allMyChildred(){

        $session = $this->session;
        $user_id = $session['user_id']; // Adjust to your actual session structure

        $sql = "
            SELECT *
            FROM tbl_child_profiles
            WHERE user_id = ?
            ORDER BY created_at DESC
        ";

        // Use your model's method for fetching multiple rows
        $children = $this->model->getResults($sql, [$user_id]);

        $d['children'] = $children;

        return view('pages.all-my-childred', $d)->render();

    }
    private function viewChildred(){

        $session = $this->session;
        $user_id = $session['user_id'];

        // Get ID from URL
        $id = $_GET['id'] ?? 0;

        $sql = "
            SELECT
                c.*,
                CONCAT_WS(' ', u.first_name, u.last_name) AS guardian_name
            FROM tbl_child_profiles c
            LEFT JOIN tbl_users u
                ON u.user_id = c.user_id
            WHERE c.child_id = ?
            AND c.user_id = ?
            LIMIT 1
        ";

        $row = $this->model->getRow($sql, [$id, $user_id]);

        if (!$row) {
            return view('pages.all-my-childred', [
                'children' => [],
                'msg' => 'Child profile not found.'
            ])->render();
        }

        $d['data'] = $row;

        return view('pages.view-childred', $d)->render();

    }

    private function editChildred(){

        $post = Helpers::allr();

        // Get child ID
        $id = $post['id'] ?? 0;

        // Get logged-in user
        $session = $this->session;
        $user_id = $session['user_id']; // Adjust to your actual session structure

        // Retrieve child details
        $sql = "
            SELECT *
            FROM tbl_child_profiles
            WHERE child_id = ?
            AND user_id = ?
            LIMIT 1
        ";

        $row = $this->model->getRow($sql, [$id, $user_id]);

        if (!$row) {

            // Handle invalid or unauthorized child
            return view('pages.all-my-childred', [
                'test' => '',
                'msg' => 'Child profile not found.'
            ])->render();

        }

        $d['data'] = $row;

        return view('pages.edit-childred', $d)->render();

    }

    private function addChildred(){

        $d['test'] = '';

        return view('pages.add-childred', $d)->render();

    }
    

    public function manageChild(){

        $post = Helpers::post();

        $action = $post['action'] ?? '';

        switch ($action) {

            case 'add-child':
                return $this->createChild($post);
                break;

            case 'edit-child':
                return $this->updateChild($post);
                break;

            default:

                return [
                    'success' => false,
                    'exist' => false,
                    'msg' => 'Invalid action.'
                ];

        }

    }

    public function createChild($post){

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


        // Get logged-in user ID
        $session = $this->session;
        $user_id = $session['user_id']; // Adjust based on your session structure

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


    public function updateChild($post){

        $response = [
            'success' => false,
            'exist' => false,
            'msg' => ''
        ];

        $child_id = $post['child_id'] ?? 0;
        $status = $post['status'] ?? 'Active';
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
            empty($child_id) ||
            $first_name === '' ||
            $last_name === '' ||
            $date_of_birth === '' ||
            !in_array($sex, ['Male', 'Female'], true) ||
            !in_array($status, ['Active', 'Inactive'], true)
        ) {
            $response['msg'] = 'Please complete all required fields.';
            return $response;
        }

        // Validate date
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


        // Logged-in parent
        $session = $this->session;
        $user_id = $session['user_id']; // Adjust based on your session structure

        // Check if child belongs to logged-in parent
        $sql = "
            SELECT child_id
            FROM tbl_child_profiles
            WHERE child_id = ?
            AND user_id = ?
            LIMIT 1
        ";

        $child = $this->model->getRow(
            $sql,
            [$child_id, $user_id]
        );

        if (!$child) {

            $response['msg'] = 'Child profile not found or you are not authorized to update it.';
            return $response;

        }

        // Build full name
        $full_name = implode(' ', array_filter([
            $first_name,
            $middle_name,
            $last_name
        ], function($value) {
            return $value !== '';
        }));

        // Duplicate validation excluding current child
        $sql = "
            SELECT child_id
            FROM tbl_child_profiles
            WHERE user_id = ?
            AND child_id != ?
            AND LOWER(TRIM(CONCAT_WS(
                ' ',
                TRIM(first_name),
                NULLIF(TRIM(middle_name), ''),
                TRIM(last_name)
            ))) = LOWER(?)
            AND date_of_birth = ?
            LIMIT 1
        ";

        $duplicate = $this->model->getRow(
            $sql,
            [$user_id, $child_id, $full_name, $date_of_birth]
        );

        if ($duplicate) {

            $response['exist'] = true;
            $response['msg'] = 'Another child profile already exists with the same full name and date of birth.';

            return $response;

        }

        // Update data
        $data = [
            'first_name' => $first_name,
            'middle_name' => $middle_name ?: null,
            'last_name' => $last_name,
            'date_of_birth' => $date_of_birth,
            'sex' => $sex,
            'blood_type' => $blood_type ?: 'Unknown',
            'allergies' => $allergies ?: null,
            'medical_history' => $medical_history ?: null,
            'status' => $status,
            'updated_at' => date(SQLDATETIME)
        ];

        $where = [
            [
                'field' => 'child_id',
                'value' => $child_id
            ],
            [
                'field' => 'user_id',
                'value' => $user_id
            ]
        ];

        $res = $this->model->updateWhere(
            'tbl_child_profiles',
            $where,
            $data
        );

        if ($res) {

            $response['success'] = true;
            $response['msg'] = 'Child profile successfully updated!';

        } else {

            $response['msg'] = 'Unable to update child profile. Please try again.';

        }

        return $response;

    }
       


}