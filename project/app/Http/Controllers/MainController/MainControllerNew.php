<?php

namespace App\Http\Controllers\MainController;


use App\Http\Controllers\Controller;
use App\Models\MainModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Helpers\Helpers;
use App\Http\Controllers\Helpers\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Request;

class MainController extends Controller
{
    function __construct() {
        $this->model = new MainModel();
    }
    public function redirect(){
        return redirect(REDIRECT);
    }
    public function redirectLandingPage(){
        return redirect('pages/home');
    }
    public function getContent($params){
        //dd(Helpers::session());
        if (!Auth::check()) {
            return Helpers::redirect();
        }
        
       
        $componentsController = 'defaultPage';
        $componentsClass = str_replace(' ', '', ucwords(str_replace('-', ' ', $params)));
        $componentsController = Str::of($componentsController)->camel();
        $componentsClassRender = "App\\Http\\Controllers\\Components\\$componentsClass\\$componentsClass";
        $componentsController = ''.$componentsController.'';
        if(method_exists($componentsClassRender, $componentsController)) {
            $data = app($componentsClassRender)->$componentsController($params);
            $customViewPath = app_path('Http/Controllers/Components/'.$componentsClass.'/views');
            View::addLocation($customViewPath);
            //$menu = Helpers::menu($params);
            // $menu_user_role = explode(',',$menu['selected_menu']->user_role);
            $session =  Helpers::session();
            // if (!in_array($session['session']['user_role'],$menu_user_role)) {
            //    return 'Unabled To Access';
            // }
            //dd($menu);
            $data['session'] = $session;
            //$data['sidebar'] = $menu['sidebar'];
            //$data['directory'] = $menu['get_menu_directory'];
            $data['title']  =  str_replace(' ', ' ', ucwords(str_replace('-', ' ', $params)));
            $data['params'] =  $params;//str_replace(' ', ' ', ucwords(str_replace('-', ' ', $params)));
            $data['content'] = view('content', $data)->render();
            //$logo = $this->model->getRow('SELECT * FROM tbl_users WHERE user_id = ?',[1]);
            //$data['logo'] = BASEURL.'public/main/uploaded/profile/'.$logo->folder.'/'.$logo->files;
            $data['links'] = $this->allPluginsSource()['mainpage'];
            $user_role_id = $session['session']['user_role'];
            $data['mymodules'] = $this->getMyModules()[$user_role_id];
            $content = [
                'page'          =>  $params,
                'start'         => '<!DOCTYPE html><html lang="en">',
                'header'        => view('app.partials.__header', $data),
                'sidebar'       => view('app.partials.__sidebar', $data),
                'topbar'        => view('app.partials.__topbar', $data),
                'body'          => view('app.partials.__content', $data),
                'footer'        => view('app.partials.__footer', $data),
                'settings'      => view('app.partials.__settings', $data),
                'footerlink'    => view('app.partials.__footerjs', $data),
                'end'           => '</html>',
            ];
            return view('app.app', $content);
        }else{ 
            return 'Page Not Exist';
        }
    }
    private function allPluginsSource(){
        $baseurl = BASEURL;
        return [
            'mainpage'=>[
                'css'=>[
                    '<link href="'.$baseurl.'public/main/css/patient-modules.css" rel="stylesheet" type="text/css" />',
                    #<!-- jquery.vectormap css -->
                    '<link href="'.$baseurl.'public/plugins/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />',
                    #<!-- DataTables -->
                    '<link href="'.$baseurl.'public/plugins/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/datatables.net-select-bs4/css//select.bootstrap4.min.css" rel="stylesheet" type="text/css" />',
                    #<!-- Responsive datatable examples -->
                    '<link href="'.$baseurl.'public/plugins/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/core/main.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/daygrid/main.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/bootstrap/main.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/timegrid/main.min.css" rel="stylesheet" type="text/css" />',

                    #<!-- Bootstrap Css -->
                    '<link href="'.$baseurl.'public/plugins/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />',
                    #<!-- Bootstrap Css -->
                    '<link href="'.$baseurl.'public/plugins/assets/css/icons.min.css" rel="stylesheet" type="text/css" />',
                    #<!-- App Css-->
                    '<link href="'.$baseurl.'public/plugins/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">',
                ],
                'js'=>[
                    '<script src="'.$baseurl.'public/plugins/assets/libs/jquery/jquery.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/metismenu/metisMenu.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/simplebar/simplebar.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/node-waves/waves.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/block-ui/jquery.blockUI.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/sweetalert/sweetalert.min.js"></script>',#<!-- Sweet Alerts js -->
                    # <!-- calendar -->
                    '<script src="'.$baseurl.'public/plugins/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/moment/min/moment.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/jquery-ui-dist/jquery-ui.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/core/main.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/bootstrap/main.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/daygrid/main.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/timegrid/main.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/@fullcalendar/interaction/main.min.js"></script>',
                    #<!-- apexcharts -->
                    '<script src="'.$baseurl.'public/plugins/assets/libs/apexcharts/apexcharts.min.js"></script>',
                    #<!-- jquery.vectormap map -->
                    '<script src="'.$baseurl.'public/plugins/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js"></script>',
                    #<!-- Required datatable js -->
                    '<script src="'.$baseurl.'public/plugins/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>',
                    #<!-- Responsive examples -->
                    '<script src="'.$baseurl.'public/plugins/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>',
                    // '<script src="'.$baseurl.'public/plugins/assets/js/pages/dashboard.init.js"></script>',
                    #<!-- App js -->
                    '<script src="'.$baseurl.'public/plugins/assets/js/app.js"></script>',
                    '<script src="'.$baseurl.'public/main/js/patient-modules.js"></script>',
                ]
            ],
            'authform'=>[
                'css'=>[
                    '<link href="'.$baseurl.'public/plugins/assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />',
                    '<link href="'.$baseurl.'public/plugins/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />',//Bootstrap Css
                    '<link href="'.$baseurl.'public/plugins/assets/css/icons.min.css" rel="stylesheet" type="text/css" />',//Icons Css
                    '<link href="'.$baseurl.'public/plugins/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />',//App Css
                ],
                'js'=>[
                    '<script src="'.$baseurl.'public/plugins/assets/libs/jquery/jquery.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/metismenu/metisMenu.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/simplebar/simplebar.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/node-waves/waves.min.js"></script>',
                    '<script src="'.$baseurl.'public/plugins/assets/libs/sweetalert2/sweetalert2.min.js"></script>',#<!-- Sweet Alerts js -->
                    '<script src="'.$baseurl.'public/plugins/assets/libs/sweetalert/sweetalert.min.js"></script>',#<!-- Sweet Alerts js -->
                    '<script src="'.$baseurl.'public/plugins/assets/js/app.js"></script>',
                ]
            ]
        ];
    }
    private function getMyModules(){
        $services_module = '
        
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-profile-line"></i>
                                <span>Services Master List</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="services-list">Services List</a></li>
                                <li><a href="services-offered">Services Offered</a></li>
                            </ul>
                        </li>
        ';
        return [
                1   =>  '<li>
                            <a href="dashboard" class="waves-effect">
                                <i class="ri-dashboard-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="d-none">
                            <a href="appointment-monitoring" class=" waves-effect">
                                <i class="ri-calendar-2-line"></i>
                                <span>Appointment Monitoring</span>
                            </a>
                        </li>
                        <li class="d-none">
                            <a href="all-patients" class=" waves-effect">
                                <i class="ri-user-add-line"></i>
                                <span>Patients</span>
                            </a>
                        </li>
                         <li>
                            <a href="users-account" class=" waves-effect">
                                <i class="ri-group-line"></i>
                                <span>Users Account</span>
                            </a>
                        </li>
                        <li class="d-none">
                            <a href="reports" class=" waves-effect">
                                <i class="ri-profile-line"></i>
                                <span>Reports</span>
                            </a>
                        </li>
                        <li class="d-none">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-mail-send-line"></i>
                                <span>Notifications</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="sms-logs">SMS Logs</a></li>
                                <li><a href="email-reminder">Email Reminder</a></li>
                                <li><a href="broadcast-announcement">Broadcast Announcement</a></li>
                            </ul>
                        </li>



                        <li>
                            <a href="appointment-monitoring" class="waves-effect">
                                <i class="ri-calendar-2-line"></i>
                                <span>Appointment Monitoring</span>
                            </a>
                        </li>
                        <li>
                            <a href="billing-transactions" class="waves-effect">
                                <i class="ri-profile-line"></i>
                            <span>Billing & Transactions</span>
                        </a>
                        </li>
                        <li>
                            <a href="administrative-reports" class="waves-effect">
                                <i class="ri-file-chart-line"></i>
                                <span>Administrative Reports</span>
                            </a>
                        </li>
                        <li>
                            <a href="audit-logs" class="waves-effect">
                                <i class="ri-history-line"></i>
                                <span>Audit Logs</span>
                            </a>
                        </li>
                        <li>
                            <a href="clinic-operations" class="waves-effect">
                                <i class="ri-hospital-line"></i>
                                <span>Clinic Operations</span>
                            </a>
                        </li>

                        '.$services_module.'
                        
                        ',
                2   =>  '<li>
                            <a href="dashboard" class="waves-effect">
                                <i class="ri-dashboard-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="manage-schedule" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Manage Schedule</span>
                            </a>
                        <li>
                            <a href="generate-appointment-slots" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Appointment Slots</span>
                            </a>
                        </li>
                        <li>
                            <a href="doctor-appointments" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Appointments</span>
                            </a>
                        </li>
                        <li>
                            <a href="patient-medical-records" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Patient Medical Records</span>
                            </a>
                        </li>
                        <li>
                            <a href="doctor-consultation" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Doctor Consultation</span>
                            </a>
                        </li>
                        <li>
                            <a href="doctor-referral" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Doctor Referral</span>
                            </a>
                        </li>
                        '.$services_module.'
                        ',
                3   =>  '<li>
                            <a href="dashboard?title=Home" class="waves-effect">
                                <i class="ri-dashboard-line"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="my-children" class=" waves-effect">
                                <i class="dripicons-user-group"></i>
                                <span>My Children</span>
                            </a>
                        </li>
                        <li>
                            <a href="book-appointment" class=" waves-effect">
                                <i class="ri-calendar-event-line"></i>
                                <span>Book Appointments</span>
                            </a>
                        </li>
                        <li>
                            <a href="my-appointments" class=" waves-effect">
                                <i class="ri-calendar-2-line"></i>
                                <span>My Appointment</span>
                            </a>
                        </li>
                        <li>
                            <a href="parent-medical-records" class=" waves-effect">
                                <i class="ri-calendar-2-line"></i>
                                <span>Medical Records</span>
                            </a>
                        </li>
                        <li>
                            <a href="parent-billing" class=" waves-effect">
                                <i class="ri-calendar-2-line"></i>
                                <span>Billing</span>
                            </a>
                        </li>
                        ',
                4   =>  '
                        <li>
                            <a href="clinic-staff" class="waves-effect">
                                <i class="ri-dashboard-line"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="clinic-queue" class="waves-effect">
                                <i class="ri-dashboard-line"></i>
                                <span>ClinicQueue</span>
                            </a>
                        </li>
                        ',
                5   =>  '
                        <li>
                            <a href="live-monitor" class="waves-effect">
                                <i class="ri-dashboard-line"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        ',
        ];
    }
    public function serveCustomJS($module){
        if (!Auth::check()) {
            return 'Unabled To Access';
        }
        $module = ucfirst(Str::camel($module));
        $defaultJS = [
            app_path("Http/Controllers/Components/{$module}/custom.js"),
        ];
        $customJS = [];
        $componentsClassRender = "App\\Http\\Controllers\\Components\\{$module}\\{$module}";
        if (method_exists($componentsClassRender, 'js')) {
            $customRender = app($componentsClassRender)->js();
            foreach ($customRender as $R) {
                $customJS[] = app_path("Http/Controllers/Components/{$module}/js/sample.js");
            }
        }
        $allJSFiles = array_merge($defaultJS, $customJS);
        $response = '';
        foreach ($allJSFiles as $jsFile) {
            if (File::exists($jsFile)) {
                $response .= file_get_contents($jsFile) . "\n";
            }
        }
        if (!empty($response)) {
            return response($response)->header('Content-Type', 'application/javascript');
        } else {
            return '';
        }
    }
    public function runComponentFunction($componentsClass, $componentsController)
    {
        if (!Auth::check()) {
            abort(403, 'Unable To Access');
        }

        $moduleName = str_replace(' ', '', ucwords(str_replace('-', ' ', $componentsClass)));
        $methodName = (string) Str::of($componentsController)->camel();

        $controllerClass = "App\\Http\\Controllers\\Components\\{$moduleName}\\{$moduleName}";

        if (!method_exists($controllerClass, $methodName)) {
            return 'Page Not Exist';
        }

        $controller = app($controllerClass);

        // Execute the original component method first.
        $result = $controller->$methodName();

        // Only recognized write actions with an explicit successful response are logged.
        $action = $this->getAuditAction($methodName);
       
        if ($action !== null && $this->isSuccessfulAuditResponse($result)) {
            $responseData = $this->getAuditResponseData($result);

            AuditLogger::log([
                'action' => $action,
                'module' => $moduleName,
                'description' => "{$action} operation executed in {$moduleName}::{$methodName}",
                'record_id' => $responseData['record_id'] ?? $responseData['id'] ?? null,
            ]);
        }

        return $result;
    }

