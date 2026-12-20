<style>
.referral-main{margin-left:0;padding:100px 25px 35px;min-height:100vh;width:100%;background:#f4f7fa}
.referral-card{background:#fff;border:1px solid #e9edf2;border-radius:10px;padding:22px;box-shadow:0 2px 8px rgba(30,45,70,.035)}
.referral-main .table thead th{background:#f8fafc;color:#64748b;font-size:12px;font-weight:600;padding:14px;white-space:nowrap}
.referral-main .table tbody td{font-size:13px;padding:14px;vertical-align:middle}
.referral-patient-name{font-weight:600;color:#263248}.referral-subtitle{color:#8993a4;font-size:12px}.referral-search{max-width:350px}
.referral-modal label{font-size:12px;font-weight:600;color:#526078;margin-bottom:6px}.referral-modal .form-control,.referral-modal .form-select{font-size:13px}
.referral-context{background:#f8fafc;border:1px solid #e9edf2;border-radius:8px;padding:12px;font-size:12px;color:#526078}
@media(max-width:576px){.referral-main{padding:90px 12px 25px}}
</style>

<main class="referral-main">
 <div class="container-fluid px-4"><div class="referral-card">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
   <div><h6 class="fw-bold mb-1">Referral Management</h6><small class="text-muted">Create and manage referrals from your completed consultations</small></div>
   <div class="d-flex flex-wrap gap-2">
    <div class="referral-search"><div class="input-group"><span class="input-group-text bg-white"><i class="mdi mdi-magnify"></i></span><input type="text" id="referral-search" class="form-control" placeholder="Search referrals..."></div></div>
    <button type="button" class="btn btn-primary" id="create-referral"><i class="mdi mdi-plus me-1"></i>Create Referral</button>
   </div>
  </div>
  <div class="alert alert-info small"><i class="mdi mdi-information-outline me-1"></i>Only completed consultations assigned to your doctor account are eligible for referral.</div>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0" id="referral-table">
   <thead><tr><th>PATIENT</th><th>APPOINTMENT NO.</th><th>REFERRED TO</th><th>REASON</th><th>REFERRAL DATE</th><th>CREATED BY</th><th class="text-center">ACTIONS</th></tr></thead><tbody>
   <?php if (!empty($referrals)): foreach ($referrals as $r): $patientName = trim($r->first_name . ' ' . ($r->middle_name ?? '') . ' ' . $r->last_name); ?>
    <tr class="referral-row">
     <td><div class="referral-patient-name"><?= htmlspecialchars($patientName, ENT_QUOTES, 'UTF-8') ?></div><div class="referral-subtitle">Patient ID: #<?= (int) $r->child_id ?></div></td>
     <td><?= htmlspecialchars($r->appointment_number, ENT_QUOTES, 'UTF-8') ?></td>
     <td><?= htmlspecialchars($r->referred_to, ENT_QUOTES, 'UTF-8') ?></td>
     <td><?= htmlspecialchars(mb_strimwidth($r->reason, 0, 85, '...'), ENT_QUOTES, 'UTF-8') ?></td>
     <td><?= date('M d, Y h:i A', strtotime($r->referral_date)) ?></td>
     <td><div class="referral-patient-name"><?= htmlspecialchars($r->doctor_name ?: 'Doctor', ENT_QUOTES, 'UTF-8') ?></div><div class="referral-subtitle">Doctor ID: #<?= (int) $r->doctor_id ?></div></td>
     <td class="text-center"><div class="d-flex justify-content-center gap-1">
      <button type="button" class="btn btn-sm btn-outline-success btn-print-referral" data-referral-id="<?= (int) $r->referral_id ?>" title="Print"><i class="mdi mdi-printer"></i></button>
      <button type="button" class="btn btn-sm btn-outline-secondary btn-view-referral" data-referral-id="<?= (int) $r->referral_id ?>" title="View"><i class="mdi mdi-eye-outline"></i></button>
      <button type="button" class="btn btn-sm btn-outline-primary btn-edit-referral" data-referral-id="<?= (int) $r->referral_id ?>" title="Edit"><i class="mdi mdi-pencil-outline"></i></button>
      <button type="button" class="btn btn-sm btn-outline-danger btn-delete-referral" data-referral-id="<?= (int) $r->referral_id ?>" title="Delete"><i class="mdi mdi-delete-outline"></i></button>
     </div></td>
    </tr>
   <?php endforeach; else: ?>
    <tr><td colspan="7" class="text-center py-5"><i class="mdi mdi-file-document-outline text-muted" style="font-size:40px"></i><h6 class="mt-2 mb-1">No referrals yet</h6><p class="text-muted small mb-0">Referrals you create will appear here.</p></td></tr>
   <?php endif; ?>
   </tbody></table></div>
  <div class="text-muted small mt-3">Total Referrals: <strong><?= count($referrals ?? []) ?></strong></div>
 </div></div>
</main>

<div class="modal fade" id="referral-modal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content border-0 shadow referral-modal">
 <div class="modal-header"><div><h5 class="modal-title fw-bold" id="referral-modal-title">Create Referral</h5><small class="text-muted">Referral details</small></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
 <form id="referral-form"><div class="modal-body">
  <input type="hidden" id="referral-id">
  <div class="mb-3"><label for="referral-consultation">Completed Consultation <span class="text-danger">*</span></label>
   <select class="form-select" id="referral-consultation" required><option value="">Select completed consultation</option>
    <?php foreach (($eligibleConsultations ?? []) as $c): $name = trim($c->first_name . ' ' . ($c->middle_name ?? '') . ' ' . $c->last_name); ?>
     <option value="<?= (int) $c->consultation_id ?>"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($c->appointment_number, ENT_QUOTES, 'UTF-8') ?> — <?= date('M d, Y', strtotime($c->consultation_date)) ?></option>
    <?php endforeach; ?>
   </select><div class="form-text">Only completed consultations assigned to you are listed.</div>
  </div>
  <div class="referral-context mb-3" id="referral-patient-context">Select a completed consultation to create a referral.</div>
  <div class="mb-3"><label for="referred-to">Referred To <span class="text-danger">*</span></label><input type="text" class="form-control" id="referred-to" maxlength="255" placeholder="Specialist, department, or healthcare facility" required></div>
  <div class="mb-3"><label for="referral-reason">Reason for Referral <span class="text-danger">*</span></label><textarea class="form-control" id="referral-reason" rows="4" placeholder="Explain the clinical reason for referral..." required></textarea></div>
  <div class="mb-3"><label for="referral-date">Referral Date and Time <span class="text-danger">*</span></label><input type="datetime-local" class="form-control" id="referral-date" required></div>
  <div><label for="referral-remarks">Additional Remarks</label><textarea class="form-control" id="referral-remarks" rows="3" placeholder="Optional notes or instructions"></textarea></div>
 </div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" id="save-referral"><i class="mdi mdi-content-save-outline me-1"></i>Save Referral</button></div></form>
</div></div></div>
