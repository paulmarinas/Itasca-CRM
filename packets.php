<?php
  $page='Packets';
  include_once('./includes/header.php');
?>


<?php
  if(isset($_POST['dc_id'])) {
    $ids = explode(",", $_POST['ids']);

    $id_string = '[';
    foreach ($ids as $v) {
      $id_string .= '"'.$v.'",';
    }
    $id_string = substr($id_string, 0, strlen($id_string)-1).']';
    $q = "UPDATE doc_center
      SET dc_packet_ids = '$id_string',
        dc_description = '".mysqli_escape_string($conn,$_POST['dc_description'])."'
      WHERE dc_id = {$_POST['dc_id']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}packets/{$_GET['packet']}';</script>";
    } else {
echo $q.'<br>';
      echo "Looks like there was an issue with the database...";
    }    
  }

  $docs = array();
  $q = "SELECT DISTINCT dc.*, dcc.*, GROUP_CONCAT(DISTINCT dc_tag_name
        ORDER BY dc_rel_tag_id ASC
        SEPARATOR ', ') AS tags, GROUP_CONCAT(DISTINCT dc_rel_tag_id
        ORDER BY dc_rel_tag_id ASC
        SEPARATOR ', ') AS tag_ids 
    FROM doc_center dc 
    LEFT OUTER JOIN doc_center_categories dcc ON dcc.dc_cat_id = dc.dc_cat_id 
    LEFT OUTER JOIN doc_center_relationship dcr ON dcr.dc_rel_doc_id = dc.dc_id 
    LEFT OUTER JOIN doc_center_tags ON dc_tag_id = dcr.dc_rel_tag_id
    WHERE dc_deletedate IS NULL 
    GROUP BY dc_id
    ORDER BY CAST(dc_section AS SIGNED), CAST(dc_doc_number AS SIGNED), CAST(dc_revision AS SIGNED)";
  $r = mysqli_query($conn,$q);
  while($row = mysqli_fetch_assoc($r)) {
    $docs[] = $row;
  }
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

  $q = "SELECT * 
    FROM doc_center 
    WHERE dc_slug = '{$_GET['packet']}'";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r) > 0) {
    while($row = mysqli_fetch_assoc($r)) {
      $packet = $row;
    }
  }
//print_r($packet);

  $packet_ids = preg_replace('/[\[\]]/', '', $packet['dc_packet_ids']);
  $packet_items = array();
  $packet_list = array();
  if($packet_ids!='') {
    $q = "SELECT DISTINCT dc.*, dcc.*, GROUP_CONCAT(DISTINCT dc_tag_name
          ORDER BY dc_rel_tag_id ASC
          SEPARATOR ', ') AS tags
      FROM doc_center dc 
      LEFT OUTER JOIN doc_center_categories dcc ON dcc.dc_cat_id = dc.dc_cat_id 
      LEFT OUTER JOIN doc_center_relationship dcr ON dcr.dc_rel_doc_id = dc.dc_id 
      LEFT OUTER JOIN doc_center_tags ON dc_tag_id = dcr.dc_rel_tag_id
      WHERE dc_id IN ($packet_ids)
      AND dc_deletedate IS NULL
      GROUP BY dc_id
      ORDER BY FIELD(dc_id, $packet_ids)";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r) > 0) {
      while($row = mysqli_fetch_assoc($r)) {
        $packet_items[] = $row;
        $packet_list[] = $row['dc_id'];
      }
    }
  }
