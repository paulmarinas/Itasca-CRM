<?php
  include_once('./includes/header.php');
  
?>
<?php


    $q = "SELECT DISTINCT quote_id, quote_description, part_id, part_number, part_custpartno, quote_custrefno, ItemCode, 
          quote_revno, qm_description, qm_cost, (qm_grft * part_length / 12) AS ptweight, part_length
      FROM quotes q
      JOIN clients ON client_id = q.quote_client_id
      JOIN parts ON part_quote_id = q.quote_id
      JOIN partdetails ON pd_part_id = part_id
      JOIN materials ON material_id = pd_mat_id
      JOIN quotematerials ON qm_quote_id = q.quote_id
      WHERE client_id = 619
      AND material_id IN (273,274,275,276,277)
      AND part_deletedate IS NULL
      ORDER BY quote_id";

    $q = "SELECT DISTINCT 
        quote_id, 
        quote_description, 
        part_id, 
        part_number, 
        part_custpartno, 
        quote_custrefno, 
        ItemCode, 
        pd_price, 
        FORMAT((qm_grft * part_length / 12),3) AS 'ptweight', part_length
      FROM quotes q
      JOIN clients ON client_id = q.quote_client_id
      JOIN parts ON part_quote_id = q.quote_id
      JOIN partdetails ON pd_part_id = part_id
      JOIN materials ON material_id = pd_mat_id
      JOIN quotematerials ON qm_quote_id = q.quote_id
        AND pd_price = qm_cost
      WHERE client_id = 619
      AND material_id IN (273,274,275,276,277)
      AND part_deletedate IS NULL
      ORDER BY quote_id";
    $r = mysqli_query($conn, $q);
    if(mysqli_num_rows($r)>0) {
      echo '<table class="table">
        <tr><th>Quote ID</th><th>Quote Desc</th><th>Part ID</th><th>Part No</th><th>Cust Part No</th><th>Cust Ref No</th><th>Material</th><th>Part Weight</th><th>Length</th></tr>';
      while($row = mysqli_fetch_assoc($r)) {
        $i='';
        $quote_calcs = getCalcs($row['quote_id'],'',$conn);
        if($row['quote_id']==891) {

//var_dump($quote_calcs);
        }

        $q = "SELECT * FROM quotelengths WHERE ql_quote_id = {$row['quote_id']} AND ql_deletedate IS NULL ORDER BY ql_length";
        $rr = mysqli_query($conn,$q);

        $lenary=array(12);
        $lens = array();

        if(mysqli_num_rows($rr)>0) {
          while($rrow = mysqli_fetch_assoc($rr)) {
            $lens[] = $rrow;
            $lenary[]=$rrow['ql_length'];
          }
        }

        foreach ($lenary as $k => $v) {
          if($v==$row['part_length']) {
            $j = $k;
          }
        }

        $q = "SELECT DISTINCT qq_quantity, qq_gm FROM quotequantities WHERE qq_quote_id = {$row['quote_id']} ORDER BY qq_quantity";
        $rq = mysqli_query($conn,$q);

        echo '<tr>
          <td>' . $row['quote_id'] . '</td>
          <td>' . $row['quote_description'] . '</td>
          <td>' . $row['part_id'] . '</td>
          <td>' . $row['part_number'] . '</td>
          <td>' . $row['part_custpartno'] . '</td>
          <td>' . $row['quote_custrefno'] . '</td>
          <td>' . $row['ItemCode'] . '</td>
          <td>' . $row['ptweight'] . '</td>
          <td>' . $row['part_length'] . '</td>
          <td nowrap>';


          if(mysqli_num_rows($rq)>0) {
            $i=1;
            while($rqrow = mysqli_fetch_assoc($rq)) {
              echo ''.number_format($quote_calcs[$k]['qty'.$i]['qtycalc'],0) . '-' . @number_format($quote_calcs[$j]['qty'.$i]['salesprice'],3) . '<br>';
              $i++;
            } // while mysql
          }

        echo '</td></tr>';
      }
      echo '</table>';
    }

?>

<?php
  include_once('./includes/footer.php');
?>
