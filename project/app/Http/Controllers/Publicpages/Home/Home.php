<?php 
namespace App\Http\Controllers\Publicpages\Home;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
class Home extends Controller
{
    function __construct() {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getPublicView('Home');
    }
    public function defaultPage(){
        $d['headerPlugin'] = $this->headerPlugin();
        $d['footerPlugin'] = $this->footerPlugin();
        return  view('content', $d)->render();
    }
    public function headerPlugin(){
        $baseurl = BASEURL;
        return '<link href="'.$baseurl.'public/main/public_page_plugins/roa-clinic-style.css" rel="stylesheet" type="text/css" />
                <link href="'.$baseurl.'public/plugins/assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />';
    }
    public function footerPlugin(){
        $baseurl = BASEURL;
        return '<script src="'.$baseurl.'public/main/public_page_plugins/script.js"></script> 

                <script src="'.$baseurl.'public/plugins/assets/libs/jquery/jquery.min.js"></script>
                <script src="'.$baseurl.'public/plugins/assets/libs/sweetalert2/sweetalert2.min.js"></script>
                <script src="'.$baseurl.'public/plugins/assets/libs/sweetalert/sweetalert.min.js"></script>
                                <script src="'.$baseurl.'public/main/js/main.js"></script>
                <script src="'.$baseurl.'public/main/js/common.js"></script>
                ';
        
    }
}
?>