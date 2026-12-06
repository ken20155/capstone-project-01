<form class="form-horizontal login-form mt-3" id="login-form">

    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" type="text" name="username" required="" placeholder="Username">
        </div>
    </div>

    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" type="password" name="password" required="" placeholder="Password">
        </div>
    </div>

    <div class="form-group mb-3 row">
        <div class="col-12">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="customCheck1">
                <label class="form-label ms-1" for="customCheck1">Remember me</label>
            </div>
        </div>
    </div>

    <div class="form-group mb-3 text-center row mt-3 pt-1">
        <div class="col-12">
            <button class="btn btn-info w-100 waves-effect waves-light" id="btn-login" type="submit">Log In</button>
        </div>
    </div>

    <div class="form-group mb-0 row mt-2">
        <div class="col-sm-7 mt-3">
            <a href="forgot-password" class="text-muted"><i class="mdi mdi-lock"></i> Forgot your password?</a>
        </div>
        <div class="col-sm-5 mt-3">
            <a href="sign-up" class="text-muted"><i class="mdi mdi-account-circle"></i> Create an account</a>
        </div>
    </div>
</form>