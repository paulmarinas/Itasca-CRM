<?php
  include_once('./includes/header.php');

  if(isset($_POST['dc_id'])) {
    $filename = '';
//print_r($_FILES);

    $q = "SELECT * FROM doc_center_categories WHERE dc_cat_id = {$_POST['dc_cat_id']}";
    $r = mysqli_query($conn,$q);
    $cat = mysqli_fetch_assoc($r);

    if(isset($_FILES['file']) && $_FILES['file']['name']!='') {
      $_FILES['file']['newname'] = $cat['dc_cat_abbrev'].'-'.$_POST['dc_section'].'-'.$_POST['dc_doc_number'].'-'.$_POST['dc_revision'].'-'.@$_POST['dc_nicename'].'.'.pathinfo($_FILES["file"]["name"])['extension'];
      //$filename = handleUploads($_FILES['file'], $_SERVER['DOCUMENT_ROOT']."/itascaplastics/uploads/doc_center/", $maxsize = 20971520, $types = array());

      $filename = handleUploads($_FILES['file'], $_SERVER['DOCUMENT_ROOT']."/uploads/doc_center/", $maxsize = 20971520, $types = array());
    }

    $slug = $_POST['dc_section']=='04' ? $_POST['dc_slug'] : '';
    $packet = $_POST['dc_section']=='04' ? $_POST['dc_packet_ids'] : '';
//print_r($_POST);
    if($_POST['dc_id']==0) {
      $q = "INSERT INTO doc_center (dc_cat_id, dc_nicename, dc_filename, dc_section, dc_doc_number, dc_revision, dc_description, dc_addedby, dc_stampdate, dc_slug, dc_packet_ids) 
        SELECT {$_POST['dc_cat_id']}, '" . mysqli_escape_string($conn,$_POST['dc_nicename']) . "', '" . mysqli_escape_string($conn,$filename) . "', '" . mysqli_escape_string($conn,$_POST['dc_section']) . "', '" . mysqli_escape_string($conn,$_POST['dc_doc_number']) . "', '" . mysqli_escape_string($conn,$_POST['dc_revision']) . "', 
          '" . mysqli_escape_string($conn,$_POST['dc_description']) . "', {$_SESSION['user']['user_id']}, NOW(), '{$slug}', '{$packet}'";
      $r = mysqli_query($conn,$q);
      $id = mysqli_insert_id($conn);
//echo $q.'<br>';
    } else {
      $fileupdate = '';
      if(isset($_FILES['file']) && $_FILES['file']['name']!='') {
        $fileupdate = "dc_filename = '" . mysqli_escape_string($conn,$filename) . "',"; 
      }
      $q = "UPDATE doc_center 
        SET 
          dc_cat_id = {$_POST['dc_cat_id']},
          dc_nicename = '" . mysqli_escape_string($conn,$_POST['dc_nicename']) . "',
          $fileupdate
          dc_section = '" . mysqli_escape_string($conn,$_POST['dc_section']) . "',
          dc_doc_number = '" . mysqli_escape_string($conn,$_POST['dc_doc_number']) . "',
          dc_revision = '" . mysqli_escape_string($conn,$_POST['dc_revision']) . "',
          dc_description = '" . mysqli_escape_string($conn,$_POST['dc_description']) . "',
          dc_slug = '" . mysqli_escape_string($conn,$slug) . "',
          dc_packet_ids = '" . mysqli_escape_string($conn,$packet) . "'
          WHERE dc_id = {$_POST['dc_id']}";
      $r = mysqli_query($conn,$q);
      $id = $_POST['dc_id'];
    }
//echo $q.'<br>';
    if(isset($_POST['old_tags']) && sizeof($_POST['old_tags'])>0) {
      foreach ($_POST['old_tags'] as $k => $v) {
        if(in_array($v, @$_POST['tags'])) {
          unset($_POST['old_tags'][$k]);
          if (($key = array_search($v, @$_POST['tags'])) !== false) {
            unset($_POST['tags'][$key]);
          }          
        }
      }
      $remove = implode(",", $_POST['old_tags']);
      if($remove != '') {
        $q = "DELETE FROM doc_center_relationship WHERE dc_rel_doc_id = $id AND dc_rel_tag_id IN ($remove)";
        $r = mysqli_query($conn,$q);
      }
    }

//echo $q.'<br>';

    if(isset($_POST['tags']) && sizeof($_POST['tags'])>0) {
      $add = implode(",", $_POST['tags']);
      foreach ($_POST['tags'] as $k => $v) {
        $q = "INSERT INTO doc_center_relationship (dc_rel_doc_id, dc_rel_tag_id, dc_rel_stampby, dc_rel_stampdate) SELECT $id, $v, '{$_SESSION['user']['user_id']}', NOW()";
        $r = mysqli_query($conn,$q);
//echo $q.'<br>';
      }
    }

    if($filename != '') {
      $q = "UPDATE doc_center SET dc_name = '$filename' WHERE dc_id = $id";
      $r = mysqli_query($conn,$q);
    }

    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}document-center/';</script>";
    } else {
echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }
  }
