<form class="form-horizontal login-form mt-3" id="verify-phone-number-form">


    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" type="text" name="phone_number" value="<?= $phone_number ?>" readonly>
        </div>
    </div>
    
    <div class="form-group mb-3 row">
        <div class="col-12">
            <input class="form-control" type="text" name="otp" required="" placeholder="Enter OTP Code">
        </div>
    </div>

    {{-- <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Recipient's username" aria-label="Recipient's username" aria-describedby="button-addon2">
        <button class="btn btn-outline-secondary" type="button" id="button-addon2">Resend</button>
    </div> --}}


    <div class="form-group mb-3 text-center row mt-3 pt-1">
        <div class="col-12">
            <button class="btn btn-info w-100 waves-effect waves-light" id="btn-login" type="submit">Confirm</button>
        </div>
    </div>

</form>