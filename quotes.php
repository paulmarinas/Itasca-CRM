<?php
  include_once('./includes/header.php');
?>

<?php
  if(isset($_POST['ql_quote_id'])) {
    $q = "INSERT INTO quotelengths (ql_quote_id, ql_length) SELECT {$_POST['ql_quote_id']}, {$_POST['ql_length']}";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}quotes/view/$id';</script>";
    } else {
      echo $q;
      echo "Looks like there was an issue with the database...";
    }
  } elseif(isset($_POST['die_number'])) {
    $q = "INSERT INTO dies (die_number, die_description, die_createdby, die_createdate) 
      SELECT '{$_POST['die_number']}', '{$_POST['die_description']}', '" . @$_SESSION['user']['user_id'] . "', NOW()";
    $r = mysqli_query($conn,$q);
    $iid = mysqli_insert_id($conn);
    $q = "SELECT * FROM quotes WHERE quote_id = {$GLOBALS['id']}";
    $r = mysqli_query($conn,$q);
    while($rr = mysqli_fetch_assoc($r)) {
      $parid = $rr['quote_parent_id'];
    }
    
    $q = "UPDATE quotes SET quote_die_id = $iid WHERE quote_parent_id = $parid";
    $r = mysqli_query($conn,$q);
    if($r===true) {
      echo "<script type='text/javascript'>window.location.href = '{$GLOBALS['base_url']}quotes/view/$id';</script>";
    } else {
      echo "Looks like there was an issue with the database...";
    }
  }


  if($GLOBALS['action']=='add' || $GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT *, (SELECT q.quote_id FROM quotes q WHERE q.quote_id = q1.quote_parent_id AND quote_revno = 0 ORDER BY quote_id DESC LIMIT 1) AS origid
        FROM quotes q1
        JOIN clients ON client_id = q1.quote_client_id 
        LEFT OUTER JOIN dies ON die_id = q1.quote_die_id
        WHERE q1.quote_id = {$GLOBALS['id']}";
      $r = mysqli_query($conn,$q);
//echo $q;
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $quote[] = $row;
        }
      }
      $quote_calcs = getCalcs($GLOBALS['id'],'',$conn);
//var_dump($quote_calcs);
      $q = "SELECT * FROM quotes WHERE quote_parent_id = {$quote[0]['quote_parent_id']} AND quote_revno > {$quote[0]['quote_revno']} ORDER BY quote_revno DESC LIMIT 1";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($rr = mysqli_fetch_assoc($r)) {
          $m = '<br><span class="newrevmssg">*Please note that there is a later revision of this quote (Revision ' . $rr['quote_revno'] . ').  Click <a href="' . $GLOBALS['base_url'] . 'quotes/view/' . $rr['quote_id'] . '"> here</a> to view.</span>';
        }
      }
    }