?>


<?php
  $cats = array();
  $q = "SELECT * FROM doc_center_categories ORDER BY dc_cat_name";
  $r = mysqli_query($conn,$q);
  while($row = mysqli_fetch_assoc($r)) {
    $cats[] = $row;
  }

  $tags = array();
  $q = "SELECT * FROM doc_center_tags ORDER BY dc_tag_name";
  $r = mysqli_query($conn,$q);
  while($row = mysqli_fetch_assoc($r)) {
    $tags[] = $row;
  }

  $filter = '';
  if(@$_GET['cats']) {
    $filter .= ' AND dc.dc_cat_id IN (';
    foreach ($_GET['cats'] as $k => $v) {
      $filter .= $v.', ';
    }
    $filter = substr($filter, 0, strlen($filter)-2).')';
  }

  if(@$_GET['sections']) {
    $filter .= ' AND dc.dc_section IN (';
    foreach ($_GET['sections'] as $k => $v) {
      $filter .= '"'.$v.'", "'.(int)$v.'", ';
    }
    $filter = substr($filter, 0, strlen($filter)-2).')';
  }

  if(@$_GET['tags']) {
    $filter .= ' AND dcr.dc_rel_tag_id IN (';
    foreach ($_GET['tags'] as $k => $v) {
      $filter .= $v.', ';
    }
    $filter = substr($filter, 0, strlen($filter)-2).')';
  }
//echo $filter;
  $q = "SELECT DISTINCT dc.*, dcc.*, GROUP_CONCAT(DISTINCT dc_tag_name
        ORDER BY dc_rel_tag_id ASC
        SEPARATOR ', ') AS tags  
    FROM doc_center dc 
    LEFT OUTER JOIN doc_center_categories dcc ON dcc.dc_cat_id = dc.dc_cat_id 
    LEFT OUTER JOIN doc_center_relationship dcr ON dcr.dc_rel_doc_id = dc.dc_id 
    LEFT OUTER JOIN doc_center_tags ON dc_tag_id = dcr.dc_rel_tag_id
    WHERE dc_deletedate IS NULL 
    $filter 
    GROUP BY dc_id
    ORDER BY dc_name";
  $r = mysqli_query($conn,$q);
