<input type="hidden" class="form-control" id="validationDefault01" name = "action" value = "<?= $data ? 'edit' : 'add' ?>">
<input type="hidden" class="form-control" id="validationDefault01" name = "services_id" value = "<?= $data ? $data->services_offered_id : '' ?>">

<div class="row">
  <div class="col-md-12">
    <label for="validationDefault01" class="form-label">Service Name</label>
    <input type="text" class="form-control" id="validationDefault01" name = "service_name" value = "<?= $data ? $data->service_name : '' ?>" required>
  </div>

</div>
<div class="row">
  <div class="col-md-12">
    <label for="validationDefault01" class="form-label">Description</label>
    <input type="text" class="form-control" id="validationDefault01" name = "description" value = "<?= $data ? $data->description : '' ?>" required>
  </div>

</div>