?>

    <form method="POST" id="addquotefrm" autocomplete="false">
      <input type="hidden" name="quote_id" value="<?=$GLOBALS['id'];?>" />
      <input type="hidden" name="client_id" value="<?=@$quote[0]['quote_client_id'];?>" />
      <input type="hidden" name="quote_die_id" value="<?=@$quote[0]['quote_die_id'];?><?=@$_GET['die'];?>" />
      <input type="hidden" name="revno" value="<?=@$quote[0]['quote_revno'];?>" />
      <input type="hidden" name="quote_partlength" value="12" />
    <div class="row">
      <div class="col-md-8">
        <div class="boxheader"><?= ucfirst($GLOBALS['action']);?> Quote <?php if(@$quote[0]['origid']!=$id) echo '(<a href="' . $GLOBALS['base_url'] . 'quotes/view/' . $quote[0]['origid'] . '" target="_blank">Orig ' . $quote[0]['origid'] . '</a>)'; ?> <?php if(@$quote[0]['quote_revno']>0) echo ' - Rev'.@$quote[0]['quote_revno']; ?> 
          <?php if(@$quote[0]['quote_die_id']>0) echo ' - <a href="' . $GLOBALS['base_url'] . 'dies/view/' . $quote[0]['quote_die_id'] . '">Die '.@$quote[0]['die_number'].'</a>'; ?>
          <?php 
            if($GLOBALS['action']=='view') { echo '<a href="'.$GLOBALS['base_url'].'quote-form/view/'.$GLOBALS['id'].'"><button type="button" class="btn btn-default btn-sm createpdf headerbtn headericon" data-href="">
                <img src="' . $GLOBALS['base_url'] . 'images/pdf.png" title="Create PDF" alt="">
              </button></a>';
            }
          ?>

        </div>
          <?= @$m; ?>

          <div class="quote-page">
            <div class="quote-title">Basic Information</div>
            <table class="table table-striped tableborder table-condensed quote-table">
              <tbody>
                <tr><td class="font-weight-bold">Customer</td><td>
                  <?= data_val('client_customername',@$quote[0],'',true,'','',$class='form-control input-sm',$cssid='customer_auto',$placeholder='Customer Name',$extras='autocomplete="off" autofocus required','');?>
                  <div id="cust_results" class="srch_results"></div></td></tr>
                <tr><td class="font-weight-bold">Quote Description</td><td>
                  <?= data_val('quote_description',@$quote[0],'',true,'',50,$class='form-control input-sm',$cssid='',$placeholder='Description',$extras='required autocomplete="off"','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Customer Ref No</td><td>
                  <?= data_val('quote_custrefno',@$quote[0],'',true,'','',$class='form-control input-sm',$cssid='',$placeholder='Cust Ref No',$extras='required autocomplete="off"','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Set Up in Hours</td><td>
                  <?= data_val('quote_setup',@$quote[0],'',true,'','',$class='form-control input-sm',$cssid='',$placeholder='Setup (Hours)',$extras='required autocomplete="off"','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Direct Machine Cost</td><td>
                  <?= data_val('quote_directmachine',@$quote[0],'',true,'','',$class='form-control input-sm',$cssid='',$placeholder='Direct Machine Cost',$extras='required autocomplete="off"','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Tooling Cost</td><td>
                  <?= data_val('quote_tooling',@$quote[0],'',true,'','',$class='form-control input-sm',$cssid='',$placeholder='Tooling Cost',$extras='autocomplete="off" ','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Tooling Lead Time and <br>Initial Samples</td><td>
                  <?= data_val('quote_leadtime',@$quote[0],'textarea',true,'','',$class='form-control input-sm fulltext',$cssid='',$placeholder='Lead Time/Initial Samples',$extras='autocomplete="off"','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Production Orders</td><td>
                  <?= data_val('quote_prodorders',@$quote[0],'textarea',true,'','',$class='form-control input-sm fulltext',$cssid='',$placeholder='Production Orders',$extras='autocomplete="off"','');?>
                </td></tr>
                <tr><td class="font-weight-bold">Quote Notes</td><td>
                  <?= data_val('quote_notes',@$quote[0],'textarea',true,'','',$class='form-control input-sm fulltext',$cssid='',$placeholder='Quote Notes',$extras='autocomplete="off"','');?>
                </td></tr>
              </tbody>
            </table>
          </div> <!-- quote-page (basic) -->

          <div class="quote-page">
            <div class="quote-title">Materials</div>
            <table class="table tableborder table-striped table-condensed quote-table">
              <tbody>
                <tr><td>Material</td><td>Cost</td><td>Grams/Ft</td><td>LDR</td><td>Mach Cost</td><td>Lb/Hr</td><td>Ft/Min</td><td>Percentage</td><td>Cost/Ft</td></tr>
<?php

    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qm[] = $row;
        }
      }
      $totcst=0;
      if(is_array(@$qm) && sizeof(@$qm)>0) {
        foreach ($qm as $k => $v) {
          $qm_calcs = getCalcs($v['qm_id'],'qm',$conn);
          $totcst = $totcst + $qm_calcs['costpt'];

?>
                <tr data-id="<?=$v['qm_id'];?>" data-name="" data-table="quotematerials">
                  <td>
                    <?= data_val('qm_description',$v,'',true,'',10,$class='form-control input-sm material_auto',$cssid='',$placeholder='Material',$extras='required autocomplete="off"','',true);?>
                    <div class="srch_results material_results"></div>
                  </td>
                  <td>
                    <?= data_val('qm_cost',$v,'',true,'',6,$class='form-control input-sm mat-inp mat-cost',$cssid='',$placeholder='Cost',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qm_grft',$v,'',true,'',6,$class='form-control input-sm mat-inp mat-qty',$cssid='',$placeholder='Grams/Ft',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td></td>
                  <td>
                    <?= data_val('qm_machcost',$v,'',true,'',6,$class='form-control input-sm mat-inp',$cssid='',$placeholder='Mach Cost',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qm_machspeed',$v,'',true,'',6,$class='form-control input-sm mat-inp',$cssid='',$placeholder='Lb/Hr',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td><span class="mat-ftmin"><?= $qm_calcs['ftmin']; ?></span></td>
                  <td><span class="mat-perc"><?= $qm_calcs['perc']; ?></span>%</td>
                  <td>$<span class="mat-costpart"><?= $qm_calcs['costpt']; ?></span></td>
                  <td><?php if($GLOBALS['action']=="edit") {?><img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete" data-type="quotematerials"><?php } ?></td>
                </tr>
<?php
            $q = "SELECT * FROM quotematerialcolors WHERE qmc_qm_id = {$v['qm_id']}";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($qmc = mysqli_fetch_assoc($r)) {
                $qmc_calcs = getCalcs($qmc['qmc_id'],'qmc',$conn);
                $totcst = $totcst + $qmc_calcs['costpt'];
?>
                <tr class="bottom-border">
                  <td>
                    <?= data_val('qmc_description',$qmc,'',true,'',10,$class='form-control input-sm material_auto',$cssid='',$placeholder='Color',$extras='required autocomplete="off"','',true);?>
                    <div class="srch_results material_results"></div>
                  </td>
                  <td>
                    <?= data_val('qmc_cost',$qmc,'',true,'',6,$class='form-control input-sm mat-inp mat-colorcost mat-cost',$cssid='',$placeholder='Cost',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td></td>
                  <td>
                    <?= data_val('qmc_ldr',$qmc,'',true,'',6,$class='form-control input-sm mat-inp',$cssid='',$placeholder='LDR',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td><span class="mat-perc"><?= $qmc_calcs['perc']; ?></span>%</td>
                  <td>$<span class="mat-costpart"><?= $qmc_calcs['costpt']; ?></span></td>
                  <td></td>
                </tr>
<?php
              } // while
            } else {
?>
                <tr class=" bottom-border">
                  <td><?= data_val('qmc_description',@$qmc,'',true,'',10,$class='form-control input-sm material_auto',$cssid='',$placeholder='Color',$extras='required autocomplete="off"','',true);?>
                    <div class="srch_results material_results"></div></td>
                  <td><?= data_val('qmc_cost',@$qmc,'',true,'',6,$class='form-control input-sm mat-inp mat-colorcost mat-cost',$cssid='',$placeholder='Cost',$extras='required autocomplete="off"','',true);?></td>
                  <td></td>
                  <td><?= data_val('qmc_ldr',@$qmc,'',true,'',6,$class='form-control input-sm mat-inp',$cssid='',$placeholder='LDR',$extras='required autocomplete="off"','',true);?></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                  <td></td>
                </tr>
<?php
            } // ifrows
        } // foreach
        if($GLOBALS['action']=='edit') {
?>
                <tr class="mat-fields">
                  <td><input type="text" class="form-control input-sm material_auto" name="qm_description[]" placeholder="Material" required size=10 autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-cost" name="qm_cost[]" placeholder="Cost" required size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-qty" name="qm_grft[]" placeholder="Grams/Ft" size=6 autocomplete="off"></td>
                  <td></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qm_machcost[]" placeholder="Mach Cost" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qm_machspeed[]" placeholder="Lb/Hr" size=6 autocomplete="off"></td>
                  <td><span class="mat-ftmin"></span></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                  <td></td>
                </tr>
                <tr class="mat-fields bottom-border">
                  <td><input type="text" class="form-control input-sm material_auto" name="qmc_description[]" placeholder="Color" size=10 autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-colorcost mat-cost" name="qmc_cost[]" placeholder="Cost" size=6 autocomplete="off"></td>
                  <td></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qmc_ldr[]" placeholder="LDR" size=6 autocomplete="off"></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                  <td></td>
                </tr>

                <tr><td colspan=8><input type="button" class="btn btn-primary morematerial" value="Add Another Material"></td>
                  <td>$<span class="mat-tot"><?= @$totcst; ?></span></td></tr>

<?php          
        } else {
          echo '<tr><td colspan=8></td><td>$<span class="mat-tot">' . @number_format($totcst,3) . '</span></td></tr>';
        }
      } else { // sizeof

        if($GLOBALS['action']=='edit') {
?>
                <tr class="mat-fields">
                  <td><input type="text" class="form-control input-sm material_auto" name="qm_description[]" placeholder="Material" required size=10 autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-cost" name="qm_cost[]" placeholder="Cost" required size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-qty" name="qm_grft[]" placeholder="Grams/Ft" size=6 autocomplete="off"></td>
                  <td></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qm_machcost[]" placeholder="Mach Cost" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qm_machspeed[]" placeholder="Lb/Hr" size=6 autocomplete="off"></td>
                  <td><span class="mat-ftmin"></span></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                </tr>
                <tr class="mat-fields bottom-border">
                  <td><input type="text" class="form-control input-sm material_auto" name="qmc_description[]" placeholder="Color" size=10 autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-colorcost mat-cost" name="qmc_cost[]" placeholder="Cost" size=6 autocomplete="off"></td>
                  <td></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qmc_ldr[]" placeholder="LDR" size=6 autocomplete="off"></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                </tr>

                <tr><td colspan=8><input type="button" class="btn btn-primary morematerial" value="Add Another Material"></td>
                  <td>$<span class="mat-tot"><?= @$totcst; ?></span></td></tr>

<?php          
        } // if edit
      } // sizeof

?>

<?php
    } else {
?>
                <tr class="mat-fields">
                  <td><input type="text" class="form-control input-sm material_auto" name="qm_description[]" placeholder="Material" required size=10 autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-cost" name="qm_cost[]" placeholder="Cost" required size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-qty" name="qm_grft[]" placeholder="Grams/Ft" size=6 autocomplete="off"></td>
                  <td></td>
                  <td><input type="hidden" class="form-control input-sm mat-inp" name="qm_machcost[]" placeholder="Mach Cost" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qm_machspeed[]" placeholder="Lb/Hr" size=6 autocomplete="off"></td>
                  <td><span class="mat-ftmin"></span></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                </tr>
                <tr class="mat-fields bottom-border">
                  <td><input type="text" class="form-control input-sm material_auto" name="qmc_description[]" placeholder="Color" size=10 autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td><input type="text" class="form-control input-sm mat-inp mat-colorcost mat-cost" name="qmc_cost[]" placeholder="Cost" size=6 autocomplete="off"></td>
                  <td></td>
                  <td><input type="text" class="form-control input-sm mat-inp" name="qmc_ldr[]" placeholder="LDR" size=6 autocomplete="off"></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td><span class="mat-perc"></span>%</td>
                  <td>$<span class="mat-costpart"></span></td>
                </tr>

                <tr><td colspan=8><input type="button" class="btn btn-primary morematerial" value="Add Another Material"></td>
                  <td>$<span class="mat-tot"></span></td></tr>
<?php
    }
?>
              </tbody>
            </table>
          </div>

<!-- ************ EXTRA COSTS ************ -->
          <div class="quote-page">
            <div class="quote-title">Extra Costs</div>
            <table class="table table-striped tableborder table-condensed quote-table">
              <tbody>
                <tr><td>Description</td><td>Calculated By</td><td>Feet per Unit</td><td>Cost per Unit</td><td>Cost/Foot</td></tr>
<?php
    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT * FROM quoteextras WHERE qe_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qe[] = $row;
        }
      }
      $totcst=0;
      if(is_array(@$qe) && sizeof(@$qe)>0) {
        foreach ($qe as $k => $v) {
          $qe_calcs = getCalcs($v['qe_id'],'qe',$conn);
          $totcst = $totcst + $qe_calcs['extra-sub'];

?>
                <tr>
                  <td>
                    <?= data_val('qe_description',$v,'',true,'',20,$class='form-control input-sm material_auto',$cssid='',$placeholder='Tape',$extras='required autocomplete="off"','',true);?><img src="<?=$GLOBALS['base_url'];?>images/info.png" class="infoicon" alt="">
                    <div class="srch_results material_results"></div>
                  </td>
                  <td>
                    <?php //data_val('qe_costtype',$v,array('unit'=>'Unit','foot'=>'Foot','hour'=>'Hour'),true,'',10,$class='form-control input-sm',$cssid='',$placeholder='Tape',$extras='required','',true);?>
                    <?= data_val('qe_costtype',$v,array('unit'=>'Foot'),true,'',10,$class='form-control input-sm',$cssid='',$placeholder='Tape',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qe_unitperunit',$v,'',true,'',6,$class='form-control input-sm extra-inp',$cssid='',$placeholder='Unit/Unit',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qe_costperunit',$v,'',true,'',6,$class='form-control input-sm extra-inp extra-cost',$cssid='',$placeholder='Cost/Unit',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>$<span class="extra-sub"><?php echo $qe_calcs['extra-sub']; ?></span></td>
                </tr>

<?php

        } // foreach
        if($GLOBALS['action']=='edit') {
          echo '<tr class="extra-fields">
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Description" required autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>';
                      /*<option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option>*/
                  echo '</select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-cost" name="qe_costperunit[]" placeholder="Cost" size=6 autocomplete="off"></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>
            <tr><td colspan=4><input type="button" class="btn btn-primary moreextra" value="Add Another Cost" data-it="4"></td><td>$<span class="extra-total">' . @number_format($totcst,3) . '</span></td></tr>';
        } else {
          echo '<tr><td colspan=5>Total: $<span class="extra-total">' . @number_format($totcst,3) . '</span></td></tr>';
        } // action edit
      } else { //sizeof
        if($GLOBALS['action']!='view') {
?>
                <tr>
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Tape" required><img src="<?=$GLOBALS['base_url'];?>images/info.png" class="infoicon">
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>
                     <!--  <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option> -->
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-tape" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off" ></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-tape extra-cost" name="qe_costperunit[]" placeholder="Cost/Foot" size=6 autocomplete="off" ></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>
                <tr>
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Packaging" required autocomplete="off">(I)
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>
                      <!-- <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option> -->
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-box" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off" ></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-box extra-cost" name="qe_costperunit[]" placeholder="Cost/Box" size=6 autocomplete="off" ></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>

                <tr class="extra-fields">
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Description" required autocomplete="off">
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>
                    <!--   <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option> -->
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off" ></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-cost" name="qe_costperunit[]" placeholder="Cost" size=6 autocomplete="off" ></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>

                <tr><td colspan=4><input type="button" class="btn btn-primary moreextra" value="Add Another Cost" data=it=4></td><td>$<span class="extra-total">0</span></td></tr>


<?php
        }
      } // sizeof

    } else {
?>

                <tr>
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Tape" required autocomplete="off" >(I)
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>
<!--                       <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option> -->
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-tape" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-tape extra-cost" name="qe_costperunit[]" placeholder="Cost/Foot" size=6 autocomplete="off"></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>
                <tr>
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Packaging" required autocomplete="off" >(I)
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>
              <!--         <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option> -->
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-box" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-box extra-cost" name="qe_costperunit[]" placeholder="Cost/Box" size=6 autocomplete="off"></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>

                <tr class="extra-fields">
                  <td><input type="text" class="form-control input-sm material_auto" name="qe_description[]" placeholder="Description" required autocomplete="off" >
                    <div class="srch_results material_results"></div></td>
                  <td>
                    <select name="qe_costtype[]" class="form-control input-sm">
                      <option value="unit" selected>Foot</option>
                   <!--    <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option> -->
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm extra-inp" name="qe_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm extra-inp extra-cost" name="qe_costperunit[]" placeholder="Cost" size=6 autocomplete="off"></td>
                  <td>$<span class="extra-sub"></span></td>
                </tr>

                <tr><td colspan=4><input type="button" class="btn btn-primary moreextra" value="Add Another Cost" data=it=4></td><td>$<span class="extra-total"></span></td></tr>
<?php
    }
?>

              </tbody>
            </table>
          </div> <!-- quotes-page (extra) -->



<!-- ************ SECONDARY OPS ************ -->
          <div class="quote-page">
            <div class="quote-title">Secondary Operations</div>
            <table class="table table-striped tableborder table-condensed quote-table">
              <tbody>
                <tr><td>Description</td><td>Calculated By</td><td>Unit per Unit</td><td>Cost per Unit</td><td>Cost/Piece</td></tr>
<?php
    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT * FROM quotesecondaries WHERE qs_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qs[] = $row;
        }
      }
      $totcst=0;
      if(is_array(@$qs) && sizeof(@$qs)>0) {
        foreach ($qs as $k => $v) {
          $qs_calcs = getCalcs($v['qs_id'],'qs',$conn);
          $totcst = $totcst + $qs_calcs['sec-sub'];

?>

                <tr>
                  <td>
                    <?= data_val('qs_description',$v,'',true,'',20,$class='form-control input-sm',$cssid='',$placeholder='Description',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qs_costtype',$v,array('unit'=>'Unit','foot'=>'Foot','hour'=>'Hour'),true,'',10,$class='form-control input-sm',$cssid='',$placeholder='Tape',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qs_unitperunit',$v,'',true,'',6,$class='form-control input-sm sec-inp',$cssid='',$placeholder='Unit/Unit',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>
                    <?= data_val('qs_costperunit',$v,'',true,'',6,$class='form-control input-sm sec-inp',$cssid='',$placeholder='UnCostit/Unit',$extras='required autocomplete="off"','',true);?>
                  </td>
                  <td>$<span class="sec-sub"><?php echo @$qs_calcs['sec-sub']; ?></span></td>
                </tr>
<?php
        }
      }
      if($GLOBALS['action']=='edit') {
?>
                <tr class="sec-fields">
                  <td><input type="text" class="form-control input-sm" name="qs_description[]" placeholder="Description" required autocomplete="off">
                  </td>
                  <td>
                    <select name="qs_costtype[]" class="form-control input-sm">
                      <option value="unit">Unit</option>
                      <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option>
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm sec-inp" name="qs_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm sec-inp" name="qs_costperunit[]" placeholder="Cost/Unit" size=6 autocomplete="off"></td>
                  <td>$<span class="sec-sub"></span></td>
                </tr>
                <tr><td colspan=4><input type="button" class="btn btn-primary moresecondary" value="Add Another Secondary Operation"></td><td>$<span class="sec-total"><?= number_format(@$totcst,3); ?></span></td></tr>

<?php
        }
      } else {
?>
                <tr class="sec-fields">
                  <td><input type="text" class="form-control input-sm" name="qs_description[]" placeholder="Description" required autocomplete="off">
                  </td>
                  <td>
                    <select name="qs_costtype[]" class="form-control input-sm">
                      <option value="unit">Unit</option>
                      <option value="foot" selected>Foot</option>
                      <option value="hour">Hour</option>
                    </select>
                  </td>
                  <td><input type="text" class="form-control input-sm sec-inp" name="qs_unitperunit[]" placeholder="Unit/Unit" size=6 autocomplete="off"></td>
                  <td><input type="text" class="form-control input-sm sec-inp" name="qs_costperunit[]" placeholder="Cost/Unit" size=6 autocomplete="off"></td>
                  <td>$<span class="sec-sub"></span></td>
                </tr>
                <tr><td colspan=4><input type="button" class="btn btn-primary moresecondary" value="Add Another Secondary Operation"></td><td>$<span class="sec-total"><?php
                  if (isset($totcst) && $totcst)
                  echo number_format(@$totcst,3);
                ?></span></td></tr>

<?php        
      }
    
?>
              </tbody>
            </table>
          </div> <!-- quote-page (secondary) -->


<!-- ************ PACKERS ************ -->
          <div class="quote-page">
            <div class="quote-title">Packers</div>
            <table class="table table-striped tableborder table-condensed quote-table">
              <tbody>
                <tr><td>Quantity</td><td>Cost/Foot</td></tr>
<?php
//    if($GLOBALS['action']=='view' || $GLOBALS['action']=='edit') {
      $q = "SELECT * FROM quotepackers WHERE qp_quote_id = ".$GLOBALS['id'];
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $qp[] = $row;
        }
      }
      if(is_array(@$qp) && sizeof(@$qp)>0) {
        $totcst=0;
        foreach ($qp as $k => $v) {
          $qp_calcs = getCalcs($v['qp_id'],'qp',$conn);
        }
      } 


      $ftmin=10000;
      $q = "SELECT * FROM quotematerials WHERE qm_quote_id = $id";
      $r = mysqli_query($conn,$q);
      if(mysqli_num_rows($r)>0) {
        while($row = mysqli_fetch_assoc($r)) {
          $ftm = getCalcs($row['qm_id'],'qm',$conn);
          if($ftm['ftmin']!='' && $ftm['ftmin'] > 0 && $ftm['ftmin']<$ftmin) {
            $ftmin = $ftm['ftmin'];
          }
        }
      }

      $qpall = getCalcs($id,'qp-all',$conn);
      if(@$qpall[0]['qp_quantity']<=1) {
        $qpcost=0;
      } else {
        $qpcost = (20*(@$qpall[0]['qp_quantity']-1)/60/$ftmin);
      }

?>

                <tr>
                  <td>
                    <?= data_val('qp_quantity',@$v,array(1=>1,2=>2,3=>3,4=>4,5=>5,6=>6,7=>7,8=>8,9=>9,10=>10),true,'',20,$class='form-control input-sm qp_quantity',$cssid='',$placeholder='',$extras='required autocomplete="off"','',false);?>
                  </td>
                  <td>$<span class="pack-tot"><?php echo @number_format(abs($qpcost),3); ?></span></td>
                </tr>
<?php        
?>
              </tbody>
            </table>
          </div> <!-- quote-page (packers) -->

<!-- ************  NAV ************ -->
          <div class="quote-nav"><div class="nav-prev"><input type="button" class="btn btn-primary navprev" value="Previous" disabled></div><div class="nav-next"><input type="button" class="btn btn-primary navnext" value="Next"></div></div>
      </div>  <!-- issue!!! -->

<!-- ************ RIGHT COSTS ************ -->
      <div class="col-md-4">
        <div class="boxheader">Costs</div>

<?php
  if($GLOBALS['action']!='add') {
    echo '<div class="q-lengths">';
    $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$GLOBALS['id']} AND ql_deletedate IS NULL ORDER BY ql_length";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      $len = mysqli_num_rows($r)+2;
      $len = 100/($len)-1;
      if($len<10) {
        $len = 10.5;
      }
      echo '<div class="qllength" style="width:' . $len . '%;">12</div>';
      while($row = mysqli_fetch_assoc($r)) {
        $part='';
        $q = "SELECT * FROM parts WHERE part_quote_id = {$GLOBALS['id']} AND part_length = ".(float)$row['ql_length'];
        $r2 = mysqli_query($conn,$q);
        if(mysqli_num_rows($r2)>0) {
          $part='<img src="' . $GLOBALS['base_url'] . 'images/icon-part.png">';
          $part='border-top:3px solid #428bca;';
        }
        echo '<div class="qllength" style="width:' . $len . '%;' . $part . '">' . (float)$row['ql_length'] . '</div>';
      }
    } else {
      $len = 48;
      $part='';
      $q = "SELECT * FROM parts WHERE part_quote_id = {$GLOBALS['id']} AND part_length = 12";
      $r2 = mysqli_query($conn,$q);
      if(mysqli_num_rows($r2)>0) {
        $part='<img src="' . $GLOBALS['base_url'] . 'images/icon-part.png">';
      }
      echo '<div class="qllength" style="width:' . $len . '%;">12' . $part . '</div>';
    }
      echo '<div class="qllength qladd" style="width:' . $len . '%;">+</div>
    </div>';