//echo $q;
?>
  <div class="row">
    <div class="col-md-3">
      <div class="boxheader">Filter</div>
      <form method="GET">
        <h6 class="mt-2 text-center">Categories</h6>
        <div class="" style="columns: 2">
        <?php
          foreach ($cats as $k => $v) {
          ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="<?php 
                echo $v['dc_cat_id'];
              ?>" name="cats[]" id="cat_<?php 
                echo $v['dc_cat_id'];
              ?>" <?php 
                if (isset($_GET['cats']) && is_array($_GET['cats'])) {
                  echo @in_array($v['dc_cat_id'], @$_GET['cats'])?'checked':'';
                }
              ?>>
              <label class="form-check-label" for="cat_<?php echo $v['dc_cat_id'];?>">
                <?php echo $v['dc_cat_name'];?>
              </label>
            </div>
          <?php
          }
        ?>
      </div>

        <hr>        
        <h6 class="mt-2 text-center">Sections</h6>
        <div class="" style="columns: 4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="01" name="sections[]" id="cat_01" <?php 
            if (isset($_GET['sections']) && is_array($_GET['sections'])) {
                echo @in_array('01', @$_GET['sections'])?'checked':'';
            }
            ?>>
            <label class="form-check-label" for="cat_01" style="line-height: 1;">
              <small>Manuals & Policies (01)</small>
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="02" name="sections[]" id="cat_02" <?php 
             if (isset($_GET['sections']) && is_array($_GET['sections'])) {
              echo @in_array('02', @$_GET['sections'])?'checked':'';
             }
              ?>>
            <label class="form-check-label" for="cat_02" style="line-height: 1;">
              <small>Procedures (02)</small>
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="03" name="sections[]" id="cat_03" <?php 
             if (isset($_GET['sections']) && is_array($_GET['sections'])) {
              echo @in_array('03', @$_GET['sections'])?'checked':'';
             }
              ?>>
            <label class="form-check-label" for="cat_03" style="line-height: 1;">
              <small>Instructions & Forms (03)</small>
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="04" name="sections[]" id="cat_04" <?php 
             if (isset($_GET['sections']) && is_array($_GET['sections'])) {
              echo @in_array('04', @$_GET['sections'])?'checked':'';
             }
              ?>>
            <label class="form-check-label" for="cat_04" style="line-height: 1;">
              <small>Packets (04)</small>
            </label>
          </div>
      </div>

        <hr>        
        <h6 class="mt-2 text-center">Tags</h6>
        <div class="" style="columns: 2">
        <?php
          foreach ($tags as $k => $v) {
          ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="<?php echo $v['dc_tag_id'];?>" name="tags[]" id="tag_<?php 
                echo $v['dc_tag_id'];
              ?>" <?php
              if (isset($_GET['tags']) && is_array($_GET['tags'])) {
                  echo @in_array($v['dc_tag_id'], @$_GET['tags'])?'checked':'';
              }
              ?>>
              <label class="form-check-label" for="tag_<?php echo $v['dc_tag_id'];?>">
                <?php echo $v['dc_tag_name'];?>
              </label>
            </div>
          <?php
          }
        ?>
      </div>

        <hr>
        <a href="<?php echo $GLOBALS['base_url'];?>document-center/" class="btn btn-secondary btn-sm mr-2">Reset All</a><button type="submit" class="btn btn-primary btn-sm">Filter</button>
      </form>
    </div>


    <div class="col-md-9">
      <div class="boxheader">Documents<a class="ml-auto float-right" href="#" data-toggle="modal" data-target="#addDoc"><i class="fal fa-plus"></i></a></div>

      <table class="table table-striped tableborder table-condensed">
        <thead>
          <tr><th>File</th><th>Name</th><th>Category</th><th>Tags</th><th>Section</th><th>Doc No</th><th>Rev</th><th>Description</th><th></th></tr>
        </thead>
        <tbody>
          <?php
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
                $link = $GLOBALS['base_url'].'/uploads/doc_center/';
                $name = $row['dc_name'];
                $ms_array = array('.xls', '.csv','.doc','.docx');
                foreach ($ms_array as $v) {
                  if(strpos($row['dc_filename'], $v)>-1) {
                    $link = 'https://view.officeapps.live.com/op/view.aspx?src='.$link;
                    break;
                  }
                }
                if((int)$row['dc_section'] == 4) {
                  $link = $GLOBALS['base_url'].'packets/'.$row['dc_slug'];
                  $name = $row['dc_nicename'];
                }
                echo '<tr data-id="'.$row['dc_id'].'" data-name="'.$row['dc_nicename'].'" data-target="doc_center" data-table="doc_center">
                  <td><a href="'.$link . $row['dc_filename'] . '" target="_blank">' . $name . '</a></td>
                  <td><a href="'.$link . $row['dc_filename'] . '" target="_blank">'.$row['dc_nicename'].'</a></td>
                  <td>' . $row['dc_cat_name'] . '</td>
                  <td>'.$row['tags'].'</td>
                  <td>' . $row['dc_section'] . '</td>
                  <td>' . $row['dc_doc_number'] . '</td>
                  <td>' . $row['dc_revision'] . '</td>
                  <td>'.$row['dc_description'].'</td>
                  <td class="text-nowrap">';
                  echo '<a href="#" data-id="'.$row['dc_id'].'" class="btn-sm edit-doc" data-toggle="modal" data-target="#addDoc"><i class="fa fa-edit"></i></a>';
