<form class="form-horizontal mt-3" action="#" id="register-form">

    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="first_name" type="text" required="" placeholder="First Name">
        </div>
        {{-- <div class="col-4">
            <input class="form-control" name="middle_name" type="text" required="" placeholder="Middle Name">
        </div>
        <div class="col-4">
            <input class="form-control" name="last_name" type="text" required="" placeholder="Last Name">
        </div> --}}
    </div>
    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="middle_name" type="text" placeholder="Middle Name (Optional)">
        </div>
    </div>
    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="last_name" type="text" required="" placeholder="Last Name">
        </div>
    </div>
    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="phone_number" type="text" placeholder="Contact Number">
        </div>
    </div>
    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="email" type="email" placeholder="Email (Optional)">
        </div>
    </div>

    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="username" type="text" required="" placeholder="Username">
        </div>
    </div>

    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" name="password" type="password" required="" placeholder="Password">
        </div>
    </div>

    <div class="form-group mb-3 row">
        <div class="col-12">
            <div class="custom-control custom-checkbox"  data-bs-toggle="modal" data-bs-target=".bs-example-modal-center">
                <input type="checkbox" class="custom-control-input" id="customCheck1" required>
                <label class="form-label ms-1 fw-normal" for="customCheck1">I accept <a href="#" class="text-muted">Terms and Conditions</a></label>
            </div>
        </div>
    </div>

    <div class="form-group text-center row mt-3 pt-1">
        <div class="col-12">
            <button class="btn btn-info w-100 waves-effect waves-light" id="btn-register" type="submit">Register</button>
        </div>
    </div>

    <div class="form-group mt-2 mb-0 row">
        <div class="col-12 mt-3 text-center">
            <a href="sign-in" class="text-muted">Already have account?</a>
        </div>
    </div>
</form>

<div class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terms and Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                By creating an account, you agree to provide accurate information, keep your account credentials secure, and use our services responsibly. You agree to comply with our policies and applicable laws. We reserve the right to suspend or terminate accounts that violate these terms
            </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->