/*    <div class="qlform"><form action="" method="POST"><input type="hidden" name="ql_quote_id" value="<?=$GLOBALS['id'];?>"><input type="text" class="form-control input-sm" name="ql_length" placeholder="Length (Inches)" size=15><input type="submit" class="btn btn-primary btn-sm" value="Add Length"></form><div class="qlhide">X</div></div> */
?>
    <div class="qlform"><input type="hidden" name="ql_quote_id" value="<?=$GLOBALS['id'];?>"><input type="text" class="form-control input-sm" name="ql_length" placeholder="Length (Inches)" size=15 autocomplete="off"><input type="submit" class="btn btn-primary btn-sm" value="Add Length"><div class="qlhide">X</div></div>
<?php
  }
?>

    </form>
  <div id="costs-table-wrapper">

<?php
  $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$GLOBALS['id']} AND ql_deletedate IS NULL ORDER BY ql_length";
  $rr = mysqli_query($conn,$q);

  $lenary=array(12);
  $lens = array();
  $ary=array();

  if(mysqli_num_rows($rr)>0) {
    while($rrow = mysqli_fetch_assoc($rr)) {
      $lens[] = $rrow;
      $lenary[]=$rrow['ql_length'];
    }
  }

//print_r($quote_calcs);
//print_r($lenary);
  foreach ($lenary as $k => $v) {
    $v = (float)$v;
//echo '<br>HERE: ' . $v;
      /* show 5 quantity summaries/accounting */
      $q = "SELECT DISTINCT qq_quantity, qq_gm, originalprice FROM quotequantities WHERE qq_quote_id = {$GLOBALS['id']} ORDER BY qq_quantity";
      $rq = mysqli_query($conn,$q);
      $qqct = mysqli_num_rows($rq);
      if($qqct<5) {
        $qqct = 5;
      }

?>
            <table class="table table-striped tableborder table-condensed acct-fields" data-length="<?=$v;?>" data-breaks="<?=$qqct;?>">
              <tbody>
                <tr style="font-size:.9em;"><td style="text-align:left;">Tot Ft</td><td style="text-align:left;">Pieces</td><td>Mach Cost</td><td>Cost/Unit</td><td>Cost/Foot</td><td>Sale Price</td></tr>
                <?php 

                  $i=0;
                  if($GLOBALS['action']=='add') {
                    while($i<=5) {

                ?>
                      <tr class="qtyrow" data-it="<?=$i;?>">
                        <td style="text-align:left;">
                          <?= data_val('qq_quantity',@$quote[0],'',true,'',6,$class='form-control qty-field input-sm qty'.$i,$cssid='',$placeholder='Qty',$extras='required autocomplete="off" data-fieldname="qty'.$i.'"','',true);?>
                        </td>
                        <td style="text-align:left;">
                          <span class="qty<?=$i;?>-qtycalc"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['qtycalc'],0);?></span>
                        </td>
                        <td>
                          <?= data_val('qq_gm',@$quote[0],'',true,'',6,$class='form-control input-sm qty-gm qty'.$i.'-gm',$cssid='',$placeholder='GM%',$extras='required autocomplete="off" data-fieldname="gm'.$i.'"','',true);?>%
                        </td>
                        <td><span class="qty<?=$i;?>-costpt"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricee'],3);?></span></td>
                        <td><span class="qty<?=$i;?>-costft"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['costft'],3);?></span></td>
                        <td><span class="qty<?=$i;?>-saleprice"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['salesprice'],3);?></span></td>
                        </tr>
                      <tr class="acct"><td></td><td colspan=4>
                        <table class="table tableborder table-condensed sum-table">
                          <tr><td>Part Weight In Grams</td><td class="quote_partweight"><?= @number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['ptwt'],0); ?></td></tr>
                          <tr><td>Rate In Pounds Per Hour</td><td class="quote_ratelbhr"><?=@$quote_calcs['lbshr'];?></td></tr>
                          <tr><td>Total Pounds:</td><td class="qty<?=$i;?>-lbs"><?=@$quote_calcs['lengths']["$v"]['quantities'][$i]['lbs'];?></td></tr>
                          <tr><td>Feet Per Minute:</td><td class="qty<?=$i;?>-ftmin"><?=@$quote_calcs['lengths']["$v"]['quantities'][$i]['ftmin'];?></td></tr>
                          <tr><td>Parts Per Hour:</td><td class="qty<?=$i;?>-pthr"><?=@$quote_calcs['lengths']["$v"]['pthr'];?></td></tr>
                          <tr><td>Parts Per Minute:</td><td class="qty<?=$i;?>-ptmin"><?=@$quote_calcs['lengths']["$v"]['ptmin'];?></td></tr>
                          <tr><td>Total Hours:</td><td class="qty<?=$i;?>-tothr"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['tothr'],1);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td colspan=2><b>Direct Costs</b></td></tr>
                          <tr><td>Plastic:</td><td class="qty<?=$i;?>-plastic al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['plastic'],2);?></td></tr>
                          <tr><td>Extra:</td><td class="qty<?=$i;?>-extra al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['extra'],2);?></td></tr>
                          <tr><td>Secondary:</td><td class="qty<?=$i;?>-sec al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['sec'],2);?></td></tr>
                          <tr><td>Packers:</td><td class="qty<?=$i;?>-pack al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pack'],2);?></td></tr>
                          <tr class="subtotalsrow"><td><b>Direct Costs Total:</b></td><td class="qty<?=$i;?>-direct al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['direct'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td colspan=2><b>Operating Expense</b></td></tr>
                          <tr><td>Machine Cost:</td><td class="qty<?=$i;?>-machcost al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['machcost'],2);?></td></tr>
                          <tr><td>Set-Up Cost:</td><td class="qty<?=$i;?>-setup al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['setup'],2);?></td></tr>
                          <tr><td>Extra Machine Cost:</td><td class="qty<?=$i;?>-extramach al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['extramach'],2);?></td></tr>
                          <tr class="subtotalsrow"><td><b>Operating Expense Total:</b></td><td class="qty<?=$i;?>-opexp al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['operating'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr class="totalsrow"><td><b>Total Cost:</b></td><td class="qty<?=$i;?>-totalcost al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['totalcost'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td><b>Gross Margin %:</b></td><td class="qty<?=$i;?>-gmp al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['gmp']*100,2);?></td></tr>
                          <tr><td><b>Gross Margin:</b></td><td class="qty<?=$i;?>-gm al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['gm'],2);?></td></tr>
                          <tr><td colspan=2>&nbsp;</td></tr>
                          <tr><td><b>Price/Foot:</b></td><td class="qty<?=$i;?>-pricem al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricem'],3);?></td></tr>
                          <tr><td><b>Cost Each:</b></td><td class="qty<?=$i;?>-pricee al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricee'],3);?></td></tr>
                        </table></td><td colspan=1></td>
                      </tr>

                <?php
                      $i++;
                    }
                  } else {


                    if(mysqli_num_rows($rq)>0) {
                      while($rqrow = mysqli_fetch_assoc($rq)) { 
                        $q = "SELECT GROUP_CONCAT(DISTINCT qq_id
                              SEPARATOR ',') AS qq_id 
                            FROM quotequantities WHERE qq_quote_id = {$GLOBALS['id']} AND qq_quantity = {$rqrow['qq_quantity']}";
                        $rqq = mysqli_query($conn,$q);
                        if(mysqli_num_rows($rqq)>0) {
                          $id_str = mysqli_fetch_assoc($rqq);
                          $id_str = $id_str['qq_id'];
                        }
                        $ex_length = $quote_calcs['lengths']["$v"]['length'];
                        $ary["$ex_length"][] = array(
                            $quote_calcs['lengths']["$v"]['length'], 
                            $rqrow['qq_quantity'], 
                            $quote_calcs['lengths']["$v"]['quantities'][$i]['ptwt'], 
                            '', 
                            $quote[0]['die_number'], 
                            '',
                            @number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['salesprice'],3)
                          );
                  ?>
                        <tr class="qtyrow" data-it="<?=$i;?>" data-id="<?=$id_str;?>">
                          <td style="text-align:left;">
                            <?= data_val('qq_quantity',@$rqrow,'',true,'',6,$class='form-control qty-field input-sm qty'.$i,$cssid='',$placeholder='Qty',$extras='required autocomplete="off" data-fieldname="qty'.$i.'"','',true);?>
                          </td>
                          <td style="text-align:left;">
                            <span class="qty<?=$i;?>-qtycalc"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['qtycalc'],0);?></span>
                          </td>
                          <td>
                            <?= data_val('qq_gm',@$rqrow,'',true,'',6,$class='form-control input-sm qty-gm qty'.$i.'-gm',$cssid='',$placeholder='GM%',$extras='required autocomplete="off" data-fieldname="gm'.$i.'" ','',true);?>%
                          </td>
                          <td><span class="qty<?=$i;?>-costpt"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricee'],3);?></span></td>
                          <td><span class="qty<?=$i;?>-costft"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['costft'],3);?></span></td>
                          <!-- <td><span class="qty<?=$i;?>-saleprice"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['salesprice'],3);?></span></td> -->
                          <?php
                            $tooltip = '';
                            if(number_format($rqrow['originalprice'] ?? 0,3)!=number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['salesprice']*$quote_calcs['lengths']["$v"]['length']/12,3) && $rqrow['originalprice'] > 0) {
                              $tooltip = 'data-toggle="tooltip" data-placement="top" title="Original Price $'. number_format($rqrow['originalprice']*$quote_calcs['lengths']["$v"]['length']/12,4).'"';
                            }
                          ?>

                          <td <?php echo $tooltip;?>><?= data_val('salesprice',@$quote_calcs['lengths']["$v"]['quantities'][$i],'number',true,'',6,$class='form-control input-sm qty-salesprice qty'.$i.'-salesprice',$cssid='',$placeholder='',$extras='required autocomplete="off" style="width:100px;" data-fieldname="salesprice'.$i.'" readonly','',true, false, $digits = 3);?>
                            <?php
                              if(number_format($rqrow['originalprice']??0,3)!=number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['salesprice']*$quote_calcs['lengths']["$v"]['length']/12,3) && $rqrow['originalprice'] > 0) {
                                echo '&#9432;';
                              }
                            ?>
                          </td>
                        </tr>
                        <tr class="acct" data-id="<?=$id_str;?>" data-name="" data-table="quotequantities"><td></td><td colspan=4>
                          <table class="table tableborder table-condensed sum-table">
                            <tr><td>Part Weight In Grams</td><td class="quote_partweight"><?= @number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['ptwt'],0); ?></td></tr>
                            <tr><td>Rate In Pounds Per Hour</td><td class="quote_ratelbhr"><?=@$quote_calcs['lbshr'];?></td></tr>
                            <tr><td>Total Pounds:</td><td class="qty<?=$i;?>-lbs"><?=@$quote_calcs['lengths']["$v"]['quantities'][$i]['lbs'];?></td></tr>
                            <tr><td>Feet Per Minute:</td><td class="qty<?=$i;?>-ftmin"><?=@$quote_calcs['lengths']["$v"]['quantities'][$i]['ftmin'];?></td></tr>
                            <tr><td>Parts Per Hour:</td><td class="qty<?=$i;?>-pthr"><?=@$quote_calcs['lengths']["$v"]['pthr'];?></td></tr>
                            <tr><td>Parts Per Minute:</td><td class="qty<?=$i;?>-ptmin"><?=@$quote_calcs['lengths']["$v"]['ptmin'];?></td></tr>
                            <tr><td>Total Hours:</td><td class="qty<?=$i;?>-tothr"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['tothr'],1);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td colspan=2><b>Direct Costs</b></td></tr>
                            <tr><td>Plastic:</td><td class="qty<?=$i;?>-plastic al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['plastic'],2);?></td></tr>
                            <tr><td>Extra:</td><td class="qty<?=$i;?>-extra al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['extra'],2);?></td></tr>
                            <tr><td>Secondary:</td><td class="qty<?=$i;?>-sec al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['sec'],2);?></td></tr>
                            <tr><td>Packers:</td><td class="qty<?=$i;?>-pack al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pack'],2);?></td></tr>
                            <tr class="subtotalsrow"><td><b>Direct Costs Total:</b></td><td class="qty<?=$i;?>-direct al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['direct'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td colspan=2><b>Operating Expense</b></td></tr>
                            <tr><td>Machine Cost:</td><td class="qty<?=$i;?>-machcost al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['machcost'],2);?></td></tr>
                            <tr><td>Set-Up Cost:</td><td class="qty<?=$i;?>-setup al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['setup'],2);?></td></tr>
                            <tr><td>Extra Machine Cost:</td><td class="qty<?=$i;?>-extramach al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['extramach'],2);?></td></tr>
                            <tr class="subtotalsrow"><td><b>Operating Expense Total:</b></td><td class="qty<?=$i;?>-opexp al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['operating'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr class="totalsrow"><td><b>Total Cost:</b></td><td class="qty<?=$i;?>-totalcost al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['totalcost'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td><b>Gross Margin %:</b></td><td class="qty<?=$i;?>-gmp al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['gmp']*100,2);?></td></tr>
                            <tr><td><b>Gross Margin:</b></td><td class="qty<?=$i;?>-gm al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['gm'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td><b>Price/Foot:</b></td><td class="qty<?=$i;?>-pricem al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricem'],3);?></td></tr>
                            <tr><td><b>Cost Each:</b></td><td class="qty<?=$i;?>-pricee al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricee'],3);?></td></tr>
                          </table></td><td colspan=1 valign="top" style="vertical-align: top;"><img src="<?=$GLOBALS['base_url'];?>images/minus.png" class="delete" title="Delete" data-type="quotequantities"></td>
                        </tr>

                  <?php
                        $i++;
                      } // while mysql
                    } // if mysql
                  } // else

                  if($GLOBALS['action']=='edit' && $i<=5 ) {

                  ?>
                        <tr class="qtyrow" data-it="<?=$i;?>">
                          <td style="text-align:left;">
                            <?= data_val('qq_quantity',@$rqrow,'',true,'',6,$class='form-control qty-field input-sm qty'.$i,$cssid='',$placeholder='Qty',$extras='required autocomplete="off" data-fieldname="qty'.$i.'"','',true);?>
                          </td>
                          <td style="text-align:left;">
                            <span class="qty<?=$i;?>-qtycalc"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['qtycalc'],0);?></span>
                          </td>
                          <td>
                            <?= data_val('qq_gm',@$rqrow,'',true,'',6,$class='form-control input-sm qty-gm qty'.$i.'-gm',$cssid='',$placeholder='GM%',$extras='required autocomplete="off" data-fieldname="gm'.$i.'"','',true);?>%
                          </td>
                          <td><span class="qty<?=$i;?>-costpt"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricee'],3);?></span></td>
                          <td><span class="qty<?=$i;?>-costft"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['costft'],3);?></span></td>
                          <td><span class="qty<?=$i;?>-saleprice"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['salesprice'],3);?></span></td>
                          </tr>
                        <tr class="acct"><td></td><td colspan=4>
                          <table class="table tableborder table-condensed sum-table">
                            <tr><td>Part Weight In Grams</td><td class="quote_partweight"><?= @number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['ptwt'],0); ?></td></tr>
                            <tr><td>Rate In Pounds Per Hour</td><td class="quote_ratelbhr"><?=@$quote_calcs['lbshr'];?></td></tr>
                            <tr><td>Total Pounds:</td><td class="qty<?=$i;?>-lbs"><?=@$quote_calcs['lengths']["$v"]['quantities'][$i]['lbs'];?></td></tr>
                            <tr><td>Feet Per Minute:</td><td class="qty<?=$i;?>-ftmin"><?=@$quote_calcs['lengths']["$v"]['quantities'][$i]['ftmin'];?></td></tr>
                            <tr><td>Parts Per Hour:</td><td class="qty<?=$i;?>-pthr"><?=@$quote_calcs['lengths']["$v"]['pthr'];?></td></tr>
                            <tr><td>Parts Per Minute:</td><td class="qty<?=$i;?>-ptmin"><?=@$quote_calcs['lengths']["$v"]['ptmin'];?></td></tr>
                            <tr><td>Total Hours:</td><td class="qty<?=$i;?>-tothr"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['tothr'],1);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td colspan=2><b>Direct Costs</b></td></tr>
                            <tr><td>Plastic:</td><td class="qty<?=$i;?>-plastic al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['plastic'],2);?></td></tr>
                            <tr><td>Extra:</td><td class="qty<?=$i;?>-extra al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['extra'],2);?></td></tr>
                            <tr><td>Secondary:</td><td class="qty<?=$i;?>-sec al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['sec'],2);?></td></tr>
                            <tr><td>Packers:</td><td class="qty<?=$i;?>-pack al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pack'],2);?></td></tr>
                            <tr class="subtotalsrow"><td><b>Direct Costs Total:</b></td><td class="qty<?=$i;?>-direct al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['direct'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td colspan=2><b>Operating Expense</b></td></tr>
                            <tr><td>Machine Cost:</td><td class="qty<?=$i;?>-machcost al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['machcost'],2);?></td></tr>
                            <tr><td>Set-Up Cost:</td><td class="qty<?=$i;?>-setup al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['setup'],2);?></td></tr>
                            <tr><td>Extra Machine Cost:</td><td class="qty<?=$i;?>-extramach al-right"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['extramach'],2);?></td></tr>
                            <tr class="subtotalsrow"><td><b>Operating Expense Total:</b></td><td class="qty<?=$i;?>-opexp al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['operating'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr class="totalsrow"><td><b>Total Cost:</b></td><td class="qty<?=$i;?>-totalcost al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['totalcost'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td><b>Gross Margin %:</b></td><td class="qty<?=$i;?>-gmp al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['gmp']*100,2);?></td></tr>
                            <tr><td><b>Gross Margin:</b></td><td class="qty<?=$i;?>-gm al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['gm'],2);?></td></tr>
                            <tr><td colspan=2>&nbsp;</td></tr>
                            <tr><td><b>Price/Foot:</b></td><td class="qty<?=$i;?>-pricem al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricem'],3);?></td></tr>
                            <tr><td><b>Cost Each:</b></td><td class="qty<?=$i;?>-pricee al-right emph"><?=@number_format($quote_calcs['lengths']["$v"]['quantities'][$i]['pricee'],3);?></td></tr>
                          </table></td><td colspan=1></td>
                        </tr>

                  <?php

                  }
                  $z=1;
                  if($v!='12') {
                    $z = $k-1;
                  }
                  $checked = '';
                  if(@$lens[$z]['ql_quoteform']==1) {
                    $checked = 'checked';
                  }
                  if($k>0) { // don't show on 12" length
?>
                    <tr><td colspan="4"><label>Display on Quote Form <input type="checkbox" class="lengthonquoteform" name="lengthonquoteform" data-length="<?=$v;?>" data-id="<?=$lens[$z]['ql_id'];?>" <?= $checked; ?>></label></td></tr>
<?php
                  }
                  $q = "SELECT * FROM parts WHERE part_quote_id = {$GLOBALS['id']} AND part_deletedate IS NULL AND part_length = ".(float)$v;
