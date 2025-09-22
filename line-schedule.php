<?php
  include_once('./includes/header.php');

  if(isset($_GET['type']) && $_GET['type']=='delete') {
    $q = "DELETE FROM lineschedule WHERE lsched_id = {$_GET['id']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}line-schedule/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }

  if(isset($_POST['op_id'])) {
//print_r($_POST);
    if($_POST['delete']>0) {
      $q = "UPDATE operators SET op_deletedate = NOW() WHERE op_id = {$_POST['op_id']}";
    } elseif($_POST['op_id']=='') {
      $q = "INSERT INTO operators (op_first, op_last, op_role, op_shift, op_createdate)
        SELECT '{$_POST['op_first']}', '{$_POST['op_last']}', '{$_POST['op_role']}', '{$_POST['op_shift']}', NOW()";
    } else {
      $q = "UPDATE operators
        SET op_first = '{$_POST['op_first']}',
          op_last = '{$_POST['op_last']}',
          op_role = '{$_POST['op_role']}',
          op_shift = '{$_POST['op_shift']}'
        WHERE op_id = {$_POST['op_id']}";
    }
//echo $q;
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}line-schedule/';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>
</div>

<?php
  $q = "SELECT * FROM extrusionlines ORDER BY line_name";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $lines[] = $row;  
    }
  }

  $q = "SELECT * FROM linescheduletypes ORDER BY type_name";
  $r = mysqli_query($conn,$q);
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $types[] = $row;  
    }
  }
?>

<style>
  .sched-time {
    height: 36px;
    border-top: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
  }
  .sched-worked{
    border-bottom: 1px solid #ccc;
    padding: 0 .5rem;
    height: 48px;
    font-size: .8rem;
    /*border-collapse: collapse;*/
    background: rgb(37, 120, 168,.6);
    background: radial-gradient(ellipse at center,  #144e6f 0%,#0d344b 100%);
    color: #fff;
    box-sizing: border-box;
    display: flex;
    align-items:  center;
    justify-content: center;
    text-align: center;
    cursor: pointer;
    width: 100%!important;
    transition: .2s ease opacity;
  }
  .sched-worked:hover {
    opacity: .9;
  }
  .qitem.blank {
    background: #f1f1f1;
    color: #333;
  }
  .qitem.deleted {
    opacity: .4;
  }
  .qitem.temp {
    background: rgba(37, 120, 168,.6);
  }
  .qitem.operator {
    background: rgba(168, 37, 37, .87);
  }
  #qlist .qitem {
    margin: 0 0 2px 0;
  }
  #qselected .qitem {
    width: 100%;
  }
  .qitem .remove {
    position: absolute;
    top: -4px;
    right: 3px;    
  }
  .add-worker {
    position: absolute;
    right: 0;
    background: #fff;
  }
  .sched-title {
    font-size: .85rem;
  }
</style>

<?php
  $date = @$_GET['date']==''?date('Y-m-d'):$_GET['date'];
//echo $date;
  $q = "SELECT * FROM extrusionlines ORDER BY line_name";
  $r = mysqli_query($conn,$q);
  $lines = array();
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $lines[] = $row;
    }
  }

  $q = "SELECT * 
    FROM lineschedule
    JOIN operators ON op_id = lsched_op_id
    WHERE lsched_timein BETWEEN '".$date." 07:00:00' AND '".date("Y-m-d",strtotime($date)+86400)." 07:00:00' ORDER BY lsched_line_id, lsched_position, lsched_timein";
//echo $q;
  $r = mysqli_query($conn,$q);
  $sched = array();
  if(mysqli_num_rows($r)>0) {
    while($row = mysqli_fetch_assoc($r)) {
      $sched[] = $row;
    }
  }


?>

