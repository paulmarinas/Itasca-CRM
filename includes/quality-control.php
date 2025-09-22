<?php

  if(@$_GET['audit']) {

    $q = "SELECT * FROM qc_appearance WHERE qc_a_part_id IS NULL AND IP_PN <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM parts WHERE part_number LIKE '%{$row['IP_PN']}%'";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_appearance SET qc_a_part_id = {$rrow['part_id']} WHERE qc_a_id = {$row['qc_a_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }
    $q = "SELECT * FROM qc_appearance WHERE qc_a_die_id IS NULL AND TOOL_NO <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM dies WHERE die_number LIKE '%{$row['TOOL_NO']}%'";
//echo $q.'<br>';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_appearance SET qc_a_die_id = {$rrow['die_id']} WHERE qc_a_id = {$row['qc_a_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }

    $q = "SELECT * FROM qc_bow WHERE qc_b_part_id IS NULL AND IP_PN <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM parts WHERE part_number LIKE '%{$row['IP_PN']}%'";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_bow SET qc_b_part_id = {$rrow['part_id']} WHERE qc_b_id = {$row['qc_b_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }
    $q = "SELECT * FROM qc_bow WHERE qc_b_die_id IS NULL AND TOOL_NO <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM dies WHERE die_number LIKE '%{$row['TOOL_NO']}%'";
//echo $q.'<br>';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_bow SET qc_b_die_id = {$rrow['die_id']} WHERE qc_b_id = {$row['qc_b_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }


    $q = "SELECT * FROM qc_fitfunction WHERE qc_ff_part_id IS NULL AND IP_PN <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM parts WHERE part_number LIKE '%{$row['IP_PN']}%'";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_fitfunction SET qc_ff_part_id = {$rrow['part_id']} WHERE qc_ff_id = {$row['qc_ff_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }
    $q = "SELECT * FROM qc_fitfunction WHERE qc_ff_die_id IS NULL AND TOOL_NO <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM dies WHERE die_number LIKE '%{$row['TOOL_NO']}%'";
//echo $q.'<br>';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_fitfunction SET qc_ff_die_id = {$rrow['die_id']} WHERE qc_ff_id = {$row['qc_ff_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }


    $q = "SELECT * FROM qc_length WHERE qc_l_part_id IS NULL AND IP_PN <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM parts WHERE part_number LIKE '%{$row['IP_PN']}%'";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_length SET qc_l_part_id = {$rrow['part_id']} WHERE qc_l_id = {$row['qc_l_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }


    $q = "SELECT * FROM qc_profile WHERE qc_p_part_id IS NULL AND IP_PN <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM parts WHERE part_number LIKE '%{$row['IP_PN']}%'";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_profile SET qc_p_part_id = {$rrow['part_id']} WHERE qc_p_id = {$row['qc_p_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }
    $q = "SELECT * FROM qc_profile WHERE qc_p_die_id IS NULL AND TOOL_NO <> ''";
    $r = mysqli_query($conn,$q);
echo $q.'<br>';
    if(mysqli_num_rows($r)>0) {
      while($row = mysqli_fetch_assoc($r)) {
        $q = "SELECT * FROM dies WHERE die_number LIKE '%{$row['TOOL_NO']}%'";
//echo $q.'<br>';
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $q = "UPDATE qc_profile SET qc_p_die_id = {$rrow['die_id']} WHERE qc_p_id = {$row['qc_p_id']}";
echo $q.'<br>';
            $rrr = mysqli_query($conn,$q);
          }
        }
      }
    }


  }




          $qc_len = array();
          $qc_app = array();
          $qc_bow = array();
          $qc_ff = array();
          $qc_pro = array();
          $qc_ff_img = array();
          $qc_color = array();

          $q = "SELECT * FROM qc_length WHERE qc_l_part_id = $id";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qclen = mysqli_fetch_assoc($r)) {
              $qc_len[] = $qclen;
            }
          }


          $q = "SELECT * FROM qc_appearance WHERE qc_a_part_id = $id ORDER BY TAB";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qcapp = mysqli_fetch_assoc($r)) {
              $qc_app[] = $qcapp;
            }
          }
          if(sizeof($qc_app)==0 && $part['die_id']!='') {
            $q = "SELECT * FROM qc_appearance WHERE qc_a_die_id = '".$part['die_id']."' ORDER BY TAB";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($qcapp = mysqli_fetch_assoc($r)) {
                $qc_app[] = $qcapp;
              }
            }
          }          

          $q = "SELECT * FROM qc_bow WHERE qc_b_part_id = $id";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qcbow = mysqli_fetch_assoc($r)) {
              $qc_bow[] = $qcbow;
            }
          }

          $q = "SELECT * FROM qc_fitfunction WHERE qc_ff_part_id = $id AND ff_deletedate IS NULL";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qcff = mysqli_fetch_assoc($r)) {
              $qc_ff[] = $qcff;
            }
          }
          if(sizeof($qc_ff)==0 && $part['die_id']!='') {
            $q = "SELECT * FROM qc_fitfunction WHERE qc_ff_die_id = '".$part['die_id']."' AND IP_PN = '' AND ff_deletedate IS NULL";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($qcff = mysqli_fetch_assoc($r)) {
                $qc_ff[] = $qcff;
              }
            }
          }


          $q = "SELECT * FROM qc_fitfunction_images WHERE qc_ff_img_part_id = $id";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qcff = mysqli_fetch_assoc($r)) {
              $qc_ff_img[] = $qcff;
            }
          }

          if(sizeof($qc_ff_img)==0 && $part['die_id']!='') {
            $q = "SELECT * FROM qc_fitfunction_images WHERE qc_ff_img_die_id = {$part['die_id']}";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($qcff = mysqli_fetch_assoc($r)) {
                $qc_ff_img[] = $qcff;
              }
            }

          }

//print_r($qc_ff_img);

          $q = "SELECT * FROM qc_profile WHERE qc_p_part_id = $id";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qcpro = mysqli_fetch_assoc($r)) {
              $qc_pro[] = $qcpro;
            }
          }
          if(sizeof($qc_pro)==0 && $part['die_id']!='') {
            $q = "SELECT * FROM qc_profile WHERE qc_p_die_id = '".$part['die_id']."' AND qc_p_part_id = ''";
            $r = mysqli_query($conn,$q);
            if(mysqli_num_rows($r)>0) {
              while($qcpro = mysqli_fetch_assoc($r)) {
                $qc_pro[] = $qcpro;
              }
            }
          }

          $q = "SELECT * FROM qc_color WHERE qc_c_part_id = $id";
          $r = mysqli_query($conn,$q);
          if(mysqli_num_rows($r)>0) {
            while($qccol = mysqli_fetch_assoc($r)) {
              $qc_color[] = $qccol;
            }
          }