//echo $q;
                  $r2 = mysqli_query($conn,$q);
                  if(mysqli_num_rows($r2)==0) {

                    if($GLOBALS['id']>0 && $GLOBALS['action']!='edit') {
                ?>
                    <tr><td colspan=6> <input type="button" value="Create Part" class="creatept btn btn-success btn-sm" data-length="<?=$v;?>" data-id="<?=$GLOBALS['id'];?>">
                      <?php if($v!='12') {
                        $z = $k-1;
                      ?>
                      <br><br><input type="button" value="Delete" class="dellength btn btn-danger btn-sm" data-length="<?=$v;?>" data-id="<?=$lens[$z]['ql_id'];?>" data-table="length" data-type="length" data-name="<?=$v;?> inch length"></td></tr>
                      <?php  
                      }
                      ?>
                    
                <?php
                    }
                  } else {
                    
                ?>
                  <tr><td colspan=6> <input type="button" value="Create Part" class="creatept btn btn-success btn-sm" data-length="<?=$v;?>" data-id="<?=$GLOBALS['id'];?>"></td></tr>
                  <tr><td colspan=6>
                  <?php
                    while($p = mysqli_fetch_assoc($r2)) {
                      echo '<a href="' . $GLOBALS['base_url'] . 'part/view/' . $p['part_id'] . '">IP Part ' . $p['part_number'] . ' | Cust Part ' . $p['part_custpartno'] . '</a><br>';
                      if($p['part_length']!=12) {
                        foreach ($ary["$ex_length"] as $k => $v) {
                          $ary["$ex_length"][$k][3] = $p['part_number'];
                          $ary["$ex_length"][$k][5] = $p['part_custpartno'];
                        }
                      }
                    }
                  ?>
                  </td></tr>
                <?php
                  }

                ?>
              </tbody>
            </table>
