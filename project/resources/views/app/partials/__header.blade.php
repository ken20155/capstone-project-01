<?php $baseurl = BASEURL; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
          
          <meta charset="utf-8" />
          <title><?=$title?> | <?=PROJECTTITLE?></title>
          <meta name="csrf-token" content="{{ csrf_token() }}">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
          <meta content="Themesdesign" name="author" />
          <!-- App favicon -->
          <link rel="shortcut icon" href="<?=$baseurl?>public/plugins/assets/images/users/icon/LOGO_ROA.png">
          <?php 
              foreach ($links['css'] as $key => $CSS) { 
                  echo $CSS;
              }
          ?>  
    </head>
    <body data-topbar="dark">
        <!-- Loader -->
        <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <i class="ri-loader-line spin-icon"></i>
                </div>
            </div>
        </div>
