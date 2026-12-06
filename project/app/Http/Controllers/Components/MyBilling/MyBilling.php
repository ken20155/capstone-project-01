<?php 
namespace App\Http\Controllers\Components\MyBilling;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class MyBilling
{
    function __construct() {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('MyBilling');
        $this->session = Helpers::session()['session'];
    }
    public static function js(){
        return [
            'js/sample'
        ];
    }
    public function defaultPage($params){
        $data = [];
        $session = $this->session;
        $content = '';
        return $data;
    }
}