<?php

  }

          if($GLOBALS['action']!='view') {
          ?>
          <table class="table table-condensed table-bordered">
          <tr><td colspan=6 style="text-align:left"><span class="addpricebreak">Add Price Break</span></td></tr>
          <?php if($GLOBALS['action']=='edit') { ?>
          <tr><td colspan=6 style="text-align:left">
            <div class="form-check form-check-inline" data-toggle="tooltip" data-placement="top" title="Edit price or costs to calculate new margin.">
              <input class="form-check-input" type="radio" name="lock" id="lockmargin" value="price">
              <label class="form-check-label" for="lockmargin">Change Margin</label>
            </div>
            <div class="form-check form-check-inline" data-toggle="tooltip" data-placement="top" title="Edit costs or margin to calculate a new sales price.">
              <input class="form-check-input" type="radio" name="lock" id="lockprice" value="margin" checked>
              <label class="form-check-label" for="lockprice">Preserve Margin</label>
            </div> 
            </td></tr>
          <?php } ?>
          </table>
          <?php
            }


?>
</div> <!-- costs-table-wrapper -->
        <?php

//print_r($ary);

        // check parts/create part/create die logic
        // check add price breaks in add/edit

          if($GLOBALS['action']=='edit') {
            echo '<div class="rightbuttons"><input type="button" value="Update Calculations" class="updcalc btn btn-primary btn-sm"> <input type="button" value="Cancel" class="rtbtn btn btn-primary btn-sm" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/view/'.$quote[0]['quote_id'].'\'">
              <input type="button" value="Save Revision" class="saveqt btn btn-primary btn-sm"> </div>';
          } elseif($GLOBALS['action']=='add') {
            echo '<div class="rightbuttons"><input type="button" value="Update Calculations" class="updcalc btn btn-primary btn-sm"> <input type="button" value="Save Quote" class="rtbtn saveqt btn btn-primary btn-sm"></div>';
          } else {
            echo '<div class="rightbuttons"><input type="button" value="Edit Quote" class="btn btn-primary btn-sm" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/edit/'.$quote[0]['quote_id'].'\'"> ';
            if($quote[0]['quote_die_id']==0) {
              echo '<a href="#diefrm" class="fb"><input type="button" value="Create Die" class="btn btn-info createdie btn-sm"></a>';
              
            }
            echo '<form action="../../includes/export.php" method="POST" class="float-right" target="_blank">
              <input type="hidden" name="results" value=\'' . json_encode($ary, JSON_HEX_QUOT | JSON_HEX_APOS) . '\'>
              <input type="hidden" name="header" value="">
              <input type="hidden" name="rpttype" value="quote-calcs">
              <input type="hidden" name="filename" value="Quote Costs #'.$id.' - '.str_replace(",", " ", $quote[0]['client_customername']) .' - ' . date('Y-m-d') . '">

              <button type="submit" class="float-right btn-sm btn btn-secondary">Export Costs</button></form></div>';
          }

        ?>

        <?php
          if($GLOBALS['action']!='add') {
            do_documentcenter('quote',$GLOBALS['id'],3,$conn);
          }
        ?>
