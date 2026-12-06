                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Total Patients</p>
                                                <h4 class="mb-2">1,452</h4>
                                                {{-- <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-line me-1 align-middle"></i></span><a href="all-patients">View All Patient</a></p> --}}
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-primary rounded-3">
                                                    <i class="ri-user-add-line font-size-24"></i> 
                                                </span>
                                            </div>
                                        </div>                                            
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Total Appointment</p>
                                                <h4 class="mb-2">938</h4>
                                                {{-- <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-line me-1 align-middle"></i></span><a href="all-patients">View All Patient</a></p> --}}
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-success rounded-3">
                                                    <i class="mdi mdi-calendar-check font-size-24"></i>  
                                                </span>
                                            </div>
                                        </div>                                              
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Pending Bookings</p>
                                                <h4 class="mb-2">8,246</h4>
                                                {{-- <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-line me-1 align-middle"></i></span></p> --}}
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-primary rounded-3">
                                                    <i class="mdi mdi-calendar-clock font-size-24"></i>  
                                                </span>
                                            </div>
                                        </div>                                              
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Total Revenue</p>
                                                <h4 class="mb-2">29,670</h4>
                                                {{-- <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-line me-1 align-middle"></i></span></p> --}}
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-success rounded-3">
                                                    <i class="mdi mdi-currency-php font-size-24"></i>  
                                                </span>
                                            </div>
                                        </div>                                              
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                        </div><!-- end row -->

                        <div class="row">
                            <div class="col-xl-6">
    
                                <div class="card">
                                    <div class="card-body pb-0">
                                        <div class="float-end d-none d-md-inline-block">
                                            <div class="dropdown card-header-dropdown">
                                               
                                            </div>
                                        </div>
                                        <h4 class="card-title mb-4">Appointment Statistic</h4>

                                        <div class="text-center pt-3">
                                            <div class="row">
                                                <div class="col-6 mb-3 mb-sm-0">
                                                    <div class="d-inline-flex">
                                                        <h5 class="me-2"><i class="mdi mdi-check-bold text-success"></i> 25,117</h5>
                                                    </div>
                                                    <p class="text-muted text-truncate mb-0">Completed</p>
                                                </div><!-- end col -->
                                                <div class="col-6 mb-3 mb-sm-0">
                                                    <div class="d-inline-flex">
                                                        <h5 class="me-2"><i class="mdi mdi-close text-danger"></i>34,856</h5>
                                                    </div>
                                                    <p class="text-muted text-truncate mb-0">Cancelled</p>
                                                </div><!-- end col -->
                                            </div><!-- end row -->
                                        </div>
                                    </div>
                                    <div class="card-body py-0 px-2">
                                        <div id="area_chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div><!-- end card -->
                            </div>
                            <!-- end col -->
                            <div class="col-xl-6">
                                <div class="card">
                                    <div class="card-body pb-0">
                                        <div class="float-end d-none d-md-inline-block">
                                            <select class="form-select form-select-sm" aria-label="Default select example">
                                                <option value="1" selected>Jan</option>
                                                <option value="2">Feb</option>
                                                <option value="3">Mar</option>
                                                <option value="4">Apr</option>
                                                <option value="5">May</option>
                                                <option value="6">Jun</option>
                                                <option value="7">Jul</option>
                                                <option value="8">Aug</option>
                                                <option value="9">Sep</option>
                                                <option value="10">Oct</option>
                                                <option value="11">Nov</option>
                                                <option value="12">Dec</option>
                                            </select>
                                        </div>
                                        <div class="float-end d-none d-md-inline-block">
                                            <select class="form-select form-select-sm" aria-label="Default select example">
                                                <option value="1" selected>2026</option>
                                                <option value="2">2025</option>
                                                <option value="3">2024</option>
                                            </select>
                                        </div>
                                        <h4 class="card-title mb-4">Revenue</h4>

                                        <div class="text-center pt-3">
                                            <div class="row">
                                                <div class="col-6 mb-3 mb-sm-0">
                                                    <div>
                                                        <h5><i class="mdi mdi-currency-php"></i> 44,960</h5> 
                                                        <p class="text-muted text-truncate mb-0">Last Year</p>
                                                    </div>
                                                </div><!-- end col -->
                                                <div class="col-6">
                                                    <div>
                                                        <h5><i class="mdi mdi-currency-php"></i> 29,142</h5>
                                                        <p class="text-muted text-truncate mb-0">Current Year</p>
                                                    </div>
                                                </div><!-- end col -->
                                            </div><!-- end row -->
                                        </div>
                                    </div>
                                    <div class="card-body py-0 px-2">
                                        <div id="column_line_chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div><!-- end card -->
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
    
                        <div class="row">
                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-body">
                                       
    
                                       <h4 class="card-title mb-4">New / Pending Bookings</h4>

                                        <div class="table-responsive">
                                            <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Patient Name</th>
                                                        <th>Service</th>
                                                        <th>Status</th>
                                                        <th>Appointment Date</th>
                                                        <th>Time</th>
                                                        <th>Doctor</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><h6 class="mb-0">John Dela Cruz</h6></td>
                                                        <td>General Checkup</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-warning align-middle me-2"></i>
                                                                Pending
                                                            </div>
                                                        </td>
                                                        <td>08 Jun, 2026</td>
                                                        <td>09:00 AM</td>
                                                        <td>Dr. Maria Santos</td>
                                                    </tr>

                                                    <tr>
                                                        <td><h6 class="mb-0">Jane Villanueva</h6></td>
                                                        <td>Laboratory Test</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-success align-middle me-2"></i>
                                                                Confirmed
                                                            </div>
                                                        </td>
                                                        <td>08 Jun, 2026</td>
                                                        <td>10:30 AM</td>
                                                        <td>Dr. Carlo Reyes</td>
                                                    </tr>

                                                    <tr>
                                                        <td><h6 class="mb-0">Michael Tan</h6></td>
                                                        <td>Dental Consultation</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-warning align-middle me-2"></i>
                                                                Pending
                                                            </div>
                                                        </td>
                                                        <td>09 Jun, 2026</td>
                                                        <td>01:00 PM</td>
                                                        <td>Dr. Anna Cruz</td>
                                                    </tr>

                                                    <tr>
                                                        <td><h6 class="mb-0">Sarah Lim</h6></td>
                                                        <td>Pediatric Checkup</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-info align-middle me-2"></i>
                                                                Rescheduled
                                                            </div>
                                                        </td>
                                                        <td>10 Jun, 2026</td>
                                                        <td>11:00 AM</td>
                                                        <td>Dr. Mark Flores</td>
                                                    </tr>

                                                    <tr>
                                                        <td><h6 class="mb-0">Robert Garcia</h6></td>
                                                        <td>Vaccination</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-success align-middle me-2"></i>
                                                                Confirmed
                                                            </div>
                                                        </td>
                                                        <td>10 Jun, 2026</td>
                                                        <td>03:30 PM</td>
                                                        <td>Nurse Angela</td>
                                                    </tr>
                                                    <tr>
                                                        <td><h6 class="mb-0">John Dela Cruz</h6></td>
                                                        <td>General Checkup</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-warning align-middle me-2"></i>
                                                                Pending
                                                            </div>
                                                        </td>
                                                        <td>08 Jun, 2026</td>
                                                        <td>09:00 AM</td>
                                                        <td>Dr. Maria Santos</td>
                                                    </tr>

                                                    <tr>
                                                        <td><h6 class="mb-0">Jane Villanueva</h6></td>
                                                        <td>Laboratory Test</td>
                                                        <td>
                                                            <div class="font-size-13">
                                                                <i class="ri-checkbox-blank-circle-fill font-size-10 text-success align-middle me-2"></i>
                                                                Confirmed
                                                            </div>
                                                        </td>
                                                        <td>08 Jun, 2026</td>
                                                        <td>10:30 AM</td>
                                                        <td>Dr. Carlo Reyes</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div><!-- end card -->
                                </div><!-- end card -->
                            </div>
                            <!-- end col -->
                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Top 3 Most Availed Services</h4>
                                        
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="text-center mt-4">
                                                    <h5>3,475</h5>
                                                    <p class="mb-2 text-truncate">General Checkup</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-4">
                                                <div class="text-center mt-4">
                                                    <h5>458</h5>
                                                    <p class="mb-2 text-truncate">Laboratory Test</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-4">
                                                <div class="text-center mt-4">
                                                    <h5>9,062</h5>
                                                    <p class="mb-2 text-truncate">Dental Consultation</p>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                        </div>
                                        <!-- end row -->

                                        <div class="mt-4">
                                            <div id="donut-chart" class="apex-charts"></div>
                                        </div>
                                    </div>
                                </div><!-- end card -->
                            </div><!-- end col -->
                        </div>
                        <!-- end row -->