/*                  
                if((int)$row['dc_section'] == 4) {
                  echo '<a href="'.$link.'?edit=true" class="btn-sm"><i class="fa fa-edit"></i></a>';
                } else {
                  echo '<a href="#" data-id="'.$row['dc_id'].'" class="btn-sm edit-doc" data-toggle="modal" data-target="#addDoc"><i class="fa fa-edit"></i></a>';
                }
*/
                echo '<a href="'.$GLOBALS['base_url'].'/uploads/doc_center/' . $row['dc_filename'] . '" class="btn-sm text-white" download><i class="fa fa-download"></i></a>';
                echo '<span class="btn-sm delete" data-type="doc-center" data-id="'.$row['dc_id'].'"><i class="fa fa-trash ml-auto"></i></span>';
                echo '</td>
                </tr>';
              }
            }
          ?>
        </tbody>
      </table>
    </div>

  </div>


<div>
  <div class="modal" id="addDoc" tabindex="-1" role="dialog" aria-labelledby="addDocLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
      <div class="modal-content">
        <form action="" method="post" enctype="multipart/form-data" id="doc_form">
          <input type="hidden" name="dc_id" value="0">
          <input type="hidden" name="dc_packet_ids" value="">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">New Document</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-6">
                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <input type="file" name="file">
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="small font-weight-medium">Nice Name</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <input type="text" class="form-control w-100" name="dc_nicename" placeholder="Nice Name" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-3">
                      <label class="small font-weight-medium">Description</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <textarea class="form-control w-100" name="dc_description" placeholder="Description"></textarea>
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="small font-weight-medium">Category</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <select name="dc_cat_id" class="form-control w-100">
                        <option>Select a Category</option>
                      <?php
                        foreach ($cats as $k => $v) {
                          ?>
                            <option value="<?php echo $v['dc_cat_id'];?>"><?php echo $v['dc_cat_name'];?> (<?php echo $v['dc_cat_abbrev'];?>)</option>
                          <?php
                        }
                      ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="small font-weight-medium">Section</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <select class="form-control w-100" name="dc_section">
                        <option>Select a Section</option>
                        <option value="01">01 - Manuals & Policies</option>
                        <option value="02">02 - Procedures</option>
                        <option value="03">03 - Instructions & Forms</option>
                        <option value="04">04 - Packets</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="small font-weight-medium">Doc Number</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <input type="text" class="form-control w-100" name="dc_doc_number" placeholder="Doc Number" autocomplete="off" aria-describedby="numberSuggestions">
                      <div id="numberSuggestions" class="form-text small text-muted"></div>
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="small font-weight-medium">Revision</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <input type="text" class="form-control w-100" name="dc_revision" placeholder="Revision" autocomplete="off">
                      <div id="revisionSuggestions" class="form-text small text-muted"></div>
                    </div>
                  </div>
                </div>
                <div class="row packet-items" style="display:none;">
                  <div class="col-3">
                    <label class="small font-weight-medium">Slug</label>
                  </div>
                  <div class="col-9">
                    <div class="form-group">
                      <input type="text" class="form-control w-100" name="dc_slug" placeholder="Slug" autocomplete="off">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-6">
                Tags:
                <div style="columns: 2;">
                  <?php
                    foreach ($tags as $k => $v) {
                      ?>
                      <div class="form-check">
                        <input class="form-check-input" name="tags[]" type="checkbox" value="<?php echo $v['dc_tag_id'];?>" id="check_<?php echo $v['dc_tag_id'];?>">
                        <label class="form-check-label" for="check_<?php echo $v['dc_tag_id'];?>">
                          <?php echo $v['dc_tag_name'];?>
                        </label>
                      </div>
                      <?php
                    }
                  ?>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <div class="error-mssg text-danger" style="display: none;"></div>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary save-doc">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>



  <script>
    $(document).ready(function() {
      $("select[name=dc_section]").change(function() {
        checkDocumentNames($("select[name=dc_cat_id]").val(),$("select[name=dc_section]").val(),$("input[name=dc_doc_number]").val(),$("input[name=dc_revision]").val());
        if($("select[name=dc_section]").val() == "04") {
          $("input[name=file]").hide();
          $(".packet-items").show();
        } else {
          $("input[name=file]").show();
          $(".packet-items").hide();
        }
      })

      $("input[name=dc_doc_number], input[name=dc_revision]").blur(function() {
        checkDocumentNames($("select[name=dc_cat_id]").val(),$("select[name=dc_section]").val(),$("input[name=dc_doc_number]").val(),$("input[name=dc_revision]").val());
      })

      $("input[name=dc_nicename]").blur(function() {
        var v = $(this).val();
        var slug = v.toLowerCase().replace(/\s/g, '-');
        $("input[name=dc_slug]").val(slug);
      })

      $(".save-doc").click(function() {
        if($("input[name=dc_id]").val() > 0) {
          $("#doc_form").submit();
        } else {
          checkDocumentDuplicate($("select[name=dc_cat_id]").val(),$("select[name=dc_section]").val(),$("input[name=dc_doc_number]").val(),$("input[name=dc_revision]").val())
        }
      })


      $(".save-packet").click(function() {
        var packet = [];
        $("#doc_list").find("li").each(function() {
          packet.push($(this).attr("data-id"));
        })
//console.log(packet);
        $("#addDoc").find('input[name=dc_packet_ids]').val(JSON.stringify(packet));
      })

      $("#doc_list").sortable();

      function checkDocumentNames(category,section,number) {
        if(category == '' || section == '') {
          return;
        }

        $.ajax({
          url: base_url+"includes/ajax.php?action=get&type=documentname&id=0",
          data: {category,section,number},
          success: function(data){
            var ret = JSON.parse(data);
            $("#numberSuggestions").text("");
            $("#revisionSuggestions").text("");
            if('number' in ret) {
              $("#numberSuggestions").text("Suggested:  "+ret.number);
            }
            if('revision' in ret) {
              $("#revisionSuggestions").text("Suggested:  "+ret.revision);
            }
          }
        });        
      }


      function checkDocumentDuplicate(category,section,number,revision) {
        if(category == '' || section == '' || number == '' || revision == '') {
          $("#addDoc").find(".error-mssg").text("Please fill in all document name fields.").show();
          return;
        }

        $.ajax({
          url: base_url+"includes/ajax.php?action=checkdocumentname&id=0",
          data: {category,section,number,revision},
          success: function(data){
//console.log(data);
            if(data == 'duplicate') {              
              $("#addDoc").find(".error-mssg").text("A document with this number already exists.  Please try again.").show();
              return;
            } else {
              $("#doc_form").submit();
              $("#doc_form").reset();
              $("#addDoc").modal('hide');
            }
          }
        });        

      }



      $(".edit-doc").click(function(e) {
        e.preventDefault();
        var id = $(this).attr("data-id");

        $.ajax({
          url: base_url+"includes/ajax.php?action=get&type=document",
          data: {
            doc_id: id
          },
          type:'post',
          success: function(data){
//console.log(data);
            var d = $.parseJSON(data);
            var tags = d[0].tags.split(',');
//console.log(tags);
            $("#addDoc").find(".modal-title").html('Edit '+d[0].dc_nicename);
            $("#addDoc").find("input[name=dc_nicename]").val(d[0].dc_nicename);
            $("#addDoc").find("input[name=dc_id]").val(d[0].dc_id);
            $("#addDoc").find("input[name=dc_packet_ids]").val(d[0].dc_packet_ids);
            $("#addDoc").find("textarea[name=dc_description]").val(d[0].dc_description);
            $("#addDoc").find("select[name=dc_cat_id]").val(d[0].dc_cat_id);
            $("#addDoc").find("select[name=dc_section]").val(d[0].dc_section.padStart(2,'0'));
            $("#addDoc").find("input[name=dc_doc_number]").val(d[0].dc_doc_number);
            $("#addDoc").find("input[name=dc_revision]").val(d[0].dc_revision);
            $("#addDoc").find("input[name=dc_slug]").val(d[0].dc_slug);

            if(parseInt(d[0].dc_section) == 4) {
              $("#addDoc").find("input[name=file]").hide();
              $("#addDoc").find(".packet-items").show();
            } else {
              $("#addDoc").find("input[name=file]").show();
              $("#addDoc").find(".packet-items").hide();
            }

            for (var i = tags.length - 1; i >= 0; i--) {
              $("#addDoc").find("#check_"+tags[i]).prop("checked",true);
              $("#doc_form").append('<input type="hidden" name="old_tags[]" class="old-tags" value="'+tags[i]+'">');
            }
            $(".modal-footer").prepend('<a href="#" class="mr-auto text-danger doc_delete" data-id="'+d[0].dc_id+'">Delete Document</a>');
            $("#addDoc").modal('show');
          }
        });

      })

    })
  </script>
  <style>
    .modal.show:nth-of-type(even) {
        z-index: 1052 !important;
    }
    .modal-backdrop.show:nth-of-type(even) {
        z-index: 1051 !important;
    }
  </style>

<?php
  include_once('./includes/footer.php');
?>