<?php
  if(@$quote[0]['quote_revno']>0) {
    $q = "SELECT * 
      FROM quotes 
      JOIN users ON user_id = quote_createdby
      WHERE quote_parent_id = {$quote[0]['quote_parent_id']} 
      ORDER BY quote_revno";
    $r = mysqli_query($conn,$q);
    if(mysqli_num_rows($r)>0) {
      echo '<br><br><div class="boxheader">Previous Revisions</div>
        <table class="table table-striped tableborder table-hover table-condensed">
              <tbody>
              <tr><td>Revision No</td><td>Date</td><td>User</td></tr>';

      while($row = mysqli_fetch_assoc($r)) {
        if($row['quote_id']!=$GLOBALS['id']) {
          echo '<tr onclick="location.href=\''.$GLOBALS['base_url'].'quotes/view/'.$row['quote_id'].'\'"><td>R' . $row['quote_revno'] . '</td><td>' . date('n/j/Y g:ia',strtotime($row['quote_created'])) . '</td><td>' . $row['user_first'] .' </td></tr>';
        }
      }
      echo '</tbody></table>';
    }
  }
?>
            
      </div>
    </div>

    <div id="diefrm" class="diefrm" style="display:none;">
      <form action="#" method="post">
        <input type="text" name="die_number" placeholder="Die Number" class="form-control input-sm">
        <textarea name="die_description" placeholder="Description" class="form-control input-sm"></textarea>
        <input type="submit" class="form-control btn btn-primary btn-sm savediebtn" value="Save Die">
      </form>
    </div>
    