<div class="container-fluid">
  <div class="row">
    <div class="col-12 text-center py-5">
      <a href="?date=<?php echo date("Y-m-d",strtotime($date)-86400);?>"><i class="fal fa-angle-left fa-2x align-middle"></i></a> <h4 class="d-inline-block mx-5 mb-0">Line Schedule For <?php echo date("F j, Y",strtotime($date));?></h4> <a href="?date=<?php echo date("Y-m-d",strtotime($date)+86400);?>"><i class="fal fa-angle-right fa-2x align-middle"></i></a>
      <br><a href="<?php echo $GLOBALS['base_url'];?>line-schedule/" class="small">Today</a>
    </div>

    <div class="col-12 col-md-2 col-lg-1 sticky-top align-self-start" style="height: 70vh;overflow: hidden;">
      <div class="d-flex">
        <h4>Workers</h4> <a href="#" class="ml-auto" data-toggle="modal" data-target="#add-operator"><i class="fal fa-plus"></i></a>
      </div>
      <div id="qlist" style="max-height: 100%;overflow-y: auto;">
        <div class=" flex-grow-1 flex-row">
        <?php
          $shifts = array('1st', '2nd', '3rd');
          foreach ($shifts as $k => $v) {
            echo '<div class="shift px-1 text-center" style=""><div class="small font-weight-bold">'.$v.' Shift</div>';
            $q = "SELECT * FROM operators WHERE op_deletedate IS NULL AND op_shift = '$v' AND IFNULL(op_first,'') != '' AND op_role = 'Operator' ORDER BY op_first";  // show operators first
//echo $q;
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
              ?>
                <div class="sched-worked qitem <?php echo $row['op_first']==''?'blank':'';?> operator edit-worker" data-first="<?php echo $row['op_first'];?>" data-last="<?php echo $row['op_last'];?>" data-role="<?php echo $row['op_role'];?>">
                  <input type="hidden" name="id[]" value="<?php echo $row['op_id'];?>">
                  <input type="hidden" name="length[]" value="1">
                  <input type="hidden" name="lsched_id[]" value="">
                  <?php echo $row['op_first'].' '.$row['op_last'];?>
                </div>

              <?php
              }
            }


            $q = "SELECT * FROM operators WHERE op_deletedate IS NULL AND op_shift = '$v' AND IFNULL(op_first,'') != '' AND op_role <> 'Operator' ORDER BY op_role, op_first";  // show employees/temps second
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($row = mysqli_fetch_assoc($r)) {
              ?>
                <div class="sched-worked qitem <?php echo $row['op_first']==''?'blank':'';?> <?php echo $row['op_role']=='Temp'?'temp':'';?> edit-worker" data-first="<?php echo $row['op_first'];?>" data-last="<?php echo $row['op_last'];?>" data-role="<?php echo $row['op_role'];?>">
                  <input type="hidden" name="id[]" value="<?php echo $row['op_id'];?>">
                  <input type="hidden" name="length[]" value="1">
                  <input type="hidden" name="lsched_id[]" value="">
                  <?php echo $row['op_first'].' '.$row['op_last'];?>
                </div>

              <?php
              }
            }
            echo '</div>';
          }
        ?>
      </div>
      <?php
          $q = "SELECT * FROM operators WHERE op_deletedate IS NULL AND (IFNULL(op_shift,'') = '' OR IFNULL(op_first,'') = '') ORDER BY op_first";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($row = mysqli_fetch_assoc($r)) {
            ?>
              <div class="sched-worked qitem <?php echo $row['op_first']==''?'blank':'';?> <?php echo $row['op_role']=='Temp'?'temp':'';?> edit-worker" data-first="<?php echo $row['op_first'];?>" data-last="<?php echo $row['op_last'];?>" data-role="<?php echo $row['op_role'];?>">
                <input type="hidden" name="id[]" value="<?php echo $row['op_id'];?>">
                <input type="hidden" name="length[]" value="1">
                <input type="hidden" name="lsched_id[]" value="">
                <?php echo $row['op_first'].' '.$row['op_last'];?>
              </div>

            <?php
            }
          }



        ?>
      
    </div>
    </div>
    <div class="col-12 col-md-10 col-lg-11">
        <div class="row draggable-container" style="flex-wrap:nowrap;overflow-x: auto;overflow-y: hidden;">
          <div class="col-1 b-light">
            <span class="small">Time</span>
            <div class="row">
              <div class="col-12 sched-time">7a</div>
              <div class="col-12 sched-time">8a</div>
              <div class="col-12 sched-time">9a</div>
              <div class="col-12 sched-time">10a</div>
              <div class="col-12 sched-time">11a</div>
              <div class="col-12 sched-time">12p</div>
              <div class="col-12 sched-time">1p</div>
              <div class="col-12 sched-time">2p</div>
              <div class="col-12 sched-time">3p</div>
              <div class="col-12 sched-time">4p</div>
              <div class="col-12 sched-time">5p</div>
              <div class="col-12 sched-time">6p</div>
              <div class="col-12 sched-time">7p</div>
              <div class="col-12 sched-time">8p</div>
              <div class="col-12 sched-time">9p</div>
              <div class="col-12 sched-time">10p</div>
              <div class="col-12 sched-time">11p</div>
              <div class="col-12 sched-time">12a</div>
              <div class="col-12 sched-time">1a</div>
              <div class="col-12 sched-time">2a</div>
              <div class="col-12 sched-time">3a</div>
              <div class="col-12 sched-time">4a</div>
              <div class="col-12 sched-time">5a</div>
              <div class="col-12 sched-time">6a</div>
            </div>
          </div>
          <?php
            $pos = array();