    /**
     * Map recognized write method names to audit actions.
     * Read-only methods are intentionally excluded.
     */
    private function getAuditAction(string $methodName): ?string
    {
        $method = strtolower($methodName);

        $actionMap = [
            'create'  => 'CREATE',
            'add'     => 'CREATE',
            'store'   => 'CREATE',
            'save'    => 'CREATE',
            'update'  => 'UPDATE',
            'edit'    => 'UPDATE',
            'delete'  => 'DELETE',
            'remove'  => 'DELETE',
            'cancel'  => 'CANCEL',
            'confirm' => 'CONFIRM',
            'complete'=> 'COMPLETE',
            'approve' => 'APPROVE',
            'reject'  => 'REJECT',
            'void'    => 'VOID',
            'payment' => 'PAYMENT',
            'checkin' => 'CHECK_IN',
            'call'    => 'CALL',
            'skip'    => 'SKIP',
        ];

        foreach ($actionMap as $keyword => $action) {
            if (preg_match('/(^|_)' . preg_quote($keyword, '/') . '($|_)/', $method)
                || str_contains($method, $keyword)) {
                return $action;
            }
        }

        return null;
    }

    /**
     * Extract JSON response data from common Laravel response types.
     */
    private function getAuditResponseData($result): array
    {
        if ($result instanceof JsonResponse) {
            $data = $result->getData(true);
            return is_array($data) ? $data : [];
        }

        if (is_array($result)) {
            return $result;
        }

        if ($result instanceof HttpResponse) {
            $contentType = $result->headers->get('Content-Type', '');

            if (stripos($contentType, 'application/json') !== false) {
                $data = json_decode($result->getContent(), true);
                return is_array($data) ? $data : [];
            }
        }

        return [];
    }

