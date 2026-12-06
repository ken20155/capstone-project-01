            <div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <!-- User details -->
                    <div class="user-profile text-center mt-3">
                        <div class="">
                            <?php 
                                if ($session['session']['user_role'] == 1) { ?>
                                <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/admin-bg-white.png" alt="" class="avatar-md rounded-circle">
                            <?php } ?>
                            <?php if ($session['session']['user_role'] == 2) { ?>
                                <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/doctor-female-bg-white.png" alt="" class="avatar-md rounded-circle">
                            <?php } ?>
                            <?php if ($session['session']['user_role'] == 3) { ?>
                                <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/patient-male-bg-white.png" alt="" class="avatar-md rounded-circle">
                            <?php } ?>
                            <?php 
                                if ($session['session']['user_role'] == 4) { ?>
                                <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/admin-bg-white.png" alt="" class="avatar-md rounded-circle">
                            <?php } ?>
                        </div>
                        <div class="mt-3">
                            <h4 class="font-size-16 mb-1"><?= $session['user_details']->fullname ?></h4>
                            <span class="text-muted"><i class="ri-record-circle-line align-middle font-size-14 text-success"></i> Online</span>
                        </div>
                    </div>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title">Menu</li>

                            <?=$mymodules?>

                        


                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>