?>

    <div class="col-md-9 mx-auto">
      <form method="POST" action="<?php echo $GLOBALS['base_url'];?>packets/<?php echo $_GET['packet'];?>" id="packet_form">
        <input type="hidden" name="dc_id" value="<?php echo $packet['dc_id'];?>">
        <input type="hidden" name="ids" value="<?php echo implode(",", $packet_list);?>">
        <div class="boxheader"><?php echo $packet['dc_nicename'];?> Packet</div>
        <div class="my-3 bg-light p-3">
          <?php
            if(@$_GET['edit']) {
            ?>
              <textarea class="form-control w-100" rows=6 name="dc_description"><?php echo $packet['dc_description'];?></textarea>
            <?php
            } else {
              echo $packet['dc_description'];
            }
          ?>            
        </div>
        <table class="table table-striped tableborder no-img-border">
          <thead>
            <tr><th>File Name</th><th>Category</th><th>Tags</th><th>Doc Name</th><th>Description</th><th></th></tr>
          </thead>
          <tbody id="doc_list">
            <?php
              foreach ($packet_items as $k => $v) {
                $link = $GLOBALS['base_url'].'/uploads/doc_center/';
                $name = $v['dc_filename'];
                $ms_array = array('.xls', '.csv','.doc','.docx');
                foreach ($ms_array as $vv) {
                  if(strpos($v['dc_filename'], $vv)>-1) {
                    $link = 'https://view.officeapps.live.com/op/view.aspx?src='.$link;
                    break;
                  }
                }
                $class = @$_GET['edit']?'':'d-none';

                echo '<tr data-id="'.$v['dc_id'].'">
                  <td><a href="'.$link . $v['dc_filename'] . '" target="_blank">' . $name . '</a></td>
                  <td>' . $v['dc_cat_name'] . '</td>
                  <td>'.$v['tags'].'</td>
                  <td>'.$v['dc_cat_abbrev'].'-'.$v['dc_section'].'-'.$v['dc_doc_number'].'-'.$v['dc_revision'].'</td>
                  <td>'.$v['dc_description'].'</td>
                  <td class="text-nowrap">
                    <a href="'.$GLOBALS['base_url'].'/uploads/doc_center/' . $v['dc_filename'] . '" class="btn-sm text-white" download><i class="fa fa-download"></i></a>
                    <span class="'.$class.'"><i class="fa fa-sort ml-auto"></i></span>
                    <span class="'.$class.' delete-doc"><i class="fa fa-trash ml-auto"></i></span>
                  </td>
                </tr>';
              }
            ?>
          </tbody>
        </table>
        <?php
          if(isset($_GET) && @$_GET['edit']) {
        ?>
            <div class="ml-auto text-right">
              <button type="button" class="btn btn-primary save-packet btn-sm ml-auto">Save</button>
            </div>
        <?php
          }
        ?>
      </form>
    </div>

    <?php
      if($_SESSION['user']['user_type']=='Admin') {
        if(!@$_GET['edit']) {
    ?>
        <div class="col-md-9 mx-auto">
          <a href="?edit=true" class="btn btn-primary btn-sm">Edit</a>
        </div>
    <?php
        }
        if(isset($_GET) && @$_GET['edit']) {
        ?>
      <div class="row">
        <div class="col-12">
          <hr>
        </div>
        <div class="col-md-3">
          <div class="boxheader">Filter</div>
          <form method="GET">
            <h6 class="mt-2 text-center">Categories</h6>
            <div class="" style="columns: 2">
            <?php
              foreach ($cats as $k => $v) {
              ?>
                <div class="form-check">
                  <input class="form-check-input doc-filter" data-type="categories" type="checkbox" value="<?php echo $v['dc_cat_id'];?>" name="cats[]" id="cat_<?php echo $v['dc_cat_id'];?>" <?php 
                    if (isset($v['dc_cat_id']) && isset($_GET['cats']) && is_array($_GET['cats'])) {
                      echo in_array($v['dc_cat_id'], $_GET['cats'])?'checked':'';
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
                <input class="form-check-input doc-filter" data-type="sections" type="checkbox" value="01" name="sections[]" id="cat_01" <?php
                  if (isset($_GET['sections']) && is_array($_GET['sections'])) {
                    echo in_array('01', $_GET['sections'])?'checked':'';
                  }
                ?>>
                <label class="form-check-label" for="cat_01" style="line-height: 1;">
                  <small>Manuals & Policies (01)</small>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input doc-filter" data-type="sections" type="checkbox" value="02" name="sections[]" id="cat_02" <?php
                   if (isset($_GET['sections']) && is_array($_GET['sections'])) {
                    echo in_array('02', $_GET['sections'])?'checked':'';
                   }
                ?>>
                <label class="form-check-label" for="cat_02" style="line-height: 1;">
                  <small>Procedures (02)</small>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input doc-filter" data-type="sections" type="checkbox" value="03" name="sections[]" id="cat_03" <?php
                 if (isset($_GET['sections']) && is_array($_GET['sections'])) {
                    echo in_array('03',@$_GET['sections'])?'checked':'';
                 }
                ?>>
                <label class="form-check-label" for="cat_03" style="line-height: 1;">
                  <small>Instructions & Forms (03)</small>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input doc-filter" data-type="sections" type="checkbox" value="04" name="sections[]" id="cat_04" <?php
                  if (isset($_GET['sections']) && is_array($_GET['sections'])) {
                    echo in_array('04', $_GET['sections'])?'checked':'';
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
                  <input class="form-check-input doc-filter" data-type="tags" type="checkbox" value="<?php echo $v['dc_tag_id'];?>" name="tags[]" id="tag_<?php echo $v['dc_tag_id'];?>" <?php
                   if (isset($_GET['tags']) && is_array($_GET['tags'])) {
                    echo in_array($v['dc_tag_id'], $_GET['tags'])?'checked':'';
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
          </form>
        </div>


        <div class="col-md-9">
          <div class="boxheader">Documents</div>

          <table class="table table-striped tableborder table-condensed doc-table no-img-border">
            <thead>
              <tr><th>File Name</th><th>Category</th><th>Tags</th><th>Section</th><th>Doc No</th><th>Rev</th><th>Description</th><th></th></tr>
            </thead>
            <tbody>
              <?php

                foreach ($docs as $k => $v) {
                  $link = $GLOBALS['base_url'].'/uploads/doc_center/';
                  $name = $v['dc_filename'];
                  $ms_array = array('.xls', '.csv','.doc','.docx');
                  foreach ($ms_array as $vv) {
                    if(strpos($v['dc_filename'], $vv)>-1) {
                      $link = 'https://view.officeapps.live.com/op/view.aspx?src='.$link;
                      break;
                    }
                  }
                  if((int)$v['dc_section'] == 4) {
                    $link = $GLOBALS['base_url'].'packets/'.$v['dc_slug'];
                    $name = $v['dc_nicename'];
                  }

                  $docname = $v['dc_cat_abbrev'].'-'.$v['dc_section'].'-'.$v['dc_doc_number'].'-'.$v['dc_revision'];

                  echo '<tr data-id="'.$v['dc_id'].'" data-name="'.$docname.'">
                    <td><a href="'.$link . $v['dc_filename'] . '" target="_blank">' . $name . '</a></td>
                    <td>' . $v['dc_cat_name'] . '</td>
                    <td>'.$v['tags'].'</td>
                    <td>' . $v['dc_section'] . '</td>
                    <td>' . $v['dc_doc_number'] . '</td>
                    <td>' . $v['dc_revision'] . '</td>
                    <td>'.$v['dc_description'].'</td>
                    <td><i class="fa fa-plus"></i></td>
                  </tr>';
                }
            ?>
            </tbody>
          </table>
          
        </div>
      </div>
        <?php
        }
      }
    ?>

  </div>


  <script>
    $(document).ready(function() {
      <?php if(isset($_GET) && @$_GET['edit']) { ?>
        $("#doc_list").sortable();
      <?php } ?>
      var docs = <?php echo json_encode($docs);?>;
//console.log(docs);
      
      $(".doc-filter").change(function() {
        filterData();
      })

      $(".doc-table").on('click', ".fa-plus", function(e) {
        var $tr = $(this).parents("tr:first");
        var doc = docs.find(e => parseInt(e.dc_id) === $tr.data('id'));
        $("#doc_list").append(`
          <tr data-id="${$tr.data('id')}">
            <td>${doc.dc_filename}</td>
            <td>${doc.dc_cat_name}</td>
            <td>${doc.tags}</td>
            <td>${doc.dc_cat_abbrev}-${doc.dc_section}-${doc.dc_doc_number}-${doc.dc_revision}</td>
            <td>${doc.dc_description}</td>
            <td><i class="fa fa-sort"></i></td>
          </tr>
        `);

        $( "#doc_list" ).sortable( "refresh" );
      });



      $(".save-packet").click(function() {
        var packet = [];
        $("#doc_list").find("tr").each(function() {
          packet.push($(this).attr("data-id"));
        })
        $("input[name=ids]").val(packet.toString());

        $("#packet_form").submit();
      })

      $(".delete-doc").click(function() {
        var $p = $(this).parents("tr:first");
        var ids = $("input[name=ids]").val().split(",");
        ids = ids.filter(item => parseInt(item) !== $p.data("id"));
        $("input[name=ids]").val(ids.toString());
        $p.remove();
      })

      function filterData() {
        var filteredDocs = docs;

        var s = [];
        var c = [];
        var t = [];

        $(".doc-filter[data-type=sections]:checked").each(function() {
          s.push(parseInt($(this).val()));
        });

        $(".doc-filter[data-type=categories]:checked").each(function() {
          c.push(parseInt($(this).val()));
        });

        $(".doc-filter[data-type=tags]:checked").each(function() {
          t.push(parseInt($(this).val()));
        });

        if(s.length) {
          filteredDocs = filteredDocs.filter(e => s.indexOf(parseInt(e.dc_section)) > -1);
        }
        if(c.length) {
          filteredDocs = filteredDocs.filter(e => c.indexOf(parseInt(e.dc_cat_id)) > -1);
        }
        if(t.length) {
          filteredDocs = filteredDocs.filter(e => t.indexOf(parseInt(e.tag_ids)) > -1);
        }

        populateTable(filteredDocs);
      }

      function populateTable(data) {
        var html = '';
        var ms_array = ['.xls', '.csv','.doc','.docx'];

        for (var i = 0; i < data.length; i++) {
          var link = base_url;
          var name = data[i]['dc_filename'];

          for (var j = 0; j < ms_array.length; j++) {
            if(data[i]['dc_filename'].indexOf(ms_array[j])>-1) {
              link = 'https://view.officeapps.live.com/op/view.aspx?src='+link;
              break;
            }
          }

          if(data[i]['dc_section'] == 4) {
            link = base_url+'packets/'+data[i]['dc_slug'];
            name = data[i]['dc_nicename'];
          }
          html += `<tr data-id="${data[i]['dc_id']}" data-name="${data[i].dc_cat_abbrev}-${data[i].dc_section}-${data[i].dc_doc_number}-${data[i].dc_revision}">
            <td><a href="${link}${data[i]['dc_filename']}" target="_blank">${name}</a></td>
            <td>${data[i]['dc_cat_name']}</td>
            <td>${data[i]['tags']}</td>
            <td>${data[i]['dc_section']}</td>
            <td>${data[i]['dc_doc_number']}</td>
            <td>${data[i]['dc_revision']}</td>
            <td>${data[i]['dc_description']}</td>
            <td><i class="fal fa-plus"></i></td>
          </tr>`;
        }

        $(".doc-table tbody").html(html);
      }

    })
  </script>

<?php
  include_once('./includes/footer.php');
?>



