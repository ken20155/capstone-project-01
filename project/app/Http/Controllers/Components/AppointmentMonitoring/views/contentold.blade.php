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
                    <table class="table table-bordered" id="datatable">
                        <thead>
                            <tr>
                                <th>Booking No.</th>
                                <th>Patient Name</th>
                                <th>Service</th>
                                <th>Doctor</th>
                                <th>Appointment Date</th>
                                <th>Appointment Time</th>
                                <th>Appointment Status</th>
                                <th>Schedule Conflict</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>BK-2026-0001</td>
                                <td>Juan Dela Cruz</td>
                                <td>General Checkup</td>
                                <td>Dr. Santos</td>
                                <td>Jun 10, 2026</td>
                                <td>09:00 AM</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td><span class="badge bg-success">No Conflict</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0002</td>
                                <td>Maria Reyes</td>
                                <td>Dental Consultation</td>
                                <td>Dr. Garcia</td>
                                <td>Jun 10, 2026</td>
                                <td>10:00 AM</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td><span class="badge bg-success">No Conflict</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0003</td>
                                <td>Pedro Ramos</td>
                                <td>Laboratory Test</td>
                                <td>Dr. Cruz</td>
                                <td>Jun 10, 2026</td>
                                <td>10:00 AM</td>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td><span class="badge bg-danger">Conflict Detected</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0004</td>
                                <td>Ana Lopez</td>
                                <td>Pediatric Checkup</td>
                                <td>Dr. Mendoza</td>
                                <td>Jun 11, 2026</td>
                                <td>01:00 PM</td>
                                <td><span class="badge bg-info">Completed</span></td>
                                <td><span class="badge bg-success">No Conflict</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0001</td>
                                <td>Juan Dela Cruz</td>
                                <td>General Checkup</td>
                                <td>Dr. Santos</td>
                                <td>Jun 10, 2026</td>
                                <td>09:00 AM</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td><span class="badge bg-success">No Conflict</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0002</td>
                                <td>Maria Reyes</td>
                                <td>Dental Consultation</td>
                                <td>Dr. Garcia</td>
                                <td>Jun 10, 2026</td>
                                <td>10:00 AM</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td><span class="badge bg-success">No Conflict</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0003</td>
                                <td>Pedro Ramos</td>
                                <td>Laboratory Test</td>
                                <td>Dr. Cruz</td>
                                <td>Jun 10, 2026</td>
                                <td>10:00 AM</td>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td><span class="badge bg-danger">Conflict Detected</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td>BK-2026-0004</td>
                                <td>Ana Lopez</td>
                                <td>Pediatric Checkup</td>
                                <td>Dr. Mendoza</td>
                                <td>Jun 11, 2026</td>
                                <td>01:00 PM</td>
                                <td><span class="badge bg-info">Completed</span></td>
                                <td><span class="badge bg-success">No Conflict</span></td>
                                <td>Jun 07, 2026</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>





<!-- Modal -->
<form action="" method="post" id="submit-form">
  <div class="modal fade" id="modal-view" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="staticBackdropLabel"><?= $title ?> - <span id="action-text"></span></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" id="modal-body">

        </div>
        <div class="modal-footer">
          <div id="footer-custom"></div>
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</form>