//echo date("n/j/y g:ia", strtotime($date)+86400+(60*60*7));
            foreach ($lines as $k => $v) {
              $p = 1;
              foreach ($sched as $kk => $vv) {  // see how many positions have already been scheduled out for each line
                if($v['line_id'] == $vv['lsched_line_id']) {
                  $p = $vv['lsched_position']>$p?$vv['lsched_position']:$p;
                }
              }
              $pos[$v['line_id']] = $p;
            ?>
              <div class="col-3 col-md-2 col-lg b-light px-0 line-form" method="POST" style="">
                <div class="row no-gutters align-content-start" style="height:calc(100% - 25px);">
                  <div class="col-12 text-truncate">
                    <div class="sched-title text-center bb-light p-relative">Line <?php echo $v['line_name'];?> <a href="#" style="" class="add-worker small" data-toggle="tooltip" data-placement="top" title="Add Position"><i class="fal fa-plus"></i></a></div>
                  </div>
                  <div class="col-12 h-100">
                    <div class="row no-gutters flex-nowrap align-items-start h-100">
                  <?php
                    $i = 1;
                    $j = $pos[$v['line_id']];
                    while($i <= $j) { // accommodate all the positions that might be in the database.
                    ?>
                      <form class="col h-100 line-list" style="background: #ddd;border-right: 1px solid #ccc;min-width: 50px;">
                        <input type="hidden" name="date" value="<?php echo date('Y-m-d', strtotime($date));?>">
                        <input type="hidden" name="line" value="<?php echo $v['line_id'];?>">                
                        <input type="hidden" name="position" value="<?php echo $i;?>">
                        <?php
                          foreach ($sched as $kk => $vv) {  // cycle through scheduled workers to place on the line
                            if($vv['lsched_line_id'] == $v['line_id'] && $i == $vv['lsched_position']) {
                              if(strtotime($vv['lsched_timeout']) > strtotime($date)+86400+(60*60*7)) {
                                $vv['lsched_timeout'] = date("Y-m-d H:00:00",strtotime($date)+86400+(60*60*7));
                              }
                              $hrs = (strtotime($vv['lsched_timeout']) - strtotime($vv['lsched_timein'])) / 60 / 60 * 4;
                              $height = $hrs * 9;
                            ?>
                              <div class="sched-worked qitem <?php echo $vv['op_first']==''?'blank':'';?> <?php echo $vv['op_role']=='Temp'?'temp':'';?> <?php echo $vv['op_deletedate']!=''?'deleted':'';?>" style="height:<?php echo $height;?>px">
                                <div class='remove'>&times;</div>
                                <input type="hidden" name="id[]" value="<?php echo $vv['op_id'];?>">
                                <input type="hidden" name="length[]" value="<?php echo $hrs/4;?>">
                                <input type="hidden" name="lsched_id[]" value="<?php echo $vv['lsched_id'];?>">
                                <?php echo $vv['op_first'].' '.$vv['op_last'];?>
                              </div>

                            <?php
                            }
                          }
                        ?>
                      </form>

                    <?php
                      $i++;
                    }
                  ?>

                </div>
                </div>
                </div>
              </div>

            <?php
            }
          ?>

        </div>
    </div>
  </div>
</div>