<?php


  } else {
?>
      <div class="row">
        <div class="col-md-12">
          <div class="boxheader">Quotes<span class="icon-grp"><a href="<?=$GLOBALS['base_url'];?>quotes/add/"><img src="<?=$GLOBALS['base_url'];?>images/plus.png"></a></span></div>
<?php
    $q = "SELECT *, (SELECT quote_revno FROM quotes q1 WHERE q1.quote_parent_id = q.quote_id ORDER BY q1.quote_revno DESC LIMIT 1) AS revno, 
    (SELECT quote_description FROM quotes q2 WHERE q2.quote_parent_id = q.quote_id ORDER BY q2.quote_revno DESC LIMIT 1) AS newdesc, 
    (SELECT quote_id FROM quotes q1 WHERE q1.quote_parent_id = q.quote_id ORDER BY q1.quote_revno DESC LIMIT 1) AS id
      FROM quotes q
      JOIN clients ON client_id = quote_client_id 
      JOIN users ON user_id = quote_createdby 
      LEFT OUTER JOIN dies ON die_id = quote_die_id
      WHERE quote_revno = 0 
      ORDER BY quote_created DESC";
    $r = mysqli_query($conn,$q);
//echo $q;
    if(mysqli_num_rows($r)>0) {
      echo '<table class="table tableborder table-striped table-hover table-condensed">
        <tr><th>Quote No</th><th>Customer</th><th>Die No</th><th>Description</th><th>Revision</th><th>Date</th><th>User</th><th>Actions</th></tr>';
      while($row = mysqli_fetch_assoc($r)) {
        $dieno = $row['quote_die_id']==0?'':$row['die_number'];
        $qtid = $row['quote_id'];
        if($row['id']!='') {
          $qtid = $row['id'];
        }
        $rev = '';
        if($row['revno']!='') {
          $rev = 'R'.$row['revno'];
        }

        echo '<tr class="pointer" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/view/'.$qtid.'\'" data-id="' . $row['quote_id'] . '">
          <td>' . $row['quote_id'] . '</td>
          <td>' . $row['client_customername'] . '</td><td>' . $dieno . '</td><td>' . $row['newdesc'] . '</td><td>' . $rev . '</td><td>' . 
          date('n-j-Y g:ia',strtotime($row['quote_created'])) . '</td><td>' . $row['user_first'] . '</td>
          <td class="actionstd">
            <button type="button" class="btn btn-default btn-sm actionbtn" aria-label="Edit Quote" onclick="location.href=\''.$GLOBALS['base_url'].'quotes/edit/'.$qtid.'\'">
              <img src="' . $GLOBALS['base_url'] . 'images/edit.png" title="Edit Quote" alt="">
            </button>
            <a class="quotepreview" data-fancybox-type="iframe" href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'/?preview=true">
              <button type="button" class="btn btn-default btn-sm">
                <img src="' . $GLOBALS['base_url'] . 'images/preview.png" title="Single Sheet" alt="">
              </button>
            </a>

            <a href="'.$GLOBALS['base_url'].'quote-form/view/'.$qtid.'"><button type="button" class="btn btn-default btn-sm createpdf" data-href="">
              <img src="' . $GLOBALS['base_url'] . 'images/pdf.png" title="Create PDF" alt="">
            </button></a>
          </td></tr>';
      }
      echo '</table>';
    }
    echo '</div>
    </div>';
  }
?>
<?php
  include_once('./includes/footer.php');
?>