//print_r($qc_color);
        ?>

        <div class="col-12">
          <div class="boxheader">Quality Control</div>
          <div class="row text-center no-gutters">
            <div class="col"><a class="qb_btn" data-toggle="collapse" href="#qc_length" role="button" aria-expanded="false" aria-controls="qc_length">Length</a></div>
            <div class="col"><a class="qb_btn" data-toggle="collapse" href="#qc_appearance" role="button" aria-expanded="false" aria-controls="qc_appearance">Appearance</a></div>
            <div class="col"><a class="qb_btn" data-toggle="collapse" href="#qc_bow" role="button" aria-expanded="false" aria-controls="qc_bow">Bow</a></div>
            <div class="col"><a class="qb_btn" data-toggle="collapse" href="#qc_ff" role="button" aria-expanded="false" aria-controls="qc_ff">Fit & Function</a></div>
            <div class="col"><a class="qb_btn" data-toggle="collapse" href="#qc_pro" role="button" aria-expanded="false" aria-controls="qc_pro">Profile</a></div>
            <div class="col"><a class="qb_btn" data-toggle="collapse" href="#qc_color" role="button" aria-expanded="false" aria-controls="qc_color">Color</a></div>
          </div>

          <div class="row">
            <div class="col">


              <div class="collapse multi-collapse" id="qc_length">
                <div class="row py-2 no-gutters px-2 bg-light mt-2 small">
                  <div class="col-6 font-weight-medium bb-light">
                    Print Spec Length:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['SPEC_NOM'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Print Spec Tolerance:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['SPEC_TOL'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Print Spec Units:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['SPEC_UNITS'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    IP Spec Length:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CC_NOM'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    IP Spec Tolerance:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CC_TOL'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    IP Spec Units:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CC_UNITS'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Hot Reading Shrinkage:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['SHRINK'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Use:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['ACT_SPEC']==1?'Print Spec':'IP Spec';?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Length Gauge:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['L_GAGE'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Critical:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CRITICAL']==1?'<strong class="text-danger">Yes</strong>':'No';?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Notes:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['NOTES'];?>
                  </div>
                </div>

                <div class="row py-2 no-gutters px-2 bg-light mt-2 small">
                  <div class="col-6 font-weight-medium bb-light">
                    Cut Angle Nom:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CANOM'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Cut Angle Green:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CAGMIN'];?> / <?php echo @$qc_len[0]['CAGMAX'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Cut Angle Yellow:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CAYMIN'];?> / <?php echo @$qc_len[0]['CAYMAX'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Cut Angle Gauge:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CA_GAGE'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Critical:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CACRITICAL']==1?'<strong class="text-danger">Yes</strong>':'No';?>
                  </div>
                </div>

                <div class="row py-2 no-gutters px-2 bg-light mt-2 small">
                  <div class="col-6 font-weight-medium bb-light">
                    Cut Quality Green:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CQGMAX'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Cut Quality Yellow:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CQYMAX'];?>
                  </div>
                  <div class="col-6 font-weight-medium bb-light">
                    Critical:
                  </div>
                  <div class="col-6 bb-light">
                    <?php echo @$qc_len[0]['CQCRITICAL']==1?'<strong class="text-danger">Yes</strong>':'No';?>
                  </div>
                </div>

                <div class="row mt-2">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit_length">
                      Edit
                    </button>
                  </div>
                </div>
              </div>



              <div class="collapse multi-collapse" id="qc_appearance">
                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <?php
                    foreach ($qc_app as $k => $v) {

                  ?>
                      <div class="col-12 bb-light row">
                        <div class="col-12 font-weight-bold">
                            <?php
                            /*
                              if(strpos($v['TAB'], 'C')>-1) {
                                echo 'Color/Clarity';
                              } elseif(strpos($v['TAB'], 'M')>-1) {
                                echo 'Mechanical Conditions';
                              } elseif(strpos($v['TAB'], 'V')>-1) {
                                echo 'Visual Conditions';
                              } elseif(strpos($v['TAB'], 'F')>-1) {
                                echo 'Finishing Conditions';
                              }
                              */
                            ?>
                            <?= $v['Category'];?>:
                        </div>
                        <div class="row col-12 small pl-4">
                          <div class="col flex-grow-0 text-nowrap font-weight-medium">
                            <?= $v['TAB'];?>:
                          </div>
                          <div class="col flex-grow-1">
                            <?php echo @$v['APP_CHAR'];?>
                          </div>
                        </div>
                        <div class="row col-12 small pl-4">
                          <div class="col flex-grow-0 font-weight-medium">
                            Method:
                          </div>
                          <div class="col ">
                            <?php echo @$v['CH_METHOD'];?>
                          </div>
                        </div>

                        <div class="row col-12 small pl-4">
                          <div class="col">
                            <span class="font-weight-medium">Sample Size:</span> <?php echo @$v['CHAR_SS'];?>
                          </div>
                          <div class="col ">
                            <span class="font-weight-medium">Surface:</span> <?php echo @$v['CHAR_SURF'];?>
                          </div>
                          <div class="col ">
                            <span class="font-weight-medium">Record:</span> <?php echo @$v['CHAR_REC'];?>
                          </div>
                        </div>

                        <div class="row col-12 small pl-4">
                          <div class="col text-nowrap">
                            <span class="font-weight-medium">Y min:</span> <?php echo @$v['YMIN'];?>
                          </div>
                          <div class="col text-nowrap">
                            <span class="font-weight-medium">G min:</span> <?php echo @$v['GMIN'];?>
                          </div>
                          <div class="col text-nowrap">
                            <span class="font-weight-medium">Nom:</span> <?php echo @$v['NOM'];?>
                          </div>
                          <div class="col text-nowrap">
                            <span class="font-weight-medium">G max:</span> <?php echo @$v['GMAX'];?>
                          </div>
                          <div class="col text-nowrap">
                            <span class="font-weight-medium">Y max:</span> <?php echo @$v['YMAX'];?>
                          </div>
                        </div>
                        <div class="row col-12 small pl-4">
                          <div class="col text-nowrap">
                            <span class="font-weight-medium">Description:</span> <?php echo @$v['Description'];?>
                          </div>
                          <div class="col text-nowrap">
                            <?php if($v['Image']!='') {
                              echo '<img src="../../uploads/quality_control/'.$v['Image'].'" style="max-width:100%">';
                            }
                            ?>
                          </div>
                        </div>

                      </div>
                  <?php
                    }
                  ?>

                <div class="row mt-2">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit_appearance">
                      Edit
                    </button>
                  </div>
                </div>
              </div>
            </div>


              <div class="collapse multi-collapse" id="qc_bow">
                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <div class="col-12 bb-light pb-3">
                    <span class="small"><strong>Length:</strong> <?= @$qc_bow[0]['WO'];?></span>
                  </div>
                  <?php
                    foreach ($qc_bow as $k => $v) {
                      $i = 1;
                      while($i <= 4) {
                        if($v['B'.$i]==1 || $v['B'.$i.'_ORIENT']!='' || $v['B'.$i.'_REFSURF']!='') {
                  ?>
                      <div class="col-7 row no-gutters py-2">
                        <div class="col-12 bb-light row no-gutters">
                          <div class="col-12 font-weight-bold">
                            Bow <?= $i;?>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 text-nowrap font-weight-medium">
                              Surface: 
                            </div>
                            <div class="col flex-grow-1">
                              <?php echo @$v['B'.$i.'_REFSURF'];?>
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 text-nowrap font-weight-medium">
                              Orientation Surface: 
                            </div>
                            <div class="col flex-grow-1">
                              <?php echo @$v['B'.$i.'_ORIENT'];?>
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 text-nowrap font-weight-medium">
                              Orientation Direction: 
                            </div>
                            <div class="col flex-grow-1">
                              <?php echo @$v['B'.$i.'_ODIR'];?>
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 font-weight-medium">
                              Pieces:
                            </div>
                            <div class="col ">
                              <?php echo @$v['B'.$i.'_ONEPC'];?>
                            </div>
                          </div>
                          <?php
                            if(@$v['B'.$i.'_ONEPC']==1) {
                          ?>
                              <div class="row col-12 small pl-4">
                                <div class="col flex-grow-0 font-weight-medium">
                                  Side:
                                </div>
                                <div class="col ">
                                  <?php echo @$v['B'.$i.'_SIDE']=='2'?'Top':'Side';?>
                                </div>
                              </div>

                          <?php
                            }
                          ?>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 font-weight-medium text-nowrap">
                              Test Length:
                            </div>
                            <div class="col ">
                              <?php echo @$v['B'.$i.'_LTEST']!=''&&@$v['B'.$i.'_LTEST']!=0?@$v['B'.$i.'_LTEST']:'Full Length';?>
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 font-weight-medium">
                              Notes:
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col pl-4">
                              <?php echo @$v['B'.$i.'_NOTES'];?>
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 font-weight-medium">
                              Nominal:
                            </div>
                            <div class="col ">
                              <?php echo @$v['B'.$i.'_NOM'];?>
                            </div>
                          </div>
                          <div class="row col-12 small pl-4">
                            <div class="col flex-grow-0 font-weight-medium">
                              Tolerance:
                            </div>
                            <div class="col ">
                              <?php echo @$v['B'.$i.'_TOL'];?>
                            </div>
                          </div>
                        </div>
                      </div>

                        <div class="col-5 row no-gutters small py-2 align-self-end">

                          <div class="col-12 mb-3">
                          <?php
                            if(@$v['B'.$i.'_REF']!='') {
                          ?>
                              <img src="https://program.itascaplastics.com/uploads/quality_control/<?= strtolower($v['B'.$i.'_REF']); ?>" style="max-width: 100%;border:1px solid #333;" data-id="<?= $v['qc_b_id'];?>B<?=$i;?>_REF">
                              <a href="#" class="small image replace" data-toggle="modal" data-target="#imageModal" data-table="qc_bow" data-id="<?= $v['qc_b_id'];?>" data-field="B<?=$i;?>_REF" data-id-name="qc_b_id">replace</a> <span class="small">|</span> 
                              <a href="#" class="small image remove" data-id="<?= $v['qc_b_id'];?>" data-target="B<?=$i;?>_REF" data-table="qc_bow" data-src="https://program.itascaplastics.com/uploads/quality_control/<?= strtolower($v['B'.$i.'_REF']); ?>">remove</a>
                          <?php
                            } else {
                          ?>
                              <a href="#" class="small image add" data-toggle="modal" data-target="#imageModal" data-table="qc_bow" data-id="<?= $v['qc_b_id'];?>" data-field="B<?=$i;?>_REF" data-id-name="qc_b_id">add image</a>
                          <?php
                            }
                          ?>
                          </div>
                          <div class="col-12">
                            <span class="font-weight-medium">Lower Red:</span> <?php echo number_format((@$v['B'.$i.'_NOM']-@$v['B'.$i.'_TOL']*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'], 4);?>
                          </div>
                          <div class="col-12">
                            <span class="font-weight-medium text-yellow">Lower Yellow:</span> <?php echo number_format((@$v['B'.$i.'_NOM']-@$v['B'.$i.'_TOL']*.7*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'], 4);?>
                          </div>
                          <div class="col-12">
                            <span class="font-weight-medium text-yellow">Upper Yellow:</span> <?php echo number_format((@$v['B'.$i.'_NOM']+@$v['B'.$i.'_TOL']*.7*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'], 4);?>
                          </div>
                          <div class="col-12 bb-light">
                            <span class="font-weight-medium">Upper Red:</span> <?php echo number_format((@$v['B'.$i.'_NOM']+@$v['B'.$i.'_TOL']*@(float)$v['B'.$i.'_LTEST']/12)*@$v['B'.$i.'_ONEPC'], 4);?>
                          </div>
                        </div>


                  <?php
                        } else {
                          break;
                        }

                        $i++;
                      }
                  ?>
                  <?php
                    }
                  ?>

                <div class="row mt-2">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit_bow">
                      Edit
                    </button>
                  </div>
                </div>
              </div>
            </div>




              <div class="collapse multi-collapse" id="qc_ff">
                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <?php
                    foreach ($qc_ff as $k => $v) {

                  ?>
                      <div class="col-12 bb-light row align-items-start ff_item" data-id="<?= $v['qc_ff_id'];?>">

                        <div class="row col flex-grow-0 small pl-4">
                          <div class="col font-weight-medium">
                            Characteristic:
                          </div>
                          <div class="col small">
                            <?php echo @$v['FF_CHAR'];?>
                          </div>
                        </div>
                        <div class="row col flex-grow-0 small pl-4">
                          <div class="col font-weight-medium">
                            Gage:
                          </div>
                          <div class="col small">
                            <?php echo @$v['FF_GAGE'];?>
                          </div>
                        </div>
                        <div class="row col flex-grow-0 small pl-4">
                          <div class="col font-weight-medium">
                            Condition:
                          </div>
                          <div class="col small">
                            <?php echo @$v['FF_COND'];?>
                          </div>
                        </div>

                        <div class="row col flex-grow-0 small pl-4">
                          <div class="col font-weight-medium">
                            Ready Sample Size:
                          </div>
                          <div class="col small">
                            <?php echo @$v['FF_SS'];?>
                          </div>
                        </div>
                        <div class="row col flex-grow-0 small pl-4">
                          <div class="col font-weight-medium">
                            Specification/Limits:
                          </div>
                          <div class="col small">
                            <?php echo @$v['FF_SPEC'];?>
                          </div>
                        </div>
                        <div class="row col flex-grow-0 small pl-4">
                          <div class="col font-weight-medium">
                            [record]:
                          </div>
                          <div class="col small">
                            <?php echo @$v['FF_REC'];?>
                          </div>
                        </div>

                      </div>
                  <?php
                    }
                  ?>


                  <div class="row col-12 mt-3 text-center">
                    <h6 class="col-12">Photos</h6>
                  </div>
                  
                  <?php
                    $layouts = 6;
                    $panels = 4;
                    if(sizeof($qc_ff_img)>0) {
                      foreach ($qc_ff_img as $k => $v) {
                        $i = 1;
                        while($i <= $layouts) {
                          echo '<div class="col-12 row bb-light">';
                          $j = 1;
                          while($j <= $panels) {
                            if($v['UPL'.$i.$j]!='') {
                              echo '<div class="col-3 small">
                                <a href="#"  data-toggle="modal" data-target="#ffPhotos"><img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['UPL'.$i.$j])).'" style="margin:3px;border:1px solid #888;max-width:100%;" data-id="'.$v['qc_ff_img_id'].'"></a>';
                              if($v['UPL'.$i.$j.'N']!='') {

                                echo '<br>'.$v['UPL'.$i.$j.'N'];
                              }
                              ?>
                                <br><a href="#" class="small image replace" data-toggle="modal" data-target="#imageModal" data-table="qc_fitfunction_images" data-id="<?= $v['qc_ff_img_id'];?>" data-field="<?php echo 'UPL'.$i.$j;?>" data-id-name="qc_ff_img_id">replace</a> <span class="small">|</span> 
                                <a href="#" class="small image remove" data-id="<?= $v['qc_ff_img_id'];?>" data-target="<?php echo 'UPL'.$i.$j;?>" data-table="qc_fitfunction_images" data-src="https://program.itascaplastics.com/uploads/quality_control/<?php echo strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['UPL'.$i.$j]));?>">remove</a>
                              <?php echo '</div>';
                            } else {
                            ?>
                              <div class="col-3 small align-self-end">
                                <a href="#" class="small image add" data-toggle="modal" data-target="#imageModal" data-table="qc_fitfunction_images" data-id="<?= $v['qc_ff_img_id'];?>" data-field="<?php echo 'UPL'.$i.$j;?>" data-id-name="qc_ff_img_id">add image</a>
                              </div>
                            <?php
                            }
                            $j++;
                          }
                          $i++;
                          echo '</div>';
                        }
                      }
                    } else {
                      $i = 1;
                      while($i <= $layouts) {
                        echo '<div class="col-12 row bb-light">';
                        $j = 1;
                        while($j <= $panels) {
                          ?>
                          <div class="col-3 small align-self-end">
                            <a href="#" class="small image add" data-toggle="modal" data-target="#imageModal" data-table="qc_fitfunction_images" data-id="0" data-field="<?php echo 'UPL'.$i.$j;?>" data-id-name="qc_ff_img_id">add image</a>
                          </div>
                          <?php
                          
                          $j++;
                        }
                        $i++;
                        echo '</div>';
                      }                      
                    }
                  ?>
                <div class="row mt-2">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit_ff">
                      Edit
                    </button>
                  </div>
                </div>
              </div>
            </div>





              <div class="collapse multi-collapse" id="qc_pro">
                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <?php
                    foreach ($qc_pro as $k => $v) {

                  ?>
                      <div class="col-12 bb-light row align-items-start pb-3 no-gutters">
                        <?php 
                          $i = 1;
                          while($i <= 4 ) {
                            if( @$v['FIXTURE'.$i]!='') { ;?>
                            <div class="row col small pl-4">
                              <div class="col font-weight-medium text-nowrap">
                                Fixture <?php echo $i;?>:
                              </div>
                              <div class="col small">
                                <?php echo @$v['FIXTURE'.$i];?>
                              </div>
                            </div>
                          <?php 
                            }
                            $i++;
                          }
                        ?>

                        <div class="row col small pl-4">
                          <div class="col font-weight-medium text-nowrap">
                            Saw:
                          </div>
                          <div class="col small">
                            <?php echo @$v['SAWBLADE'];?>
                          </div>
                        </div>

                        <?php 
                          $i = 1;
                          while($i <= 4 ) {
                            if( @$v['CLAMP'.$i]!='') { ;?>
                            <div class="row col small pl-4">
                              <div class="col font-weight-medium text-nowrap">
                                Clamp <?php echo $i;?>:
                              </div>
                              <div class="col small">
                                <?php echo @$v['CLAMP'.$i];?>
                              </div>
                            </div>
                          <?php 
                            }
                            $i++;
                          }
                        ?>

                      </div>


                      <div class="col-12 bb-light row align-items-start my-3 text-center pb-3 no-gutters">
                        <div class="col px-2 small">
                          <h6>Cut Configuration</h6>
                          <?php
                            if(@$v['CONREF']!='') {
                              echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['CONREF'])).'" style="width:100%;">';
                              if(@$v['CONCAP']!='') {
                                echo '<br>'.@$v['CONCAP'];
                              }

                              echo '<br><a href="#" class="small image replace" data-toggle="modal" data-target="#imageModal" data-table="qc_profile" data-id="'.$v['qc_p_id'].'" data-field="CONREF" data-id-name="qc_p_id">replace</a> <span class="small">|</span> 
                              <a href="#" class="small image remove" data-id="'.$v['qc_p_id'].'" data-target="CONREF" data-table="qc_profile" data-src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['CONREF'])).'">remove</a>';
                            } else {
                              echo '<a href="#" class="small image add" data-toggle="modal" data-target="#imageModal" data-table="qc_profile" data-id="'.$v['qc_p_id'].'" data-field="CONREF" data-id-name="qc_p_id">add image</a>';
                            }
                          ?>
                        </div>
                        <div class="col px-2 small">
                          <h6>Cut Orientation</h6>
                          <?php
                            if(@$v['CUTREF']!='') {
                              echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['CUTREF'])).'" style="width:100%;">';
                              if(@$v['CUTCAP']!='') {
                                echo '<br>'.@$v['CUTCAP'];
                              }
                              echo '<br><a href="#" class="small image replace" data-toggle="modal" data-target="#imageModal" data-table="qc_profile" data-id="'.$v['qc_p_id'].'" data-field="CUTREF" data-id-name="qc_p_id">replace</a> <span class="small">|</span> 
                              <a href="#" class="small image remove" data-id="'.$v['qc_p_id'].'" data-target="CUTREF" data-table="qc_profile" data-src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['CUTREF'])).'">remove</a>';
                              echo '<br>Length '.@$v['CUT_L'];
                              echo '<br>Speed '.@$v['CUT_SPEED'];
                            } else {
                              echo '<a href="#" class="small image add" data-toggle="modal" data-target="#imageModal" data-table="qc_profile" data-id="'.$v['qc_p_id'].'" data-field="CUTREF" data-id-name="qc_p_id">add image</a>';
                            }
                          ?>
                        </div>
                        <div class="col px-2 small">
                          <h6>Inspection</h6>
                          <?php
                            if(@$v['OREF']!='') {
                              echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['OREF'])).'" style="width:100%;">';

                              if(@$v['OCAP']!='') {
                                echo '<br>'.@$v['OCAP'];
                              }
                              echo '<br><a href="#" class="small image replace" data-toggle="modal" data-target="#imageModal" data-table="qc_profile" data-id="'.$v['qc_p_id'].'" data-field="OREF" data-id-name="qc_p_id">replace</a> <span class="small">|</span> 
                              <a href="#" class="small image remove" data-id="'.$v['qc_p_id'].'" data-target="OREF" data-table="qc_profile" data-src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['OREF'])).'">remove</a>';
                            } else {
                              echo '<a href="#" class="small image add" data-toggle="modal" data-target="#imageModal" data-table="qc_profile" data-id="'.$v['qc_p_id'].'" data-field="OREF" data-id-name="qc_p_id">add image</a>';
                            }
                          ?>
                        </div>
                      </div>

                  <?php
                    }
                  ?>

                <div class="row mt-2">
                  <div class="col-12">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit_profile">
                      Edit
                    </button>
                  </div>
                </div>
              </div>
            </div>




              <div class="collapse multi-collapse" id="qc_color">
                <div class="row py-2 no-gutters px-2 bg-light mt-2">

            <?php
              $std = 'Not Selected';
              $q = "SELECT * 
                FROM customer_colors
                JOIN clients ON client_id = custcol_client_id
                JOIN quotes ON quote_client_id = client_id
                JOIN parts ON part_quote_id = quote_id
                JOIN materials ON material_id = custcol_col_no
                JOIN qc_color ON qc_color_id = custcol_id
                  AND qc_c_part_id = part_id
                WHERE part_id = $id";

              $q = "SELECT ItemCode, ItemCodeDesc, eq_name, customer_colors.*
                FROM parts
                JOIN quotes ON quote_id = part_quote_id
                JOIN clients ON client_id = quote_client_id
                JOIN customer_colors ON custcol_client_id = client_id
                JOIN qc_color ON qc_c_part_id = part_id
                JOIN materials ON material_id = custcol_col_no
                JOIN equipment ON eq_id = custcol_spectro
                WHERE part_id = $id
                AND custcol_col_no = qc_material_id";              
