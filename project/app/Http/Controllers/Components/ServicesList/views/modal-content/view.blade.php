<input type="hidden" class="form-control" id="validationDefault01" name = "action" value = "<?= $data ? 'edit' : 'add' ?>">
<input type="hidden" class="form-control" id="validationDefault01" name = "services_id" value = "<?= $data ? $data->services_id : '' ?>">

<div class="row">
  <div class="col-md-4">
    <label for="validationDefault01" class="form-label">Service Name</label>
    <input type="text" class="form-control" id="validationDefault01" name = "service_name" value = "<?= $data ? $data->service_name : '' ?>" required>
  </div>
  <div class="col-md-4">
    <label for="validationDefault02" class="form-label">Category</label>
    <select class="form-select" id="validationCustom03" name = "category" required>
        <option value="LABORATORY" <?= $data && $data->category == 'LABORATORY' ? 'selected' : '' ?>>LABORATORY</option>
        <option value="X-RAY" <?= $data && $data->category == 'X-RAY' ? 'selected' : '' ?>>X-RAY</option>
        <option value="OTHER SERVICES" <?= $data && $data->category == 'OTHER SERVICE' ? 'selected' : '' ?>>OTHER SERVICE</option>
    </select>
  </div>
  <div class="col-md-4">
    <label for="validationDefault02" class="form-label">Rate</label>
    <input type="number" class="form-control" id="validationDefault02" name = "rate" value = "<?= $data ? $data->rate : '' ?>" step="any" required>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <label for="validationDefault01" class="form-label">Description</label>
    <input type="text" class="form-control" id="validationDefault01" name = "description" value = "<?= $data ? $data->description : '' ?>" required>
  </div>
  <div class="col-md-6">
    <label for="validationDefault01" class="form-label">Remarks</label>
    <input type="text" class="form-control" id="validationDefault01" name = "remarks" value = "<?= $data ? $data->remarks : '' ?>" required>
  </div>
</div>