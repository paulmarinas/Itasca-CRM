<?php
  include_once('./includes/header.php');
  $view = isset($_COOKIE['schedule-view'])?$_COOKIE['schedule-view']:'week';


  if(@isset($_POST['edit_daily'])) {
    foreach ($_POST['line_id'] as $k => $v) {
      if($_POST['line_priority'][$k] != '' || $_POST['line_schedule_notes'][$k] != '') {
        $q = "UPDATE extrusionlines SET line_priority = '{$_POST['line_priority'][$k]}', line_schedule_notes = '{$_POST['line_schedule_notes'][$k]}' WHERE line_id = $v";
        $r = mysqli_query($conn,$q);

      }
    }
    if($r==true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}schedule/?type=" . $_GET['type'] . "';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }
?>

<?php
  if(@$id>0) { 
    $q = "SELECT * 
      FROM schedule
      JOIN orders ON order_id = sched_order_id
      JOIN parts ON part_id = order_part_id
      JOIN quotes ON quote_id = part_quote_id
      JOIN dies ON die_id = quote_die_id
      LEFT OUTER JOIN extrusionlines ON line_id = sched_line_id
      WHERE sched_id = $id";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $sched = mysqli_fetch_assoc($r);
      $profile = json_decode($sched['die_profile']);
      $sched_equip = json_decode($sched['sched_equip']);
    }
    eraseAvailability($conn);
?>
      <div class="row">
        <div class="col-12 col-md-8 col-lg-6 mx-auto">
          <div class="boxheader">Scheduled Item - Part <?= $sched['part_number'];?><span class="icon-grp small"><input type="button" class="btn btn-danger btn-sm unschedjob" value="Unschedule" data-id="<?=$id;?>"></span></div>
          <div class="col-12 mt-4">
            <form>
              <input type="hidden" name="id" value="<?=$id;?>">
              <input type="hidden" name="order_id" value="<?=$sched['order_id'];?>">
              <input type="hidden" name="hours" value="<?=$sched['order_hours'];?>">
              <input type="hidden" name="setup" value="<?=$sched['quote_setup'];?>">
              <table class="table table-striped tableborder">
                <tr><th>Item</th><th>Selected</th><th>Also Available</th></tr>

                <?php
                  $equip = array();
                  $q = "SELECT * 
                    FROM schedule
                    WHERE ((sched_starttime >= '{$sched['sched_starttime']}'
                      AND sched_endtime <= '{$sched['sched_endtime']}')

                    OR (sched_starttime < '{$sched['sched_starttime']}'
                      AND sched_endtime > '{$sched['sched_starttime']}')

                    OR (sched_starttime < '{$sched['sched_endtime']}' 
                      AND sched_endtime > '{$sched['sched_endtime']}'))

                    AND sched_id <> {$sched['sched_id']}";
    //echo $q;
                  $r = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r)>0) {
                    while($row = mysqli_fetch_assoc($r)) {
                      $eqlist = json_decode($row['sched_equip']);
                      if(@sizeof($eqlist)>0) {
                        foreach ($eqlist as $k => $v) {
                          $equip[] = $v->value;
                        }
                      }

                    }
                  }
    //print_r($equip);
                  $i = -1;
                  foreach ($profile as $k => $v) {
                    if($v->type=='lines') {
                      $linestr = '';
                      echo '<tr><td>Line</td>';
                      echo '<td>' . $sched['line_name'] . '</td>';
                      if(@$v->allow!='') {
                        $allow = explode(",", $v->allow->val);
                        foreach ($allow as $key => $value) {
                          if($value!='' && $value != $sched['line_id']) {
                            $linestr .= $value.', ';
                          }
                        }

                        $linestr = substr($linestr, 0, strlen($linestr)-2);
                        echo '<td>' . $linestr . '</td></tr>';
                      }
                    } else {
                      // search schedule for equipment being used.
                      if(@$v->allow!='') {
                        $q = "SELECT * FROM equipmenttypes WHERE eqtype_id = {$v->type}";
                        $r = mysqli_query($conn,$q);
                        if(mysqli_num_rows($r)>0) {
                          $eqtype = mysqli_fetch_assoc($r);
                        }
                        echo '<tr><td>' . $eqtype['eqtype_name'] . '</td>';

                        $allow = explode(",", $v->allow->val);
                        if($GLOBALS['action']=='edit') {
                          echo '<td><select class="form-control required eqselect" name="eq_' . $v->type . '" data-type="' . $v->type . '"><option></option>';
                          foreach ($allow as $key => $value) {

                            if($value!='') {
                              $q = "SELECT * FROM equipment WHERE eq_id = $value";
                              $r = mysqli_query($conn,$q);
                              if(mysqli_num_rows($r)>0) {
                                $eq = mysqli_fetch_assoc($r);
                              }

                              $disabled=$selected='';
                              if(in_array($value, $equip)) {
                                $disabled = 'disabled';
                              }

                              $sel = @$sched_equip[$i]->value;
                              if($sel == $value) {
                                $selected = 'selected';
                              }
                              echo '<option '.@$disabled . ' ' . $selected . ' value="' . $value .'">' . $eq['eq_name'] . '</option>';
                            }
                          }
                          echo '</select></td><td></td>';
                          
                        } else {
                          echo '<td>';
                          $option = '';
                          $disabled=$selected='';
                          foreach ($allow as $key => $value) {
                            if($value!='') {
                              $q = "SELECT * 
                                FROM equipment 
                                WHERE eq_id = $value";
                              $r = mysqli_query($conn,$q);
                              if(mysqli_num_rows($r)>0) {
                                $eq = mysqli_fetch_assoc($r);
                              }

                              $disabled=$selected='';
                              if(in_array($value, $equip)) {
                                $disabled = 'disabled';
                              }

                              $sel = @$sched_equip[$i]->value;
                              if($sel == $value) {
                                $selected = $eq['eq_name'];
                              } else {
                                $option .= '<span class="' . $disabled . '">' . $eq['eq_name'].'</span>, ';
                              }
                            }
                          }
                          echo $selected;
                          $option = substr($option, 0, strlen($option)-2);
                          echo '</td><td>' .$option . '</td>';

                        }

                        echo '</tr>';
                      }
                    }
                    $i++;
                  }
                  ?>
                  <?php
                  if($GLOBALS['action']=="edit") {
                  echo '<tr><td>Start Time</td>
                      <td>'. data_val('sched_starttime',@$sched,'date',true,'',10,$class='form-control input-sm datepicker',$cssid='',$placeholder='',$extras='required','').'</td>
                      <td>
                        <select name="start_time" class="form-control">';
                          foreach ($hours as $k => $v) {
                            $sel = '';
                            if(date("H",strtotime($sched["sched_starttime"]))==$k) {
                              $sel = 'selected';
                            }
                            echo '<option value="'.$k.'" '.$sel.'>'.$v.'</option>';
                          }
                    echo '</select>
                      </td>
                    </tr>';
                  $checked = '';
                  if($sched['sched_setup']>0) {
                    $checked = 'checked';
                  }
                  echo '<tr><td>Include Set up Time? ('.$sched['quote_setup'].' hrs)</td><td colspan="2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" value="1" id="sched_setup" name="sched_setup" '.$checked.'>
                      <label class="custom-control-label align-self-center" for="sched_setup">Yes</label>
                    </div>';

                  $q = "SELECT * 
                    FROM orders 
                    JOIN parts ON part_id = order_part_id
                    JOIN quotes ON quote_id = part_quote_id
                    JOIN dies ON die_id = quote_die_id                
                    WHERE die_id = {$sched['die_id']}
                    AND NOT EXISTS (SELECT *
                      FROM schedule 
                      WHERE sched_order_id = order_id)";
                  $rrr = mysqli_query($conn,$q);
                  if(mysqli_num_rows($rrr)>0) {
                    echo '<tr><td>Also Schedule:</td><td colspan="2">';
                    while($others = mysqli_fetch_assoc($rrr)) {
                      echo '<div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input other-orders" value="'.$others['order_id'].'" id="other_'.$others['order_id'].'" name="others[]" checked>
                        <label class="custom-control-label align-self-center" for="other_'.$others['order_id'].'">Part '.$others['part_number'].' ('.$others['order_wonumber'].') - '.$sched['quote_description'].'<br>Delivery Date '.date("n/j/y", strtotime($others['order_deliverydate'])).'</label>
                      </div>';
                    }
                    echo '</td></tr>';
                  }

                  echo '</td></tr>';
                  //echo '<tr><td colspan=3><input type="button" class="btn btn-primary saveschedequip" value="Save">&nbsp;<input class="btn btn-primary" type="button" value="Cancel" onclick="location.href=\'' . $GLOBALS['base_url'] . 'schedule/view/' . $GLOBALS['id'] . '\'"></td></tr></tr>';
                  } else {
                    echo '<tr><td colspan=3><input class="btn btn-primary" type="button" value="Edit" onclick="location.href=\'' . $GLOBALS['base_url'] . 'schedule/edit/' . $GLOBALS['id'] . '\'"></td></tr></tr>';
                  }
                ?>
              </table>
            </form>
          </div>
          <div class="col-12">
            <table class="table table-striped tableborder">
              <tr><td>Part:</td><td><a href="<?=$GLOBALS['base_url'];?>part/view/<?=$sched['part_id'];?>" target="_blank"><?=$sched['part_number'];?></a></td></tr>
              <tr><td>Die:</td><td><a href="<?=$GLOBALS['base_url'];?>dies/view/<?=$sched['die_id'];?>" target="_blank"><?=$sched['die_number'];?></a></td></tr>
              <tr><td>Quote:</td><td><a href="<?=$GLOBALS['base_url'];?>quotes/view/<?=$sched['quote_id'];?>" target="_blank"><?=$sched['quote_description'];?></a></td></tr>
              <tr><td>Order:</td><td><a href="<?=$GLOBALS['base_url'];?>orders/view/<?=$sched['order_id'];?>" target="_blank"><?=$sched['order_id'];?></a></td></tr>
              <tr><td>Start Date:</td><td><?=nullDate($sched['sched_starttime'],"n/j/Y g:ia");?></td></tr>
              <tr><td>End Date:</td><td><?=nullDate($sched['sched_endtime'],"n/j/Y g:ia");?></td></tr>
              <tr><td>Total Runtime:</td><td><?=$sched['order_hours'];?> hours</td></tr>
            </table>
          </div>


        </div>
      </div>
