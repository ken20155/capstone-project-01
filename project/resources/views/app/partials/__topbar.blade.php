            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box">
                            <a href="#" class="logo logo-dark" style="line-height: 100px !important;">
                                <span class="logo-sm">
                                    <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/LOGO_ROA.png" alt="logo-sm" height="50">
                                </span>
                                <span class="logo-lg">
                                    <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/ROA Medical Clinic CheckUp Logo.png" alt="logo-dark" height="80">
                                </span>
                            </a>

                            <a href="#" class="logo logo-light" style="line-height: 100px !important;">
                                <span class="logo-sm">
                                    <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/LOGO_ROA.png" alt="logo-sm-light" height="50">
                                </span>
                                <span class="logo-lg">
                                    <img src="<?=BASEURL?>public/plugins/assets/images/users/icon/ROA Medical Clinic CheckUp Logo.png" alt="logo-light" height="80">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn" style="height: 100px !important">
                            <i class="ri-menu-2-line align-middle"></i>
                        </button>

                     

                    </div>

                    <div class="d-flex">

                    

                       

                       

                        <div class="dropdown d-none d-lg-inline-block ms-1">
                            <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                                <i class="ri-fullscreen-line"></i>
                            </button>
                        </div>

                   

                        <div class="dropdown d-inline-block user-dropdown">
                            <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <?php 
                                    if ($session['session']['user_role'] == 1) { ?>
                                    <img class="rounded-circle header-profile-user" src="<?=BASEURL?>public/plugins/assets/images/users/icon/admin-bg-white.png" alt="" class="avatar-md rounded-circle">
                                <?php } ?>
                                <?php if ($session['session']['user_role'] == 2) { ?>
                                    <img class="rounded-circle header-profile-user" src="<?=BASEURL?>public/plugins/assets/images/users/icon/doctor-female-bg-white.png" alt="" class="avatar-md rounded-circle">
                                <?php } ?>
                                <?php if ($session['session']['user_role'] == 3) { ?>
                                    <img class="rounded-circle header-profile-user" src="<?=BASEURL?>public/plugins/assets/images/users/icon/patient-male-bg-white.png" alt="" class="avatar-md rounded-circle">
                                <?php } ?>
                                <?php 
                                    if ($session['session']['user_role'] == 4) { ?>
                                    <img class="rounded-circle header-profile-user" src="<?=BASEURL?>public/plugins/assets/images/users/icon/admin-bg-white.png" alt="" class="avatar-md rounded-circle">
                                <?php } ?>
                                <span class="d-none d-xl-inline-block ms-1"><?= $session['user_details']->fullname ?></span>
                                <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <a class="dropdown-item" href="#"><i class="ri-user-line align-middle me-1"></i> Profile</a>
                               
                                {{-- <a class="dropdown-item" href="#"><i class="ri-settings-2-line align-middle me-1"></i> Settings</a> --}}

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="<?= BASEURL ?>auth/run/logout"><i class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout</a>
                            </div>
                        </div>

                        {{-- <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                                <i class="ri-settings-2-line"></i>
                            </button>
                        </div> --}}
            
                    </div>
                </div>
            </header>