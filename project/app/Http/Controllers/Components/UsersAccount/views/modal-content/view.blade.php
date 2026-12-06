<input type="hidden" class="form-control" id="validationDefault01" name = "action" value = "<?= $data ? 'edit' : 'add' ?>">
<input type="hidden" class="form-control" id="validationDefault01" name = "user_id" value = "<?= $data ? $data->user_id : '' ?>">

<div class="row">
  <div class="col-md-4">
    <label for="validationDefault01" class="form-label">First name</label>
    <input type="text" class="form-control" id="validationDefault01" name = "first_name" value = "<?= $data ? $data->first_name : '' ?>" required>
  </div>
  <div class="col-md-4">
    <label for="validationDefault02" class="form-label">Middle name</label>
    <input type="text" class="form-control" id="validationDefault02" name = "middle_name" value = "<?= $data ? $data->middle_name : '' ?>">
  </div>
  <div class="col-md-4">
    <label for="validationDefault02" class="form-label">Last name</label>
    <input type="text" class="form-control" id="validationDefault02" name = "last_name" value = "<?= $data ? $data->last_name : '' ?>" required>
  </div>
</div>
<div class="row">
  <div class="col-md-4">
    <label for="validationDefault01" class="form-label">Position</label>
    <input type="text" class="form-control" id="validationDefault01" name = "position" value = "<?= $data ? $data->position : '' ?>" required>
  </div>
  <div class="col-md-4">
    <label for="validationDefault01" class="form-label">Specialization</label>
    <input type="text" class="form-control" id="validationDefault01" name = "specialization" value = "<?= $data ? $data->specialization : '' ?>" required>
  </div>
  <div class="col-md-4">
    <label for="validationDefault01" class="form-label">Credentials</label>
    <input type="text" class="form-control" id="validationDefault01" name = "credentials" value = "<?= $data ? $data->credentials : '' ?>" required>
  </div>
  <div class="col-md-6">
    <label for="validationDefault02" class="form-label">Contact Number</label>
    <input type="text" class="form-control" id="validationDefault02" name = "phone_number" value = "<?= $data ? $data->phone_number : '' ?>" required>
  </div>
  <div class="col-md-6">
    <label for="validationDefault02" class="form-label">Gender</label>
    <select class="form-select" id="validationCustom03" name = "gender" required>
        <option value="Male" <?= $data && $data->gender == 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $data && $data->gender == 'Female' ? 'selected' : '' ?>>Female</option>
    </select>
  </div>
  <div class="col-md-6">
    <label for="validationDefault02" class="form-label">Email</label>
    <input type="text" class="form-control" id="validationDefault02" name = "email" value = "<?= $data ? $data->email : '' ?>" required>
  </div>
  <div class="col-md-6">
    <label for="validationDefault02" class="form-label">User Role</label>
    <select class="form-select" id="validationCustom03" name = "user_role" required>
        <option value="1" <?= $data && $data->user_role == 1 ? 'selected' : '' ?>>Admin</option>
        <option value="2" <?= $data && $data->user_role == 2 ? 'selected' : '' ?>>Doctor</option>
        <option value="4" <?= $data && $data->user_role == 4 ? 'selected' : '' ?>>Staff</option>
        <option value="3" <?= $data && $data->user_role == 3 ? 'selected' : '' ?>>Parent / Guardian</option>
        <option value="5" <?= $data && $data->user_role == 5 ? 'selected' : '' ?>>TV Live Monitor</option>
    </select>
  </div>
</div>
<div class="row">
    <div class="col-md-6">
        <label for="validationDefault01" class="form-label">Username</label>
        <input type="text" class="form-control" id="validationDefault01" name = "username" value = "<?= $data ? $data->username : '' ?>" required> 
      </div>
      <div class="col-md-6">
        <label for="validationDefault01" class="form-label">Password <?= $data ? "<i style='font-size:13px'>(Please leave the blank if you don't change)</i>" : '' ?></label>
        <input type="text" class="form-control" id="validationDefault01" name = "password" value = "" <?= $data ? '' : 'required' ?>>
      </div>
</div>