<?php
  } else {
    $unsched = getUnscheduledOrders($conn);
?>

  <div class="row">
    <div class="col-md-2 unsched-container d-none d-lg-block" style="position: sticky;top: 0;">
      <div class="boxheader">Unscheduled</div>
        <?php
          // display the unscheduled orders built above
          echo $unsched;
        ?>
    </div>


    <?php
      $month=@$_GET['month']==''?date("n"):$_GET['month'];
      $year=@$_GET['year']==''?date("Y"):$_GET['year'];
      $week=@$_GET['week']==''?date("W"):$_GET['week'];
      $first_date = new DateTime();
    ?>
    <div class="col-12 col-lg-10">
      <div class="schedulemenu row ">
        <a class="schedulemenuitem col-12 col-md <?php echo $view=='today'?'active':'';?>" data-val="today" href="<?php echo $GLOBALS['base_url'];?>schedule/?type=today&date=1">Today</a>
        <a class="schedulemenuitem col-12 col-md <?php echo $view=='week'?'active':'';?>" data-val="week" href="<?php echo $GLOBALS['base_url'];?>schedule/?type=week&year<?php echo $year;?>=&week=<?php echo $week;?>">Week</a>
      </div>

      <div class="row py-3 <?php echo $view=='today'?'d-none':'';?>">
        <div class="col-4">
          <a href="<?php echo $GLOBALS['base_url'];?>schedule/?type=week&year<?php echo $year;?>=&week=<?php echo $week-1;?>" class="sched-nav" data-week="<?php echo $week-1;?>">&larr; Prev Week</a>
        </div>
        <div class="col-4 text-center">
          Week of <?php echo $first_date->setISODate($year, $week, 1)->format("F j, Y");?>
          <br><small><a href="<?php echo $GLOBALS['base_url'];?>schedule/?type=week&year<?php echo $year;?>=&week=<?php echo date("W");?>">Go To Current</a></small>
        </div>
        <div class="col-4 text-right">
          <a href="<?php echo $GLOBALS['base_url'];?>schedule/?type=week&year<?php echo $year;?>=&week=<?php echo $week+1;?>" class="sched-nav" data-week="<?php echo $week+4;?>">Next Week &rarr;</a>
        </div>
      </div>

      <div class="scheduleview <?php echo @$view!='today'?'d-none':'';?>" data-name="day">
        <?php echo draw_calendar($week,$year,$conn,$weeks=3,"day",$type="schedule",$order_id=false); ?>
      </div>

      <div class="scheduleview <?php echo @$view!='week'?'d-none':'';?>" data-name="week">
          <?php //echo draw_calendar($month,$year,$conn,"week",$week,'schedule'); ?> 
          <?php echo draw_calendar($week,$year,$conn,$weeks=3,"week",$type="schedule",$order_id=false); ?>
      </div>

    </div>
  </div>
</div>






<?php
  }
