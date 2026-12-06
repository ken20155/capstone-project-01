<?php 
namespace App\Http\Controllers\Components\PrescriptionsAndReferrals;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class PrescriptionsAndReferrals
{
    function __construct() {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('PrescriptionsAndReferrals');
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