//echo $q;
              $r = mysqli_query($conn,$q);
              if(mysqli_num_rows($r)>0) {
                while($row = mysqli_fetch_assoc($r)) {
                  $std = $row['ItemCode'].' ('.$row['ItemCodeDesc'].')';
                  ?>


                  <div class="col-12 row align-items-start pb-1 no-gutters font-weight-bold bb-light mt-3">
                    <div class="row col small pl-4">
                      <div class="col-12 font-weight-medium text-nowrap">
                        Standard: <?php echo $std;?> | Spectro: <?php echo $row['eq_name'];?>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 row align-items-start pb-1 no-gutters font-weight-bold bb-light">
                    <div class="row col small pl-4">
                      <div class="col-2 font-weight-medium text-nowrap">
                        Type
                      </div>
                      <div class="col-2 font-weight-medium text-nowrap">
                        Value
                      </div>
                      <div class="col-2 font-weight-medium text-nowrap">
                        Tolerance
                      </div>
                    </div>
                  </div>

                  <div class="col-12 row align-items-start pb-1 no-gutters bb-light">
                    <div class="row col small pl-4">
                      <div class="col-2 font-weight-medium text-nowrap">
                        l:
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_l'];?>
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_l_tol'];?>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 row align-items-start pb-1 no-gutters bb-light">
                    <div class="row col small pl-4">
                      <div class="col-2 font-weight-medium text-nowrap">
                        a:
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_a'];?>
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_a_tol'];?>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 row align-items-start pb-1 no-gutters bb-light">
                    <div class="row col small pl-4">
                      <div class="col-2 font-weight-medium text-nowrap">
                        b:
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_b'];?>
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_b_tol'];?>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 row align-items-start pb-1 no-gutters bb-light">
                    <div class="row col small pl-4">
                      <div class="col-2 font-weight-medium text-nowrap">
                        DE:
                      </div>
                      <div class="col-2 small">
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_de_tol'];?>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 row align-items-start pb-1 no-gutters bb-light">
                    <div class="row col small pl-4">
                      <div class="col-2 font-weight-medium text-nowrap">
                        DEcmc:
                      </div>
                      <div class="col-2 small">
                      </div>
                      <div class="col-2 small">
                        <?php echo @$row['custcol_decmc_tol'];?>
                      </div>
                    </div>
                  </div>


                  <?php
                }
              }
            ?>


                  <div class="row mt-4">
                    <div class="col-12">
                      <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit_color">
                        Edit
                      </button>
                    </div>
                  </div>
                </div>
              </div>


          </div>
        </div>


      <?php
          $colors = array();
        $q = "SELECT DISTINCT materials.* 
          FROM customer_colors
          JOIN clients ON client_id = custcol_client_id
          JOIN quotes ON quote_client_id = client_id
          JOIN parts ON part_quote_id = quote_id
          JOIN materials ON material_id = custcol_col_no
          WHERE part_id = $id
          AND custcol_deletedate IS NULL
          ORDER BY ItemCode";
