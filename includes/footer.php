    <?php
      $ct = count_documents($page,$id,$conn);
    ?>
    <a class="doc-center" data-toggle="modal" data-target="#globalDocCenter">
      <div class="doc-badge"><?php echo $ct;?></div>
      <i class="fal fa-folder"></i>
    </a>

<div>
    <div class="modal" id="globalDocCenter" tabindex="-1" role="dialog" aria-labelledby="globalDocCenterLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="globalDocCenterLabel">Documents & Procedures</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <a href="#" data-toggle="modal" data-target="#addEditProcedure">Add New</a>
            <table class="table table-bordered table-striped procedures">
              <tr><th>Name</th><th>Location</th><th>Description</th><th>Sort</th><th>Actions</th></tr>
              <?php echo get_documents($page,$id,$conn); ?>
            </table>


          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
          </div>
        </div>
      </div>
    </div>
</div>

<style>
/*
.modal:last-of-type {
    z-index: 1052 !important;
}
.modal-backdrop.show:last-of-type {
    z-index: 1051 !important;
}
*/
</style>
<div>
    <div class="modal" id="addEditProcedure" tabindex="-1" role="dialog" aria-labelledby="addEditProcedureLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <form method="POST" action="">
            <input type="hidden" name="proc_id" value="">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Procedures</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="input-group my-3">
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="customRadioInline1" name="proc_type" class="custom-control-input" value="link" checked>
                  <label class="custom-control-label" for="customRadioInline1">Link</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                  <input type="radio" id="customRadioInline2" name="proc_type" class="custom-control-input" value="doc">
                  <label class="custom-control-label" for="customRadioInline2">Document</label>
                </div>                
              </div>
              <div class="input-group my-3 proc_link">
                <input type="text" name="proc_name" class="form-control" placeholder="Name" autocomplete="off">
              </div>
              <div class="input-group my-3 proc_link">
                <input type="text" name="proc_url" class="form-control" placeholder="URL" autocomplete="off">
              </div>
              <div class="input-group my-3 bg-light py-2 proc_doc" style="display: none;">
                <div class="row align-items-center">
                  <div class="col">Filter</div>
                  <div class="col">
                    <select name="cat" class="custom-select doc_cat_filter w-auto" multiple>
                      <?php
                        $q = "SELECT * FROM doc_center_categories ORDER BY dc_cat_name";
                        $r = mysqli_query($conn,$q);

                        if(mysqli_num_rows($r)>0) {
                          while($row = mysqli_fetch_assoc($r)) {
                          ?>
                            <option value="<?php echo $row['dc_cat_id'];?>" class="small"><?php echo $row['dc_cat_name'];?></option>
                          <?php
                          }
                        }
                      ?>
                    </select>

                  </div>
                </div>
              </div>
              <div class="input-group my-3 proc_doc" style="display: none;">
                <select class="form-control doc_list" name="dc_id">
                  <option value="">Documents...</option>
                  <?php
                    $q = "SELECT * FROM doc_center WHERE dc_deletedate IS NULL ORDER BY dc_cat_id, dc_section, dc_doc_number";
                    $r = mysqli_query($conn,$q);

                    if(mysqli_num_rows($r)>0) {
                      while($row = mysqli_fetch_assoc($r)) {
                      ?>
                        <option value="<?php echo $row['dc_id'];?>" data-cat="<?php echo $row['dc_cat_id'];?>"><?php echo $row['dc_filename'];?></option>
                      <?php
                      }
                    }
                  ?>
                </select>
              </div>
              <div class="input-group my-3">
                <textarea name="proc_description" class="form-control" placeholder="Description" style="height:300px;"></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger mr-auto delete-proc" data-id="">Delete</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>

  </div> <!-- .container -->
    <script src="<?=$GLOBALS['base_url'];?>js/dropzone-5.5.js"></script>
    <script src="<?=$GLOBALS['base_url'];?>js/fancybox/jquery.fancybox.pack.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/pickr.min.js"></script>
    
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js" integrity="sha384-uefMccjFJAIv6A+rW+L4AHf99KvxDjWSu1z9VI8SKNVmz4sk7buKt/6v9KI65qnm" crossorigin="anonymous"></script>
    <script src="<?=$GLOBALS['base_url'];?>js/jquery.tablesorter.min.js"></script>
    <script src="<?=$GLOBALS['base_url'];?>js/scripts.js?v=6424"></script>

  </body>
</html>