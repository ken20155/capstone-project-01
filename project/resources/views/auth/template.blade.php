<?php $baseurl = BASEURL; ?>
<!DOCTYPE html>
    <head>
        <meta charset="utf-8" />
        <title><?=$page?> | <?=PROJECTTITLE?></title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?=$baseurl?>public/plugins/assets/images/users/icon/logo2-only.png">
        <?php 
            foreach ($links['css'] as $key => $CSS) { 
                echo $CSS;
            }
            
        ?>  
    </head>
    <body class="auth-body-bg">
        <!-- Loader -->
        <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <i class="ri-loader-line spin-icon"></i>
                </div>
            </div>
        </div>
        <div class="bg-overlay"></div>
        <div class="wrapper-page">
            <div class="container-fluid p-0">
                <div class="card">
                    <div class="card-body">

                        <div class="text-center mt-4">
                            <div class="mb-3">
                                <a href="#" class="auth-logo">
                                    <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/logo.png" height="100" width="380"  class="logo-dark mx-auto" alt="">
                                    <img src="<?=$baseurl?>public/plugins/assets/images/users/icon/logo.png" height="100" width="380"  class="logo-light mx-auto" alt="">
                                </a>
                            </div>
                        </div>
    
                        <h4 class="text-muted text-center font-size-18"><b><?= $page ?></b></h4>
    
                        <div class="p-3">
                                <?= $content ?>
                        </div>
                        <!-- end -->
                    </div>
                    <!-- end cardbody -->
                </div>
                <!-- end card -->
            </div>
            <!-- end container -->
        </div>
        

        <script>
            var baseUrl = "<?= $baseurl ?>";
        </script>
        <?php 
            foreach ($links['js'] as $key => $JS) { 
                echo $JS;
            }
        ?> 
        <script src="<?= $baseurl ?>public/main/js/main.js"></script>
        <script src="<?= $baseurl ?>public/main/js/common.js"></script>
    </body>
</html>