<div class="modal" tabindex="-1" role="dialog" id="add-operator">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="op_id" value="">
        <input type="hidden" name="delete" value="0">
        <div class="modal-header">
          <h5 class="modal-title">Add Worker</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="addOpFirst">First Name</label>
            <input type="text" name="op_first" class="form-control" id="addOpFirst" placeholder="First Name">
          </div>
          <div class="form-group">
            <label for="addOpLast">Last Name</label>
            <input type="text" name="op_last" class="form-control" id="addOpLast" placeholder="Last Name">
          </div>
          <div class="form-group">
            <label for="addOpType">Type</label>
            <select name="op_role" class="form-control">
              <option value=""></option>
              <option value="Employee">Employee</option>
              <option value="Operator">Operator</option>
              <option value="Temp">Temp</option>
            </select>
          </div>
          <div class="form-group">
            <label for="">Shift</label>
            <select name="op_shift" class="form-control">
              <option value=""></option>
              <option value="1st">1st</option>
              <option value="2nd">2nd</option>
              <option value="3rd">3rd</option>
            </select>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger mr-auto delete">Delete</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    var pixelSegment = 9;

    $(".line-list, #qlist").disableSelection();

    $(".line-list .qitem").resizable({
      containment : ".line-list",
      grid: [ 200, pixelSegment ],
      stop: function( event, ui ) {
  //console.log("resize");
        var l = $(this).outerHeight();
        $(this).find("input[name^=length]").val(Math.ceil(l/pixelSegment)*15/60);

        logLineWorkers($(this).parents("form:first"));
      }
    });

    var sort_opts = {
      placeholder: "sortable-placeholder-sched",
      revert: true,
      connectWith: '.line-list',
      forcePlaceholderSize: true,
      stop: function(event, ui) {
//  console.log("sort");
        $(ui.item).append("<div class='remove'>&times;</div>");

        logLineWorkers($(ui.item).parents("form:first"));

        $(ui.item).resizable({
          containment : ".line-list",
          grid: [ 200, pixelSegment ],
          stop: function( event, ui ) {
  //console.log("resize");

            var l = $(this).outerHeight();

            $(this).find("input[name^=length]").val(Math.ceil(l/pixelSegment)*15/60);

            logLineWorkers($(this).parents("form:first"));
          }
        });
      }
    };

    $(".line-list").sortable(sort_opts);

    var drag_opts = {
      helper : 'clone',
      revert : 'invalid',
      connectToSortable: '.line-list',
      cursor: 'pointer',
      snap: false,
    }

    $("#qlist .qitem").draggable(drag_opts);

    $(".line-form").on("click", ".remove", function() {
      var $p = $(this).parents("form:first");
      var id = $(this).parents(".qitem").find("input[name^=lsched_id]").val();
      $(this).parents(".qitem").remove();
      $p.sortable("refresh");

      logLineWorkers($p,id);
    })


    function logLineWorkers(form,id) {
      $.ajax({
        data: form.serialize(),
        method: 'post',
        dataType:"json",
        url: base_url+"includes/ajax.php?action=schedule&id=0&del="+id,
        success: function(data){
  //console.log(data);
          if(data!='') {
            var ret = data;
            for (var i = 0; i < ret.length; i++) {
              var $t = $(form).find(".qitem").eq(ret[i][0]);
              $t.find("input[name^=lsched_id]").val(ret[i][1]);
            }
          }

        }
      });      
    }

    $(".add-worker").click(function(e) {
      e.preventDefault();
      var $t = $(this).parents(".line-form").find(".line-list:last");
      var $u = $t.clone();
      $u.find(".qitem").remove();
      $u.removeClass("ui-sortable");
      $u.find("input[name^=position]").val(parseInt($u.find("input[name^=position]").val())+1);
      $u.insertAfter($(this).parents(".line-form").find(".line-list:last")).sortable(sort_opts);
      $("#qlist .qitem").draggable(drag_opts);
    })

    $("#qlist .edit-worker").click(function() {
      $("#add-operator").find("input[name=op_id]").val($(this).find("input[name^=id]").val());
      $("#add-operator").find("input[name=op_first]").val($(this).attr("data-first"));
      $("#add-operator").find("input[name=op_last]").val($(this).attr("data-last"));
      $("#add-operator").find("select[name=op_role]").val($(this).attr("data-role"));
      $('#add-operator').modal('show');
    });
    $(".delete").click(function() {
      var $form = $(this).parents("form:first");
      $form.find("input[name=delete]").val(1);
      $form.submit();
    })

  })

</script>

<?php
  include_once('./includes/footer.php');
?>