//echo $q;
        $r = mysqli_query($conn,$q);
        if(mysqli_num_rows($r)>0) {
          while($row = mysqli_fetch_assoc($r)) {
              $colors[] = $row;
          }
        }
      ?>


      <div class="modal fade" id="edit_color" tabindex="-1" role="dialog" aria-labelledby="edit_color" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <form action="" method="post">
              <input type="hidden" name="qc_c_id" value="<?= @$qc_color[0]['qc_c_id'];?>">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Color</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body container small">
                <div class="row align-items-center mb-3">
                  <div class="col font-weight-medium mr-4 flex-grow-0 text-nowrap">
                    Select Color Standard:
                  </div>
                  <div class="col">
                    <select name="qc_material_id" class="form-control" id="color_std">
                      <option value="0">Select One</option>
                      <?php
                        foreach ($colors as $k => $v) {
                          $sel = @$qc_color[0]['qc_material_id']==$v['material_id']?'selected':'';
                          echo '<option value="'.$v['material_id'].'" '.$sel.'>'.$v['ItemCode'].' ('.$v['ItemCodeDesc'].')</option>';
                        }
                      ?>
                    </select>
                  </div>
                </div>

              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>



        <div class="modal fade" id="ffPhotos" tabindex="-1" role="dialog" aria-labelledby="ffPhotos" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="ffPhotos">Fit & Function Photos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                <div id="ffPhotosCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                  <div class="carousel-inner container text-center">
                    <?php
                      $layouts = 6;
                      $panels = 4;
                      foreach ($qc_ff_img as $k => $v) {
                        $i = 1;
                        while($i <= $layouts) {
                          $j = 1;
                          while($j <= $panels) {
                            if($v['UPL'.$i.$j]!='') {
                              $active = '';
                              if($i == 1 && $j == 1) {
                                $active = 'active';
                              }
                              echo '<div class="carousel-item col-12 row '.$active.'">';
                              echo '<div class="small">
                                  <img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower(str_replace('\\ip-fs1\common\plastics\quality control\pictures for cc\\', '', $v['UPL'.$i.$j])).'" style="margin:3px;border:1px solid #888;max-width:100%;">
                                  <br>'.$v['UPL'.$i.$j.'N'].
                                '</div>';
                              echo '</div>';
                            }
                            $j++;
                          }
                          $i++;
                        }
                      }
                    ?>
                  </div>
                  <a class="carousel-control-prev" href="#ffPhotosCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                  </a>
                  <a class="carousel-control-next" href="#ffPhotosCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>

              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>


      <?php
        $qc_app_fields = array("Category" => "Category", "Characteristic" => "APP_CHAR", "Critical" => "CRITICAL", "Method" => "CH_METHOD", "Sample Size" => "CHAR_SS", "Surface" => "CHAR_SURF", "Record" => "CHAR_REC", "Ymin" => "YMIN", "Gmin" => "GMIN", "Nom" => "NOM", "Gmax" => "GMAX", "Ymax" => "YMAX", "Description" => "Description", "Image" => "Image");
      ?>

      <div class="modal fade" id="edit_appearance" tabindex="-1" role="dialog" aria-labelledby="edit_appearance" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <form action="" method="post" enctype="multipart/form-data">
              <input type="hidden" name="IP_PN" value="<?= @$part['part_number'];?>">
              <input type="hidden" name="appearance" value="1">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Appearance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body container small row-striped">

                <?php
                  if(sizeof($qc_app)>0) {
                    foreach ($qc_app as $key => $value) {
                      echo '<div class="row bb-light py-1 align-items-center">';
                      echo '<input type="hidden" name="qc_a_id[]" value="'.$value['qc_a_id'].'">';
                      echo '<input type="hidden" name="TAB[]" value="'.$value['TAB'].'">';
                      echo '<input type="hidden" name="type[]" value="C">';
                      foreach ($qc_app_fields as $kk => $vv) {
                        $size = $kk=='Skip'||$kk=='Ymin'||$kk=='Gmin'||$kk=='Gmax'||$kk=='Ymax'?'80px':'initial';
                        if($kk=='Category') {
                          $opt = array('Color/Clarity', 'Mechanical Condition','Visual Condition', 'Fastening');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="Category[]" class="form-control">';
                            foreach ($opt as $vvv) {
                              $sel = $value[$vv]==$vvv?'selected':'';
                              echo '<option value="'.$vvv.'" '.$sel.'>'.$vvv.'</option>';
                            }
                          echo '</select></div>';

                        } elseif($kk=='Characteristic') {
                          $opt = array('Color', 'Dimples/Swirls/Streaks', 'Marking/Add On', 'Clarity', 'Lines/Scratches', 'Bubbles/Specs', 'Twist', 'Wave Edge', 'Wave Face', 'Barcode');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="APP_CHAR[]" class="form-control">';
                            foreach ($opt as $vvv) {
                              $sel = $value[$vv]==$vvv?'selected':'';
                              echo '<option value="'.$vvv.'" '.$sel.'>'.$vvv.'</option>';
                            }
                          echo '</select></div>';
                        } elseif($kk=='Critical') {
                          $opt = array('1'=>'Yes', '0'=>'No');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="CRITICAL[]" class="form-control">';
                            foreach ($opt as $kkk => $vvv) {
                              $sel = $value[$vv]==$kkk?'selected':'';
                              echo '<option value="'.$kkk.'" '.$sel.'>'.$vvv.'</option>';
                            }
                          echo '</select></div>';
                        } elseif($kk=='Description') {
                          echo '<div class="col-6 flex-grow-1"><span class="font-weight-medium">'.$kk.'</span> <textarea class="form-control w-100" name="'.$vv.'[]">'.$value[$vv].'</textarea></div>';
                        } elseif($kk=='Image') {
                          echo '<div class="col-6 flex-grow-1"><span class="font-weight-medium">'.$kk.'</span> <input type="file" class="form-control w-100" name="'.$vv.'[]" value="'.$value[$vv].'"></div>';

                        } elseif($kk=='Record') {
                          $opt = array('[P/F]', '[0-5]', '[#]', 'Match');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="CHAR_REC[]" class="form-control">';
                            foreach ($opt as $kkk => $vvv) {
                              $sel = $value[$vv]==$vvv?'selected':'';
                              echo '<option value="'.$vvv.'" '.$sel.'>'.$vvv.'</option>';
                            }
                          echo '</select></div>';
                        } else {
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span> <input type="text" class="form-control" value="'.$value[$vv].'" name="'.$vv.'[]" style="width:'.$size.'"></div>';
                        }
                      }
                      echo '<div class="col-12"><a href="#" class="del-qc">[delete]</a></div>';
                      echo '</div>';
                    }

                  } else {
                    echo '<div class="row bb-light py-1 align-items-center">';
                    echo '<input type="hidden" name="qc_a_id[]" value="0">';
                    echo '<input type="hidden" name="TAB[]" value="">';
                    echo '<input type="hidden" name="type[]" value="C">';
                    foreach ($qc_app_fields as $kk => $vv) {
                      if($kk!='Tab') {
                        $size = $kk=='Skip'||$kk=='Ymin'||$kk=='Gmin'||$kk=='Gmax'||$kk=='Ymax'?'80px':'initial';
                        if($kk=='Category') {
                          $opt = array('Color/Clarity', 'Mechanical Condition','Visual Condition', 'Fastening');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="Category[]" class="form-control">';
                            foreach ($opt as $vvv) {
                              echo '<option value="'.$vvv.'">'.$vvv.'</option>';
                            }
                          echo '</select></div>';

                        } elseif($kk=='Characteristic') {
                          $opt = array('Color', 'Dimples/Swirls/Streaks', 'Marking/Add On', 'Clarity', 'Lines/Scratches', 'Bubbles/Specs', 'Twist', 'Wave Edge', 'Wave Face', 'Barcode');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="APP_CHAR[]" class="form-control">';
                            foreach ($opt as $vvv) {
                              echo '<option value="'.$vvv.'">'.$vvv.'</option>';
                            }
                          echo '</select></div>';

                        } elseif($kk=='Critical') {
                          $opt = array('1'=>'Yes', '0'=>'No');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="CRITICAL[]" class="form-control">';
                            foreach ($opt as $kkk => $vvv) {
                              echo '<option value="'.$kkk.'">'.$vvv.'</option>';
                            }
                          echo '</select></div>';
                        } elseif($kk=='Description') {
                          echo '<div class="col flex-grow-1"><span class="font-weight-medium">'.$kk.'</span> <textarea class="form-control w-100" name="'.$vv.'[]"></textarea></div>';
                        } elseif($kk=='Image') {
                          echo '<div class="col flex-grow-1"><span class="font-weight-medium">'.$kk.'</span> <input type="file" class="form-control w-100" name="'.$vv.'[]" value=""></div>';

                        } elseif($kk=='Record') {
                          $opt = array('[P/F]', '[0-5]', '[#]', 'Match');
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span>
                            <select name="CHAR_REC[]" class="form-control">';
                            foreach ($opt as $kkk => $vvv) {
                              echo '<option value="'.$vvv.'">'.$vvv.'</option>';
                            }
                          echo '</select></div>';
                        } else {
                          echo '<div class="col flex-grow-0"><span class="font-weight-medium">'.$kk.'</span> <input type="text" class="form-control" value="" name="'.$vv.'[]" style="width:'.$size.'"></div>';
                        }
                      }
                    }
                    echo '<div class="col-12"><a href="#" class="del-qc">[delete]</a></div>';
                    echo '</div>';

                  }
                ?>
                <button class="btn btn-sm btn-primary add-qc mt-2">Add</button>


              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>





      <div class="modal fade" id="edit_bow" tabindex="-1" role="dialog" aria-labelledby="edit_bow" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <form action="" method="post">
              <input type="hidden" name="qc_b_id" value="<?= @$qc_bow[0]['qc_b_id'];?>">
              <input type="hidden" name="IP_PN" value="<?= @$part['part_number'];?>">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Bow</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body container small">
                <div class="py-3">
                  Length: <input type="text" name="WO" value="<?= @$qc_bow[0]['WO'];?>" class="form-control ml-2" placeholder="Length">
                </div>
                <div id="accordion_bow">

                <?php
                  $i = 1;
                  while($i <= 4) {
                ?>
                    <div class="card">
                      <div class="card-header" id="bowHeading<?= $i;?>" data-toggle="collapse" data-target="#cowCollapse<?= $i;?>" aria-expanded="<?php echo @$qc_bow[0]['B'.$i] == 1?'true':'false';?>" aria-controls="cowCollapse<?= $i;?>">
                        <h6 class="mb-0">Bow <?= $i;?>
                          <?php if(@$qc_bow[0]['B'.$i] == 1) {
                            echo ' <small>(active)</small>';
                          }
                          ?>
                        </h6>
                      </div>
                      <div id="cowCollapse<?= $i;?>" class="collapse <?php echo @$qc_bow[0]['B'.$i] == 1?'show':'';?>" aria-labelledby="bowHeading<?= $i;?>" data-parent="#accordion_bow">
                        <div class="card-body">
                          <?php
                            foreach ($qc_bow_fields as $key => $value) {
                          ?>
                            <div class="row no-gutters align-items-center my-1">
                              <div class="col-6 col-md-3">
                                <?php echo $key;?>
                              </div>
                              <div class="col-6 col-md-9">
                                <input type="text" name="<?= 'B'.$i.$value;?>" value="<?php echo @$qc_bow[0]['B'.$i.$value];?>" class="form-control" placeholder="<?php echo $key;?>">
                              </div>
                            </div>

                          <?php
                            }
                            if(@$qc_bow[0]['B'.$i.'_REF']!='') {
                          ?>
                              <div class="col-6 mb-3">
                                <img src="https://program.itascaplastics.com/uploads/quality_control/<?= strtolower($qc_bow[0]['B'.$i.'_REF']); ?>" style="max-width: 100%;border:1px solid #333;">
                              </div>
                          <?php
                            }
                            $i++;
                          ?>
                        </div>
                      </div>
                    </div>

                <?php
                  }
                ?>
                </div>

              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>




      <?php
        $qc_ff_fields = array("Characteristic" => "FF_CHAR","Gage" => "FF_GAGE", "Condition" => "FF_COND","Ready Sample Size" => "FF_SS", "Specification/Limits" => "FF_SPEC","[record]" => "FF_REC");
      ?>
      <div class="modal fade" id="edit_ff" tabindex="-1" role="dialog" aria-labelledby="edit_ff" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <form action="" method="post">
              <input type="hidden" name="edit_ff" value="1">
              <input type="hidden" name="IP_PN" value="<?= @$part['part_number'];?>">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Fit & Function</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>



              <div class="modal-body container small">
                <div id="accordion_ff">
                  <?php
                    if(sizeof($qc_ff)>0) {
//print_r($qc_ff);
                      $i = 1;
                      foreach($qc_ff as $kk => $vv) {
                      ?>
                      <div class="card" data-id="<?=$vv['qc_ff_id'];?>" data-table="qc_ff" data-name="this fit & function">
                        <input type="hidden" name="qc_ff_id[]" value="<?= $vv['qc_ff_id'];?>">
                        <div class="card-header" id="ffHeading<?= $vv['qc_ff_id'];?>" data-toggle="collapse" data-target="#ffCollapse<?= $vv['qc_ff_id'];?>" aria-expanded="<?php echo @$i == 1?'true':'false';?>" aria-controls="ffCollapse<?= $vv['qc_ff_id'];?>">
                          <h6 class="mb-0">Fit & Function <?= $i;?>
                            <?php if($i == 1) {
                              //echo ' <small>(active)</small>';
                            }
                            ?>
                          </h6>
                        </div>
                        <div id="ffCollapse<?= $vv['qc_ff_id'];?>" class="collapse <?php echo $i == 1?'show':'';?>" aria-labelledby="ffHeading<?= $vv['qc_ff_id'];?>" data-parent="#accordion_ff">
                          <div class="card-body">
                            <?php
                              foreach ($qc_ff_fields as $key => $value) {
                              ?>
                              <?php
                                if($key == 'Characteristic') {
                                  $opt = array('Gage', 'Assembly', 'Destructive', 'Clarity', 'Snap', 'Insert', 'Range of Motion', 'Packaging', 'Force');
                                  echo '<div class="row col flex-grow-0 my-1 align-items-center">
                                  <div class="col-3 font-weight-medium">
                                    '.$key.':
                                  </div>
                                  <div class="col-9">
                                    <select name="FF_CHAR[]" class="form-control">';
                                    foreach ($opt as $vvv) {
                                      $sel = @$vv[$value]==$vvv?'selected':'';
                                      echo '<option value="'.$vvv.'" '.$sel.'>'.$vvv.'</option>';
                                    }
                                  echo '</select></div></div>';

                                } elseif($key == '[record]') {
                                  $opt = array('P/F', 'G/Y/R');
                                  echo '<div class="row col flex-grow-0 my-1 align-items-center">
                                  <div class="col-3 font-weight-medium">
                                    '.$key.':
                                  </div>
                                  <div class="col-9">
                                    <select name="FF_REC[]" class="form-control">';
                                    foreach ($opt as $vvv) {
                                      $sel = @$vv[$value]==$vvv?'selected':'';
                                      echo '<option value="'.$vvv.'" '.$sel.'>'.$vvv.'</option>';
                                    }
                                  echo '</select></div></div>';

                                } else {

                            ?>

                                <div class="row col flex-grow-0 my-1 align-items-center">
                                  <div class="col-3 font-weight-medium">
                                    <?= $key;?>:
                                  </div>
                                  <div class="col-9">
                                    <input type="text" name="<?= $value; ?>[]" value="<?= @$vv[$value]; ?>" class="form-control" placeholder="<?= $key; ?>">
                                  </div>
                                </div>
                            <?php
                                }
                              }
                              ?>
                            <div class="row">
                              <div class="col-12 text-right"><a href="#" class="small delete text-danger" data-type="qc_ff" data-id="<?=$vv['qc_ff_id'];?>">delete</a></div>
                            </div>
                        </div>
                      </div>
                    </div>
                      <?php
                        $i++;
                      }
                    } else {
                      $i = 1;
                      ?>
                      <div class="card" data-id="<?=$i;?>">
                        <input type="hidden" name="qc_ff_id[]" value="">
                        <div class="card-header" id="ffHeading<?= $i;?>" data-toggle="collapse" data-target="#ffCollapse<?= $i;?>" aria-expanded="<?php echo @$qc_bow[0]['B'.$i] == 1?'true':'false';?>" aria-controls="ffCollapse<?= $i;?>">
                          <h6 class="mb-0">Fit & Function <?= $i;?>
                            <?php if($i == 1) {
                              //echo ' <small>(active)</small>';
                            }
                            ?>
                          </h6>
                        </div>
                        <div id="ffCollapse<?= $i;?>" class="collapse <?php echo $i == 1?'show':'';?>" aria-labelledby="ffHeading<?= $i;?>" data-parent="#accordion_ff">
                          <div class="card-body">
                            <?php
                              foreach ($qc_ff_fields as $key => $value) {
                              ?>
                              <?php
                                if($key == 'Characteristic') {
                                  $opt = array('Gage', 'Assembly', 'Destructive', 'Clarity', 'Snap', 'Insert', 'Range of Motion', 'Packaging', 'Force');
                                  echo '<div class="row col flex-grow-0 my-1 align-items-center">
                                  <div class="col-3 font-weight-medium">
                                    '.$key.':
                                  </div>
                                  <div class="col-9">
                                    <select name="FF_CHAR[]" class="form-control">';
                                    foreach ($opt as $vvv) {
                                      echo '<option value="'.$vvv.'">'.$vvv.'</option>';
                                    }
                                  echo '</select></div></div>';

                                } elseif($key == '[record]') {
                                  $opt = array('P/F', 'G/Y/R');
                                  echo '<div class="row col flex-grow-0 my-1 align-items-center">
                                  <div class="col-3 font-weight-medium">
                                    '.$key.':
                                  </div>
                                  <div class="col-9">
                                    <select name="FF_REC[]" class="form-control">';
                                    foreach ($opt as $vvv) {
                                      echo '<option value="'.$vvv.'">'.$vvv.'</option>';
                                    }
                                  echo '</select></div></div>';

                                } else {

                            ?>

                                <div class="row col flex-grow-0 my-1 align-items-center">
                                  <div class="col-3 font-weight-medium">
                                    <?= $key;?>:
                                  </div>
                                  <div class="col-9">
                                    <input type="text" name="<?= $value; ?>[]" value="" class="form-control" placeholder="<?= $key; ?>">
                                  </div>
                                </div>
                            <?php
                                }
                                $i++;
                              }
                              ?>
                          </div>
                        </div>
                      </div>
                    <?php
                    }
                  ?>


              </div>
                <div class="row py-2 no-gutters align-items-start bt-light">
                  <div class="col-12">
                    <a href="#" class="btn btn-primary btn-sm float-right addffrecord">Add Record</a>
                  </div>
                </div>
                
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>





      <?php
        $qc_profile_fields = array("Fixture 1" => "FIXTURE1","Clamp 1" => "CLAMP1","Fixture 2" => "FIXTURE2", "Clamp 2" => "CLAMP2","Fixture 3" => "FIXTURE3", "Clamp 3" => "CLAMP3","Fixture 4" => "FIXTURE4", "Clamp 4" => "CLAMP4","Saw Blade" => "SAWBLADE");
        $qc_profile_insp = array('Black Backing','EXT Light','2 Magnets','Inspection Layout','Remove black backing','Remove tape','Sand to clean cut edges','M001','M002','M003','M004','M005','M006','M007','M008','M009','M0010');
        $q = "SELECT DISTINCT CONCAP FROM qc_profile";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($roww =mysqli_fetch_assoc($rr)) {
            $concap[] = $roww['CONCAP'];
          }
        }

        $q = "SELECT DISTINCT CUTCAP FROM qc_profile";
        $rr = mysqli_query($conn,$q);
        if(mysqli_num_rows($rr)>0) {
          while($roww =mysqli_fetch_assoc($rr)) {
            $cutcap[] = $roww['CUTCAP'];
          }
        }

      ?>

      <div class="modal" id="edit_profile" tabindex="-1" role="dialog" aria-labelledby="edit_profile" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <form action="" method="post" enctype="multipart/form-data">
              <input type="hidden" name="qc_p_id" value="<?= @$qc_pro[0]['qc_p_id'];?>">
              <input type="hidden" name="IP_PN" value="<?= @$part['part_number'];?>">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body container small">
                <?php
                  $i = 0;
                  foreach ($qc_profile_fields as $key => $value) {
                    if($i%2==0) {
                      echo '<div class="row py-2 no-gutters align-items-center">
                        <div class="col-2 px-2">
                          '.$key.'
                        </div>
                        <div class="col-4 px-2">
                          <input type="text" class="form-control" name="'.$value.'" value="'.@$qc_pro[0][$value].'">
                        </div>';
                    } else {
                      echo '<div class="col-2 px-2">
                          '.$key.'
                        </div>
                        <div class="col-4 px-2">
                          <input type="text" class="form-control" name="'.$value.'" value="'.@$qc_pro[0][$value].'">
                        </div>
                      </div>';
                    }
                    $i++;
                  }
                ?>
              </div>

                <div class="row py-2 no-gutters align-items-start bt-light">
                  <div class="col-4 text-center px-3">
                    <h6>Cut Configuration</h6>
                    <?php
                      if(@$qc_pro[0]['CONREF']!='') {
                        //echo '<img src="'.$GLOBALS['base_url'].'uploads/quality_control/'.$qc_pro[0]['CONREF'].'" style="margin:3px;border:1px solid #888;max-width:100%;">';
                        echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower($qc_pro[0]['CONREF']).'" style="margin:3px;border:1px solid #888;max-width:100%;">';
                      }
                      //echo '<input type="text" name="CONCAP" value="'.@$qc_pro[0]['CONCAP'].'" class="form-control w-100 mt-3" placeholder="Cut Config Caption">';
                      echo '<select class="form-control" name="CONCAP">';
                      foreach ($concap as $k => $v) {
                        $sel = $v == @$qc_pro[0]['CONCAP']?'selected':'';
                        echo '<option value="'.$v.'" '.$sel.'>'.$v.'</option>';
                      }
                      echo '</select>';
                      echo '<div class="mt-2 flex-grow-1"><input type="file" class="form-control w-100" name="CONREF" value="'.@$qc_pro[0]['CONREF'].'"></div>';
                    ?>
                  </div>
                  <div class="col-4 text-center px-3">
                    <h6>Cut Orientation</h6>
                    <?php
                      if(@$qc_pro[0]['CUTREF']!='') {
                        //echo '<img src="'.$GLOBALS['base_url'].'uploads/quality_control/'.$qc_pro[0]['OREF'].'" style="margin:3px;border:1px solid #888;max-width:100%;">';
                        echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower($qc_pro[0]['CUTREF']).'" style="margin:3px;border:1px solid #888;max-width:100%;">';
                      }

                      //echo '<input type="text" name="CUTCAP" value="'.@$qc_pro[0]['CUTCAP'].'" class="form-control w-100 mt-3" placeholder="Cut Orientation Caption">';
                      echo '<select class="form-control" name="CUTCAP">';
                      foreach ($cutcap as $k => $v) {
                        $sel = $v == @$qc_pro[0]['CUTCAP']?'selected':'';
                        echo '<option value="'.$v.'" '.$sel.'>'.$v.'</option>';
                      }
                      echo '</select>';
                      echo '<div class="mt-2 flex-grow-1"><input type="file" class="form-control w-100" name="CUTREF" value="'.@$qc_pro[0]['CUTREF'].'"></div>';
                      echo '<br>Cut Length <input type="text" class="form-control" name="CUT_L" value="'.@$qc_pro['CUT_L'].'" placeholder="Cut Length">';
                      echo '<br>Cut Speed <input type="text" class="form-control" name="CUT_SPEED" value="'.@$qc_pro['CUT_SPEED'].'" placeholder="Cut Speed">';
                    ?>
                  </div>
                  <div class="col-4 text-center px-3">
                    <h6>Inspection</h6>
                    <?php
                      if(@$qc_pro[0]['OREF']!='') {
                        //echo '<img src="'.$GLOBALS['base_url'].'uploads/quality_control/'.$qc_pro[0]['CUTREF'].'" style="margin:3px;border:1px solid #888;max-width:100%;">';
                        echo '<img src="https://program.itascaplastics.com/uploads/quality_control/'.strtolower($qc_pro[0]['OREF']).'" style="margin:3px;border:1px solid #888;max-width:100%;">';
                      }
                      //echo '<input type="text" name="OCAP" value="'.@$qc_pro[0]['OCAP'].'" class="form-control w-100 mt-3" placeholder="Inspection Caption">';
                      foreach ($qc_profile_insp as $k => $v) {
                        $checked = strpos(@$qc_pro[0]['OCAP'] ?? '', $v)>-1?'checked':'';
                        echo '<div class="custom-control custom-checkbox text-left">
                          <input type="checkbox" class="custom-control-input" value="'.$v.'" name="OCAP[]" id="ocap_'.$k.'" '.$checked.'>
                          <label class="custom-control-label" for="ocap_'.$k.'">'.$v.'</label>
                        </div>';
                      }
                      echo '<div class="mt-2 flex-grow-1"><input type="file" class="form-control w-100" name="OREF" value="'.@$qc_pro[0]['OREF'].'"></div>';
                    ?>
                  </div>

                </div>

                
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>




      <div class="modal fade" id="edit_length" tabindex="-1" role="dialog" aria-labelledby="edit_length" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <form action="" method="post">
              <input type="hidden" name="qc_l_id" value="<?= @$qc_len[0]['qc_l_id'];?>">
              <input type="hidden" name="IP_PN" value="<?= @$part['part_number'];?>">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Length</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <div class="col-6 font-weight-bold bb-light">
                    Print Spec Length:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="SPEC_NOM" step=".0001" class="form-control" value="<?php echo @$qc_len[0]['SPEC_NOM'];?>" placeholder="Print Spec Length">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Print Spec Tolerance:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="SPEC_TOL" step=".0001" class="form-control" value="<?php echo @$qc_len[0]['SPEC_TOL'];?>" placeholder="Print Spec Tolerance">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Print Spec Units:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $in = $cm = '';
                      if(@$qc_len[0]['SPEC_UNITS']=='IN' || @$qc_len[0]['SPEC_UNITS']=='') {
                        $in = 'selected';
                      }
                      if(@$qc_len[0]['SPEC_UNITS']=='CM') {
                        $cm = 'selected';
                      }
                    ?>

                    <select name="SPEC_UNITS" class="form-control">
                      <option value="IN" <?= $in; ?>>Inches</option>
                      <option value="CM" <?= $cm; ?>>Centimeters</option>
                    </select>
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    IP Spec Length:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CC_NOM" step=".0001" class="form-control" value="<?php echo @$qc_len[0]['CC_NOM'];?>" placeholder="IP Spec Length">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    IP Spec Tolerance:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CC_TOL" step=".0001" class="form-control" value="<?php echo @$qc_len[0]['CC_TOL'];?>" placeholder="IP Spec Tolerance">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Hot Reading Shrinkage:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="SHRINK" step=".0001" class="form-control" value="<?php echo @$qc_len[0]['SHRINK'];?>" placeholder="Hot Reading Shrinkage">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    IP Spec Units:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $in = $cm = '';
                      if(@$qc_len[0]['CC_UNITS']=='IN' || @$qc_len[0]['SPEC_UNITS']=='') {
                        $in = 'selected';
                      }
                      if(@$qc_len[0]['CC_UNITS']=='CM') {
                        $cm = 'selected';
                      }
                    ?>

                    <select name="CC_UNITS" class="form-control">
                      <option value="IN" <?= $in; ?>>Inches</option>
                      <option value="CM" <?= $cm; ?>>Centimeters</option>
                    </select>
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Use:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $print = $ip = '';
                      if(@$qc_len[0]['ACT_SPEC']==1 || @$qc_len[0]['ACT_SPEC']=='') {
                        $print = 'selected';
                      }
                      if(@$qc_len[0]['ACT_SPEC']==0) {
                        $ip = 'selected';
                      }
                    ?>
                    <select name="ACT_SPEC" class="form-control">
                      <option value="0" <?= $ip; ?>>IP Spec</option>
                      <option value="1" <?= $print; ?>>Print Spec</option>
                    </select>
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Length Gauge:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $cal = $overall = $tape = $cal60022 = $na = '';
                      if(@$qc_len[0]['L_GAGE']=='Calipers') {
                        $cal = 'selected';
                      }
                      if(@$qc_len[0]['L_GAGE']=='') {
                        $na = 'selected';
                      }
                      if(@$qc_len[0]['L_GAGE']=='Overall Length Gauge') {
                        $overall = 'selected';
                      }
                      if(@$qc_len[0]['L_GAGE']=='Tape Measure') {
                        $tape = 'selected';
                      }
                      if(@$qc_len[0]['L_GAGE']=='60022') {
                        $cal60022 = 'selected';
                      }
                    ?>
                    <select name="L_GAGE" class="form-control">
                      <option value="Calipers" <?= $cal; ?>>Calipers</option>
                      <option value="Overall Length Gauge" <?= $overall; ?>>Overall Length Gauge</option>
                      <option value="Tape Measure" <?= $tape; ?>>Tape Measure</option>
                      <option value="" <?= $na; ?>>N/A</option>
                      <option value="60022" <?= $cal60022; ?>>60022</option>
                    </select>

                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Critical:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $no = $yes = '';
                      if(@$qc_len[0]['CRITICAL']==1 || @$qc_len[0]['CRITICAL']=='') {
                        $yes = 'selected';
                      }
                      if(@$qc_len[0]['CRITICAL']==0) {
                        $no = 'selected';
                      }
                    ?>
                    <select name="CRITICAL" class="form-control">
                      <option value="0" <?= $no; ?>>No</option>
                      <option value="1" <?= $yes; ?>>Yes</option>
                    </select>
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Notes:
                  </div>
                  <div class="col-6 bb-light">
                    <textarea class="form-control" name="NOTES" placeholder="Notes"></textarea>
                  </div>
                </div>

                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <div class="col-6 font-weight-bold bb-light">
                    Cut Angle Nom:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CANOM" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CANOM'];?>" placeholder="Cut Angle Nominal">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Cut Angle Green:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CAGMIN" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CAGMIN'];?>" placeholder="Cut Angle Green Min">
                    <input type="number" name="CAGMAX" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CAGMAX'];?>" placeholder="Cut Angle Green Max">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Cut Angle Yellow:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CAYMIN" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CAYMIN'];?>" placeholder="Cut Angle Yellow Min">
                    <input type="number" name="CAYMAX" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CAYMAX'];?>" placeholder="Cut Angle Yellow Max">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Cut Angle Gauge:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $prot = $na = '';
                      if(@$qc_len[0]['CA_GAGE']=='Protractor' || @$qc_len[0]['CA_GAGE']=='') {
                        $prot = 'selected';
                      }
                      if(@$qc_len[0]['CA_GAGE']=='NA') {
                        $na = 'selected';
                      }
                    ?>
                    <select name="CA_GAGE" class="form-control">
                      <option value="Protractor" <?= $prot; ?>>Protractor</option>
                      <option value="NA" <?= $na; ?>>N/A</option>
                    </select>
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Critical:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $no = $yes = '';
                      if(@$qc_len[0]['CACRITICAL']==1 || @$qc_len[0]['CACRITICAL']=='') {
                        $yes = 'selected';
                      }
                      if(@$qc_len[0]['CACRITICAL']==0) {
                        $no = 'selected';
                      }
                    ?>
                    <select name="CACRITICAL" class="form-control">
                      <option value="1" <?= $yes; ?>>Yes</option>
                      <option value="0" <?= $no; ?>>No</option>
                    </select>
                  </div>
                </div>

                <div class="row py-2 no-gutters px-2 bg-light mt-2">
                  <div class="col-6 font-weight-bold bb-light">
                    Cut Quality Green:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CQGMAX" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CQGMAX'];?>" placeholder="Cut Quality Green">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Cut Quality Yellow:
                  </div>
                  <div class="col-6 bb-light">
                    <input type="number" name="CQYMAX" step=".01" class="form-control" value="<?php echo @$qc_len[0]['CQYMAX'];?>" placeholder="Cut Quality Yellow">
                  </div>
                  <div class="col-6 font-weight-bold bb-light">
                    Critical:
                  </div>
                  <div class="col-6 bb-light">
                    <?php
                      $no = $yes = '';
                      if(@$qc_len[0]['CQCRITICAL']==1 || @$qc_len[0]['CQCRITICAL']=='') {
                        $yes = 'selected';
                      }
                      if(@$qc_len[0]['CQCRITICAL']==0) {
                        $no = 'selected';
                      }
                    ?>
                    <select name="CQCRITICAL" class="form-control">
                      <option value="1" <?= $yes; ?>>Yes</option>
                      <option value="0" <?= $no; ?>>No</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>



      <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <form method="post" action="" enctype="multipart/form-data">
            <input type="hidden" name="table">
            <input type="hidden" name="table_field">
            <input type="hidden" name="id_name">
            <input type="hidden" name="table_id">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Image</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <input type="file" name="imagefile" id="imagefile">

                <input type="text" class="form-control mt-3 w-100 caption" name="caption" placeholder="Caption" autocomplete="off">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
              </div>
            </div>
          </form>
        </div>
      </div>