    /**
     * A component operation is successful only when its response explicitly
     * contains success=true or status=true.
     */
    private function isSuccessfulAuditResponse($result): bool
    {
        $data = $this->getAuditResponseData($result);

        return ($data['success'] ?? false) === true
            || ($data['status'] ?? false) === true;
    }
    public function getPublicPages($componentsClass){
        $componentsController = 'defaultPage';
        $componentsClass = str_replace(' ', '', ucwords(str_replace('-', ' ', $componentsClass)));
        $componentsController = Str::of($componentsController)->camel();
        $componentsClass = "App\\Http\\Controllers\\Publicpages\\$componentsClass\\$componentsClass";
        $componentsController = ''.$componentsController.'';
        return method_exists($componentsClass, $componentsController) ? app($componentsClass)->$componentsController() : 'Page Not Exist';
        //return $componentsClass;
    }
    public function getAuthForm($param = 'sign-in'){
        if (Auth::check()) {
            return redirect('component/view/dashboard');
        }
        $content['phoneNumber'] = '';
        if ($param === 'verify-phone-number') {
            $get = Request::all();
            if (!isset($get['phoneNumber'])) {
                 return 'Page Not Exist';
            }
            $content['phone_number'] = $get['phoneNumber'];
        }
        if ($param === 'sign-in' || $param === 'sign-up' || $param === 'forgot-password' || $param === 'verify-phone-number') {
            $content['page'] = ucwords(str_replace('-', ' ', $param));
            $content['links'] = $this->allPluginsSource()['authform'];
            $content['content'] = view('auth.'.$param.'.content',$content);
            return view('auth.template', $content);
        }else{
            return 'Page Not Exist';
        }
    }
    public function authFn($page)
    {
        $componentsClassRender = "App\\Http\\Controllers\\AuthController\\AuthController";

        if (!method_exists($componentsClassRender, $page)) {
            return 'Page Not Exist';
        }

        $authController = app($componentsClassRender);

        // Logout clears the authenticated session, so capture the user before calling it.
        if ($page === 'logout' && Auth::check()) {
            AuditLogger::log([
                'action' => 'LOGOUT',
                'module' => 'Authentication',
                'description' => 'User logged out',
            ]);

            return $authController->$page();
        }

        $result = $authController->$page();
        $responseData = $this->getAuditResponseData($result);

        // Authentication methods use different response keys in this application.
        if ($page === 'signin' && ($responseData['msg'] ?? false) === true
            && empty($responseData['is_verify_phone'])) {
            AuditLogger::log([
                'action' => 'LOGIN',
                'module' => 'Authentication',
                'description' => 'User logged in successfully',
            ]);
        } elseif ($page === 'signup' && ($responseData['success'] ?? false) === true) {
            AuditLogger::log([
                'action' => 'ACCOUNT_CREATED',
                'module' => 'Authentication',
                'description' => 'A new user account was registered',
            ]);
        } elseif ($page === 'confirmOtp' && ($responseData['success'] ?? false) === true) {
            AuditLogger::log([
                'action' => 'VERIFY_ACCOUNT',
                'module' => 'Authentication',
                'description' => 'User successfully verified their phone number',
            ]);
        }

        return $result;
    }

}
