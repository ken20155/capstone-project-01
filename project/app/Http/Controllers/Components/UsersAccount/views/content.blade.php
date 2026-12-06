<div class="row" id="div_laravel_datatable">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <button type="button" class="btn btn-sm btn-primary" id="addNewAccount">Add New</button>
                    <button type="button" class="btn btn-sm btn-info" id="refrest-datatable">Refresh</button>
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    {{-- <div > --}}
                        {{-- <table class="table table-bordered" id="datatable">
                            <thead>
                                <tr>
                                    <th>User ID</th>
                                    <th>Full Name</th>
                                    <th>User Type</th>
                                    <th>Email</th>
                                    <th>Contact No.</th>
                                    <th>Account Status</th>
                                    <th>Last Login</th>
                                    <th>Password Reset</th>
                                    <th>Account Approval</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>USR-0001</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>Patient</td>
                                    <td>juan@gmail.com</td>
                                    <td>09171234567</td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td>Jun 07, 2026 09:30 AM</td>
                                    <td>No</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>USR-0002</td>
                                    <td>Dr. Maria Santos</td>
                                    <td>Doctor</td>
                                    <td>maria.santos@clinic.com</td>
                                    <td>09181234567</td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td>Jun 07, 2026 08:45 AM</td>
                                    <td>No</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Edit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>USR-0003</td>
                                    <td>Pedro Ramos</td>
                                    <td>Patient</td>
                                    <td>pedro@gmail.com</td>
                                    <td>09192345678</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>-</td>
                                    <td>No</td>
                                    <td><span class="badge bg-warning">For Approval</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success">Approve</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>USR-0004</td>
                                    <td>Dr. Ana Lopez</td>
                                    <td>Doctor</td>
                                    <td>ana.lopez@clinic.com</td>
                                    <td>09193456789</td>
                                    <td><span class="badge bg-danger">Inactive</span></td>
                                    <td>May 30, 2026 03:15 PM</td>
                                    <td>Yes</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info">Reset Password</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table> --}}
                        <table class="table table-bordered dt-responsive nowrap" id="laravel_datatable"></table>
                    {{-- </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>





<!-- Modal -->
<form action="" method="post" id="submit-form">
  <div class="modal fade" id="modal-view" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="staticBackdropLabel"><?= $title ?> - <span id="action-text"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal-body">

        </div>
        <div class="modal-footer">
          <div id="footer-custom"></div>
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</form>

