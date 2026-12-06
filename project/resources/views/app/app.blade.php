
<?php 
echo $header;
echo '<div id="layout-wrapper">';
    echo $topbar;
    echo '<div class="">';
        echo $sidebar;
        echo '<div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">';
                        echo $body;
        echo '      </div>
                </div>';
         echo $footer;    
        echo '</div>';
    echo '</div>';
echo '</div>';
    echo $settings;
echo $footerlink;
?>

