<div class="row" id="div_laravel_datatable">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <button type="button" class="btn btn-sm btn-primary" id="addNewAccount">Add New</button>
                    <button type="button" class="btn btn-sm btn-info" id="refrest-datatable">Refresh</button>
                </h4>
{{-- <div>
    <h5 class="font-size-14 mb-2">Filter By Category</h5>

    <div class="row g-2">
        <div class="col-auto">
            <div class="form-check">
                <input class="form-check-input filterby-category" type="checkbox" id="categoryLaboratory" value="LABORATORY" checked>
                <label class="form-check-label" for="categoryLaboratory">
                    Laboratory
                </label>
            </div>
        </div>

        <div class="col-auto">
            <div class="form-check">
                <input class="form-check-input filterby-category" type="checkbox" id="categoryXray" value="X-RAY" checked>
                <label class="form-check-label" for="categoryXray">
                    X-Ray
                </label>
            </div>
        </div>

        <div class="col-auto">
            <div class="form-check">
                <input class="form-check-input filterby-category" type="checkbox" id="categoryOther" value="OTHER SERVICES" checked>
                <label class="form-check-label" for="categoryOther">
                    Other Services
                </label>
            </div>
        </div>
    </div>
</div> --}}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                  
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