?>
<style>
  .spacer {
    background: -moz-linear-gradient(bottom,  rgba(0,0,0,0.10) 0%, rgba(0,0,0,0) 100%); /* FF3.6-15 */
    background: -webkit-linear-gradient(bottom,  rgba(0,0,0,0.10) 0%,rgba(0,0,0,0) 100%); /* Chrome10-25,Safari5.1-6 */
    background: linear-gradient(to top, rgba(0,0,0,0.10) 0%,rgba(0,0,0,0) 100%);
    border-top: 1px solid #eee;
  }
  .sortable-placeholder-sched-jobs {
    background: #ddd;
    width: 20px;
  }
  .now {
    width: 1px;
    height: 100%;
    position: absolute;
    background: #000;
    top: 0;
    left: 40px;
  }
  .schedule-row {
    border-right: 1px solid #eee;
    min-width: 0;
  }
</style>

<div class="modal" id="scheduleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Schedule Order</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary cancelschedequip">Cancel</button>
        <button type="button" class="btn btn-primary saveschedequip">Save</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function() {

    $(".schedule-row").disableSelection();
    
    var scale = $(".schedule-row:first").width()/120;

    $(".schedule-row .spacer").resizable({
      containment : ".schedule-row",
      grid: [ scale, 100000 ],
      handles: "e",
      minWidth: 0,
      start: function(event, ui) {
        $(ui.element[0]).nextAll(".order-line").css({"width":5});
      },
      stop: function( event, ui ) {
        var d = new Date(ui.element[0].dataset.end_string * 1000);
        var $elem = $(ui.element[0]);
        var hours = Math.round(ui.size.width / scale);
        var hours_diff = parseInt(hours - $elem.data("hours"));

        d.setHours( d.getHours() + hours );
        $elem.attr("data-end_string",d.getTime()/1000);
        $elem.attr("data-end",d.toLocaleString());

        adjustSchedule($elem,hours_diff,'resize');
      }
    });


    var origin = null;


    var sort_opts = {
      placeholder: "sortable-placeholder-sched-jobs",
      revert: true,
      cancel: ".no-drag",
      connectWith: '.schedule-row',
      forcePlaceholderSize: true,
      cursor: 'pointer',
      tolerance: "pointer",
      helper: 'clone',
      revert: 100,
      distance: 20,
      opacity: 0.3,
      start: function(event,ui) {
        origin = $(this);
      },
      over: function(event, ui) {
//console.log(ui.item);
      },

      stop: function(event, ui) {
console.log(ui.item);
        $(".order-line").fadeTo("fast",1);
        $.ajax({
          url: base_url+"includes/ajax.php?action=save&type=schedorder",
          data: {
            date: ui.item[0].previousElementSibling.dataset.end, 
            line: event.target.dataset.line,
            orderid: ui.item[0].dataset.orderid, 
            schedid: ui.item[0].dataset.schedid, 
            length: ui.item[0].dataset.hours},
          dataType: "html",
          type:'post',
          success: function(data){
//console.log(data);
            if(data!='') {
//console.log(data,event.handleObj.namespace);
              $("#scheduleModal .modal-body").html(data);
              $("#scheduleModal").modal("show");
            }
          }
        });

        if(event.handleObj.namespace == 'sortable') {
          adjustSchedule($(ui.item),0,'sort',origin);
        }

      }
    };


    $(".unsched-container .order-unsched").disableSelection();

    //$(".order-unsched, .order-sched").not(".order-noprofile").draggableTouch();

    var drag_options = {
      revert: "invalid",
      cursor: "pointer",
      helper: 'clone',
      connectToSortable: '.schedule-row',
      scroll: false,
      snap: false,
      opacity: .3,
      appendTo: '.scheduleview',
      addClasses: false,
      revertDuration: 200,
      start: function(e, ui) {
        $(this).addClass("ui-draggable-original");
      },
      stop: function( event, ui ) {
        $(this).fadeTo(0,1);
        $(this).removeClass("ui-draggable-original");
      }      
    };

    $(".order-unsched").not(".order-noprofile").draggable(drag_options);


    function adjustSchedule($elem, hours, type, $origin=false) {
      var $next = $elem.next();
      var data = {
        id: $next.data("schedid"),
        hours: hours,
        adjustmentType: type
      };

      if(type == 'sort') {
        data.prevLine = $origin[0].dataset.line;
        data.origEnd = $elem[0].dataset.end;
        data.newLine = $elem[0].parentElement.dataset.line;
        data.id = $elem[0].dataset.schedid;
        data.start = $elem.prev()[0].dataset.end;
        data.hours = Math.ceil($elem[0].dataset.hours);
      }
//console.log(data);
      $.ajax({
        url: base_url+"includes/ajax.php?action=save&type=adjustsched",
        data: data,
        dataType: "html",
        type:'post',
        success: function(data){
console.log(data);
          location.reload();
        }
      });
    }



    $(".order-line").click(function(e) {
      e.preventDefault();
  
      var id = $(this).attr("data-schedid");
      var hours = $(this).attr("data-hours");
  //console.log($(this).attr("data-schedid"));
      $.ajax({
        url: base_url+"includes/ajax.php?action=get&type=scheddetails",
        data: {
          id: id,
          hours: hours
        },
        type:'post',
        success: function(data){
  //console.log(data);
          if(data!='') {
            $("#scheduleModal .modal-body").html(data);
            $("#scheduleModal").modal("show");
          }
        }
      });
    })



    if($(window).width() > 767) {
      $(".schedule-row").sortable(sort_opts);
    } else {
      $('body').tooltip({
          selector: '[data-toggle="tooltip"]'
      }).disable();


    }


  });
</script>


<?php
  include_once('./includes/footer.php');
?>



