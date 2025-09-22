<?php
  header("Access-Control-Allow-Origin: https://program2.itascaplastics.com");
  header("Access-Control-Allow-Credentials: true");

  include("functions.php");
  include("mysql_connect.php");

  $_REQUEST['t'] = $_REQUEST['t'] ?? '';
  $_REQUEST['value'] = $_REQUEST['value'] ?? '';

  if(isset($_REQUEST['action']) && $_REQUEST['action']=='search') {
    if($_REQUEST['t']=='customer') {
      $q = "SELECT *, 'clients' as tbl, client_id as id FROM clients c WHERE (c.client_customerno LIKE '%".$_REQUEST['value']."%' OR c.client_customername LIKE '%".$_REQUEST['value']."%') AND client_deletedate IS NULL
         LIMIT 20";
      $r = mysqli_query($conn,$q);
//echo $q;
      //echo mysqli_error($conn);
      $str = "<table width='100%' cellpadding='4' class='table table-striped'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $json_row = json_encode($row);
          $i = 0;
          $str .= "<tr class='' data-name='{$row['client_customername']}' data-id='{$row['id']}' data-json='" . $json_row . "'><td width=100% class='icon-search'>";
          $r2 = mysqli_query($conn,"SELECT * FROM clients WHERE client_id = {$row['id']} AND client_deletedate IS NULL LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $str .= "{$row2['client_customername']} - {$row2['client_addressline1']}, {$row2['client_city']}, {$row2['client_state']} {$row2['client_zipcode']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;
    } elseif($_REQUEST['t']=='material') {
      $q = "SELECT 'material' as tbl, material_id as id FROM materials WHERE (ItemCode LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%' OR ItemCodeDesc LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%')
         LIMIT 25";
      $r = mysqli_query($conn,$q);
//echo $q;
      //echo mysqli_error($conn);
      $str = "<table width='100%' cellpadding='4'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $i = 0;
          $r2 = mysqli_query($conn,"SELECT * FROM materials WHERE material_id = {$row['id']} LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $cl='';
            if($row2['material_status']==0) {
              $cl = 'inactive';
            }
            $str .= "<tr class='row $cl' data-name='{$row2['ItemCodeDesc']}' data-id='{$row2['material_id']}' data-cost='{$row2['LastTotalUnitCost']}'><td class='icon-search'>";
            $str .= "{$row2['ItemCode']}</td><td>{$row2['ItemCodeDesc']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;

    } elseif($_REQUEST['t']=='die') {
      $q = "SELECT 'dies' as tbl, die_id as id FROM dies WHERE die_number LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%' LIMIT 25";
      $r = mysqli_query($conn,$q);
      //echo mysqli_error($conn);

      $str = "<table width='100%' cellpadding='4'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $i = 0;
          $r2 = mysqli_query($conn,"SELECT * FROM dies WHERE die_id = {$row['id']} LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $cl='';
            $str .= "<tr class='row $cl' data-name='{$row2['die_number']}' data-id='{$row2['die_id']}'><td class='icon-search'>";
            $str .= "{$row2['die_id']}</td><td>{$row2['die_description']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;

    } elseif($_REQUEST['t']=='doc_center') {
      $q = "SELECT 'doc_center' as tbl, dc_id as id 
        FROM doc_center 
        WHERE (dc_name LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%' 
          OR dc_nicename LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%'
          )
        LIMIT 25";
      $r = mysqli_query($conn,$q);
      //echo mysqli_error($conn);
//echo $q;
      $str = "<table width='100%' cellpadding='4' class='table table-condensed table-bordered bg-light'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $i = 0;
          $r2 = mysqli_query($conn,"SELECT * FROM doc_center JOIN doc_center_categories ON doc_center.dc_cat_id = doc_center_categories.dc_cat_id WHERE dc_id = {$row['id']} LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $cl='';
            $str .= "<tr class='$cl' data-name='{$row2['dc_cat_abbrev']}-{$row2['dc_section']}-{$row2['dc_doc_number']}-{$row2['dc_revision']} {$row2['dc_nicename']}' data-id='{$row2['dc_id']}'>
              <td class='icon-search text-nowrap'>";
            $str .= "{$row2['dc_cat_abbrev']}-{$row2['dc_section']}-{$row2['dc_doc_number']}-{$row2['dc_revision']}</td><td>{$row2['dc_nicename']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;

    } elseif($_REQUEST['t']=='prods') {

      $terms = explode(" ",mysqli_real_escape_string($conn,$_REQUEST['value']));
      $fields = array('wpk_name');

      foreach ($terms as $i => $term) {
        if(trim($term) == '') {
          unset($terms[$i]);
        }
      }

      $q = "(SELECT *
        FROM wp_kits
        JOIN wp_series ON wp_id = wpk_wp_id
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }

      $q .= "AND wp_id = {$_REQUEST['id']}
        AND wpk_deletedate IS NULL 
        ORDER BY wpk_name)";
      $r = mysqli_query($conn,$q);
//echo $q;
      $str = "<table width='100%' cellpadding='4'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){

          $str .= "<tr class='' data-name='{$row['wpk_name']}' data-id='{$row['wpk_id']}'>
            <td class='icon-search'>";
          $str .= "{$row['wp_name']} - {$row['wpk_name']}</td></tr>";
        }
      } else {
        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;


    } elseif($_REQUEST['t']=='quote') {
      $q = "SELECT DISTINCT 'wpquotes' as tbl, wpq_id as id 
        FROM wp_quotes wpq
        WHERE (wpq.wpq_id LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%'
          OR wpq.wpq_name LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%')";
      $r = mysqli_query($conn,$q);
//echo $q;
      //echo mysqli_error($conn);
      $str = "<table width='100%' cellpadding='4'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $i = 0;
          $r2 = mysqli_query($conn,"SELECT * FROM wp_quotes WHERE wpq_id = {$row['id']} LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $str .= "<tr class='' data-name='{$row2['wpq_name']}' data-id='{$row2['wpq_id']}'><td class='icon-search'>";
            $str .= "Quote {$row2['wpq_id']} - {$row2['wpq_name']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;

    } elseif($_REQUEST['t']=='lead') {
      $q = "SELECT 'lead' as tbl, leads_id as id FROM wp_leads WHERE leads_title LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%' LIMIT 25";
      $r = mysqli_query($conn,$q);
//echo $q;
      //echo mysqli_error($conn);
      $str = "<table width='100%' cellpadding='4'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $i = 0;
          $r2 = mysqli_query($conn,"SELECT * FROM wp_leads WHERE leads_id = {$row['id']} LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $str .= "<tr class='' data-name='{$row2['leads_title']}' data-id='{$row2['leads_id']}'><td class='icon-search'>";
            $str .= "{$row2['leads_title']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;
    } elseif($_REQUEST['t']=='project') {
      $q = "SELECT 'project' as tbl, wpp_id as id FROM wp_projects JOIN wp_quotes ON wpq_id = wpp_wpq_id WHERE wpq_name LIKE '%".mysqli_real_escape_string($conn,$_REQUEST['value'])."%' LIMIT 25";
      $r = mysqli_query($conn,$q);
//echo $q;
      //echo mysqli_error($conn);
      $str = "<table width='100%' cellpadding='4'>";
      if (@mysqli_num_rows($r) > 0){
        while ($row = mysqli_fetch_assoc($r)){
          $i = 0;
          $r2 = mysqli_query($conn,"SELECT * FROM wp_projects JOIN wp_quotes ON wpq_id = wpp_wpq_id WHERE wpp_id = {$row['id']} LIMIT 1");
          while ($row2 = mysqli_fetch_array($r2)){
            $str .= "<tr class='' data-name='{$row2['wpq_name']}' data-id='{$row2['wpp_id']}'><td class='icon-search'>";
            $str .= "{$row2['wpq_name']}</td></tr>";
          }
        }
      } else {
//        $str .= "<tr><td width='500'>No records, try a broader search.</td></tr>";
      }
      $str .= "</table>";
      echo $str;

    } else {



// GENERAL SITE SEARCH!

      $terms = explode(" ",mysqli_real_escape_string($conn,$_REQUEST['value']));
      $fields = array('client_customerno','client_customername','client_city','client_state','client_zipcode');

      foreach ($terms as $i => $term) {
        if(trim($term) == '') {
          unset($terms[$i]);
        }
      }

      $q = "(SELECT 'clients' as tbl, client_id as id
        FROM clients c
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }

      $q .= " AND client_deletedate IS NULL 
        ORDER BY client_customername)

        UNION ALL ";

      $fields = array('wpq_id','wpq_name');

      $q .= "(SELECT DISTINCT 'wpquotes' as tbl, wpq_id as id
        FROM wp_quotes wpq
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND wpq_deletedate IS NULL ORDER BY wpq_id)

      UNION ALL ";

      $fields = array('wpp_id');

      $q .= "(SELECT DISTINCT 'projects' as tbl, wpp_id AS id
        FROM wp_projects 
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND (wpp_deletedate IS NULL OR wpp_deletedate < '1980-01-01') ORDER BY wpp_id)

      UNION ALL ";

      $fields = array('leads_project_number','leads_title');

      $q .= "(SELECT DISTINCT 'leads' as tbl, leads_id AS id
        FROM wp_leads l
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND leads_deletedate IS NULL ORDER BY leads_id)

      UNION ALL ";

      $fields = array('wpk_name');

      $q .= "(SELECT DISTINCT 'kits' as tbl, wpk_id AS id
        FROM wp_kits k
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND wpk_deletedate IS NULL 
        ORDER BY wpk_sort, wpk_name)

        UNION ALL ";

      $fields = array('wppl_name');

      $q .= "(SELECT DISTINCT 'products' as tbl, wppl_id AS id
        FROM wp_productlines pl
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND wppl_deletedate IS NULL 
        ORDER BY wppl_name)

        UNION ALL ";

      $fields = array('die_number','die_description');

      $q .= "(SELECT DISTINCT 'dies' as tbl, die_id AS id
        FROM dies
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND die_deletedate IS NULL 
        ORDER BY die_number)

        UNION ALL ";

      $fields = array('part_number','part_custdrawingno','part_custpartno');

      $q .= "(SELECT DISTINCT 'parts' as tbl, part_id AS id
        FROM parts
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND part_deletedate IS NULL 
        ORDER BY part_number)

        UNION ALL ";

      $fields = array('ItemCode','ItemCodeDesc');

      $q .= "(SELECT DISTINCT 'materials' as tbl, material_id AS id
        FROM materials
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " AND material_status > 0 
        ORDER BY ItemCode)

        UNION ALL ";

      $fields = array('quote_id','quote_description','quote_custrefno');

      $q .= "(SELECT DISTINCT 'quotes' as tbl, quote_id AS id
        FROM quotes
        WHERE (";
      foreach ($terms as $i => $term) {
        foreach ($fields as $k => $field) {
          $q .= $field . " LIKE '%".mysqli_real_escape_string($conn,$term)."%' OR ";
        }
        $q = substr($q, 0, strlen($q)-4).') ';
        if($i+1 < sizeof($terms)) {
          $q .= " AND (";
        }
      }
      $q .= " ORDER BY quote_id)";

      $r = mysqli_query($conn,$q);
//echo $q;

      function array_count_values_of($value, $array) {
          $counts = array_count_values($array);
          return $counts[$value];
      }

      $str = "<table width='100%' class='table table-condensed table-striped table-hover'>";
      $str = '<div class="row no-gutters">';
      if (mysqli_num_rows($r) > 0){
        $res = array();
        while ($row = mysqli_fetch_assoc($r)){
          $res[] = $row;
        }

//print_r($res);
        $clients = $leads = $projects = $wpquotes = $kits = $products = $dies = $parts = $quotes = $materials = 0;
        foreach ($res as $k => $v) {
          if($v['tbl'] == 'clients') {
            $clients++;
          } elseif ($v['tbl'] == 'leads') {
            $leads++;
          } elseif ($v['tbl'] == 'wpquotes') {
            $wpquotes++;
          } elseif ($v['tbl'] == 'projects') {
            $projects++;
          } elseif ($v['tbl'] == 'kits') {
            $kits++;
          } elseif ($v['tbl'] == 'products') {
            $products++;
          } elseif ($v['tbl'] == 'dies') {
            $dies++;
          } elseif ($v['tbl'] == 'parts') {
            $parts++;
          } elseif ($v['tbl'] == 'quotes') {
            $quotes++;
          } elseif ($v['tbl'] == 'materials') {
            $materials++;
          }
        }

        $str .= '<div class="col-12 row no-gutters text-center">';
        $str .= '<div class="col results-filter py-2 active" data-type="">View All</div>';
        if($clients > 0) {
          $str .= '<div class="col results-filter py-2" data-type="clients-row">Customers <span class="small">('.$clients.')</span></div>';
        }
        if($leads > 0) {
          $str .= '<div class="col results-filter py-2" data-type="leads-row">Leads <span class="small">('.$leads.')</span></div>';
        }
        if($wpquotes > 0) {
          $str .= '<div class="col results-filter py-2" data-type="wpquotes-row">WP Quotes <span class="small">('.$wpquotes.')</span></div>';
        }
        if($projects > 0) {
          $str .= '<div class="col results-filter py-2" data-type="projects-row">Projects <span class="small">('.$projects.')</span></div>';
        }
        if($kits > 0) {
          $str .= '<div class="col results-filter py-2" data-type="kits-row">Kits <span class="small">('.$kits.')</span></div>';
        }
        if($products > 0) {
          $str .= '<div class="col results-filter py-2" data-type="products-row">Products <span class="small">('.$products.')</span></div>';
        }
        if($dies > 0) {
          $str .= '<div class="col results-filter py-2" data-type="dies-row">Dies <span class="small">('.$dies.')</span></div>';
        }
        if($parts > 0) {
          $str .= '<div class="col results-filter py-2" data-type="parts-row">Parts <span class="small">('.$parts.')</span></div>';
        }
        if($quotes > 0) {
          $str .= '<div class="col results-filter py-2" data-type="quotes-row">Quotes <span class="small">('.$quotes.')</span></div>';
        }
        if($materials > 0) {
          $str .= '<div class="col results-filter py-2" data-type="materials-row">Materials <span class="small">('.$materials.')</span></div>';
        }
        $str .= '</div>';

        foreach ($res as $k => $v) {
          $i = 0;
          if ($v['tbl'] == 'projects'){

            $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center projects-row' href='{$GLOBALS['base_url']}wallprotex/projects/view/{$v['id']}'><span class='results-title'>project</span><br>";
            $r2 = mysqli_query($conn,"SELECT * FROM wp_projects JOIN wp_quotes ON wpq_id = wpp_wpq_id WHERE wpp_id = {$v['id']} LIMIT 1");
            $results = '';
            while ($row2 = mysqli_fetch_array($r2)){
              $return_fields = array();
              $return_fields = array(
                $row2['wpp_id'],
                $row2['wpq_name']
              );

              foreach ($terms as $t) {
                foreach ($return_fields as $k => $return) {
                  $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                }                
              }

              foreach ($return_fields as $k => $return) {
                $return = str_replace('#*', '<span class="match">', $return);
                $return = str_replace('*#', '</span>', $return);
                $return_fields[$k] = $return;
              }
              $results .= "<strong>Project #{$return_fields[0]}</strong><br>{$return_fields[1]}";
            }
            $str .= $results .= "</a>";

          } elseif ($v['tbl'] == 'clients'){
            $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center clients-row' href='{$GLOBALS['base_url']}customers/view/{$v['id']}'><span class='results-title'>customer</span><br>";
            $r2 = mysqli_query($conn,"SELECT * FROM clients WHERE client_id = {$v['id']} LIMIT 1");
            $results = '';
            while ($row2 = mysqli_fetch_array($r2)){
              $return_fields = array();
              $return_fields = array(
                ucwords(strtolower($row2['client_customername'])),
                ucwords(strtolower($row2['client_addressline1'])),
                ucwords(strtolower($row2['client_city'])),
                ucwords(strtolower($row2['client_state'])),
                ucwords(strtolower($row2['client_zipcode']))
              );

              foreach ($terms as $t) {
                foreach ($return_fields as $k => $return) {
                  $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                }                
              }

              foreach ($return_fields as $k => $return) {
                $return = str_replace('#*', '<span class="match">', $return);
                $return = str_replace('*#', '</span>', $return);
                $return_fields[$k] = $return;
              }
              $results .= "<strong>{$return_fields[0]}</strong><br>{$return_fields[1]}<br>{$return_fields[2]}, ".strtoupper($return_fields[3])." {$return_fields[4]}";
            }
            $str .= $results .= "</a>";
          } elseif ($v['tbl'] == 'parts'){

            $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center parts-row' href='{$GLOBALS['base_url']}part/view/{$v['id']}'><span class='results-title'>parts</span><br>";
            $r2 = mysqli_query($conn,"SELECT * FROM parts JOIN quotes ON quote_id = part_quote_id JOIN clients ON client_id = quote_client_id LEFT OUTER JOIN dies ON die_id = quote_die_id WHERE part_id = {$v['id']} AND part_deletedate IS NULL LIMIT 1");
            while ($row2 = mysqli_fetch_array($r2)){

              $results ='';
              $return_fields = array(
                ucwords(strtolower($row2['part_number'])),
                ucwords(strtolower($row2['quote_id'])),
                ucwords(strtolower($row2['die_number'])),
                ucwords(strtolower($row2['part_custdrawingno'])),
                ucwords(strtolower($row2['part_custpartno'])),
                ucwords(strtolower($row2['client_customername']))
              );

              foreach ($terms as $t) {
                foreach ($return_fields as $k => $return) {
                  $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                }                
              }

              foreach ($return_fields as $k => $return) {
                $return = str_replace('#*', '<span class="match">', $return);
                $return = str_replace('*#', '</span>', $return);
                $return_fields[$k] = $return;
              }
              $results .= "<strong>Part {$return_fields[0]}</strong><br>(quote {$return_fields[1]}, die {$return_fields[2]})<br><span class='small'>cust part #{$return_fields[3]}<br>cust drawing #{$return_fields[4]}</span><br>{$return_fields[5]}";

              $str .= $results.'</a>';
            }
          } elseif ($v['tbl'] == 'quotes' && $v['id'] > 0){
            $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center quotes-row' href='{$GLOBALS['base_url']}quotes/view/{$v['id']}'><span class='results-title'>quotes</span><br>";
            $r2 = mysqli_query($conn,"SELECT * FROM quotes q JOIN clients ON client_id = q.quote_client_id LEFT OUTER JOIN dies ON die_id = q.quote_die_id WHERE q.quote_id = {$v['id']} LIMIT 1");

            while ($row2 = mysqli_fetch_array($r2)){
              $results ='';
              $return_fields = array(
                ucwords(strtolower($row2['quote_parent_id'])),
                ucwords(strtolower($row2['quote_revno'])),
                ucwords(strtolower($row2['die_number'])),
                ucwords(strtolower($row2['client_customername']))
              );

              foreach ($terms as $t) {
                foreach ($return_fields as $k => $return) {
                  $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                }                
              }

              foreach ($return_fields as $k => $return) {
                $return = str_replace('#*', '<span class="match">', $return);
                $return = str_replace('*#', '</span>', $return);
                $return_fields[$k] = $return;
              }
              $results .= "<strong>Quote {$return_fields[0]}</strong>";
              if($row2['quote_revno']!='') {
                $results .= " Rev {$return_fields[1]}";
              }
              if($row2['die_id']!='') {
                $results .= "<br>(die {$return_fields[2]})";
              }

              $results .= "<br>{$return_fields[3]}";


              $str .= $results.'</a>';


            }
          } elseif ($v['tbl'] == 'dies'){
            $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center dies-row' href='{$GLOBALS['base_url']}dies/view/{$v['id']}'><span class='results-title'>dies</span><br>";
            $r2 = mysqli_query($conn,"SELECT * FROM dies LEFT OUTER JOIN quotes ON quote_die_id = die_id LEFT OUTER JOIN clients ON client_id = quote_client_id WHERE die_id = {$v['id']} AND die_deletedate IS NULL LIMIT 1");
            while ($row2 = mysqli_fetch_array($r2)){

              $results ='';
              $return_fields = array(
                ucwords(strtolower($row2['die_number'])),
                ucwords(strtolower($row2['client_customername']))
              );

              foreach ($terms as $t) {
                foreach ($return_fields as $k => $return) {
                  $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                }                
              }

              foreach ($return_fields as $k => $return) {
                $return = str_replace('#*', '<span class="match">', $return);
                $return = str_replace('*#', '</span>', $return);
                $return_fields[$k] = $return;
              }
              $results .= "<strong>Die {$return_fields[0]}</strong><br>{$return_fields[1]}";


              $str .= $results.'</a>';

            }
          } elseif ($v['tbl'] == 'leads'){
            $q = "SELECT * FROM wp_leads WHERE leads_id = {$v['id']} AND leads_deletedate IS NULL LIMIT 1";
            $r2 = mysqli_query($conn,$q);
            if(mysqli_num_rows($r2)>0) {
              $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center leads-row' href='{$GLOBALS['base_url']}wallprotex/leads/{$v['id']}'><span class='results-title'>leads</span><br>";
              while ($row2 = mysqli_fetch_array($r2)){
                $results ='';
                $return_fields = array(
                  ucwords(strtolower($row2['leads_project_number'])),
                  ucwords(strtolower($row2['leads_title']))
                );

                foreach ($terms as $t) {
                  foreach ($return_fields as $k => $return) {
                    $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                  }                
                }

                foreach ($return_fields as $k => $return) {
                  $return = str_replace('#*', '<span class="match">', $return);
                  $return = str_replace('*#', '</span>', $return);
                  $return_fields[$k] = $return;
                }
                $results .= "<strong>{$return_fields[0]}</strong><br>{$return_fields[1]}";


                $str .= $results.'</a>';

              }
            }
          } elseif ($v['tbl'] == 'wpquotes'){
            $results = '';
            $q = "SELECT * FROM wp_quotes LEFT OUTER JOIN wp_projects ON wpp_wpq_id = wpq_id WHERE wpq_id = {$v['id']} AND wpq_deletedate IS NULL LIMIT 1";
            $r2 = mysqli_query($conn,$q);
            if(mysqli_num_rows($r2)>0) {
              while ($row2 = mysqli_fetch_array($r2)){
                if($row2['wpp_id']=='') {
                  $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center wpquotes-row' href='{$GLOBALS['base_url']}wallprotex/quotes/view/{$row2['wpq_id']}'><span class='results-title'>quote</span><br>";
                } else {
                  $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center wpquotes-row' href='{$GLOBALS['base_url']}wallprotex/projects/view/{$row2['wpp_id']}'><span class='results-title'>project</span><br>";
                }
                $return_fields = array(
                  ucwords(strtolower($row2['wpq_id'])),
                  ucwords(strtolower($row2['wpq_name']))
                );

                foreach ($terms as $t) {
                  foreach ($return_fields as $k => $return) {
                    $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                  }                
                }

                foreach ($return_fields as $k => $return) {
                  $return = str_replace('#*', '<span class="match">', $return);
                  $return = str_replace('*#', '</span>', $return);
                  $return_fields[$k] = $return;
                }
                $results .= "<strong>{$return_fields[0]}</strong><br>{$return_fields[1]}";


                $str .= $results.'</a>';
              }
            }
          } elseif ($v['tbl'] == 'kits'){
            $results = '';
            $q = "SELECT * FROM wp_kits JOIN wp_series ON wp_id = wpk_wp_id WHERE wpk_id = {$v['id']} AND wpk_deletedate IS NULL LIMIT 1";
            $r2 = mysqli_query($conn,$q);
            if(mysqli_num_rows($r2)>0) {
              $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center kits-row' href='{$GLOBALS['base_url']}wallprotex/kits/{$v['id']}'><span class='results-title'>kits</span><br>";
              while ($row2 = mysqli_fetch_array($r2)){
                $return_fields = array(
                  ucwords(strtolower($row2['wp_name'])),
                  ucwords(strtolower($row2['wpk_name']))
                );

                foreach ($terms as $t) {
                  foreach ($return_fields as $k => $return) {
                    $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                  }                
                }

                foreach ($return_fields as $k => $return) {
                  $return = str_replace('#*', '<span class="match">', $return);
                  $return = str_replace('*#', '</span>', $return);
                  $return_fields[$k] = $return;
                }
                $results .= "<strong>{$return_fields[0]}</strong><br>{$return_fields[1]}";

                $str .= $results.'</a>';
              }
            }
          } elseif ($v['tbl'] == 'products'){
            $results = '';
            $q = "SELECT * FROM wp_productlines JOIN wp_series ON wp_id = wppl_wp_id WHERE wppl_id = {$v['id']} AND wppl_deletedate IS NULL LIMIT 1";
            $r2 = mysqli_query($conn,$q);
            if(mysqli_num_rows($r2)>0) {
              $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center products-row' href='{$GLOBALS['base_url']}wallprotex/products/{$v['id']}'><span class='results-title'>products</span><br>";
              while ($row2 = mysqli_fetch_array($r2)){
                $return_fields = array(
                  ucwords(strtolower($row2['wp_name'])),
                  ucwords(strtolower($row2['wppl_name']))
                );

                foreach ($terms as $t) {
                  foreach ($return_fields as $k => $return) {
                    $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                  }                
                }

                foreach ($return_fields as $k => $return) {
                  $return = str_replace('#*', '<span class="match">', $return);
                  $return = str_replace('*#', '</span>', $return);
                  $return_fields[$k] = $return;
                }
                $results .= "<strong>{$return_fields[0]}</strong><br>{$return_fields[1]}";

                $str .= $results.'</a>';
              }
            }
          } elseif ($v['tbl'] == 'materials'){
            $q = "SELECT * FROM materials WHERE material_id = {$v['id']} LIMIT 1";
//echo $q;
            $r2 = mysqli_query($conn,$q);

            if(mysqli_num_rows($r2)>0) {
              $str .= "<a class='col-6 col-md-3 col-lg-2 p-2 result-item text-center materials-row' href='{$GLOBALS['base_url']}materials/view/{$v['id']}'><span class='results-title'>materials</span><br>";
              while ($row2 = mysqli_fetch_array($r2)){
                $results ='';
                $return_fields = array(
                  ucwords(strtolower($row2['ItemCode'])),
                  ucwords(strtolower($row2['ItemCodeDesc']))
                );

                foreach ($terms as $t) {
                  foreach ($return_fields as $k => $return) {
                    $return_fields[$k] = preg_replace("/$t/i", "#*\$0*#", $return);
                  }                
                }

                foreach ($return_fields as $k => $return) {
                  $return = str_replace('#*', '<span class="match">', $return);
                  $return = str_replace('*#', '</span>', $return);
                  $return_fields[$k] = $return;
                }
                $results .= "<strong>{$return_fields[0]}</strong><br>{$return_fields[1]}";


                $str .= $results.'</a>';

              }
            }

          } elseif ($v['tbl'] == 'users'){
            $str .= "<tr class='row users-row' onclick=\"window.location.href='{$GLOBALS['base_url']}users/view/{$row['id']}/'\"><td width=100% class='icon-user icon-search'>";
            $r2 = mysqli_query($conn,"SELECT * FROM users WHERE user_id = {$row['id']} LIMIT 1");
            if (mysqli_num_rows($r2) > 0){
              while ($row2 = mysqli_fetch_array($r2)){
                if ($i == 0){
                  $str .= $row2['user_first'] . ' ' . $row2['user_last'];
                  $str .= " ({$row2['user_email']})";
                  $str .= "<br>";
                }
                $i++;
              }
            }
            $str .= "</td></tr>";
          }
        }
      } else {
        $str .= "<tr><td width='550'>No records, try a broader search.</td></tr>";
      }
      $str .= "</div>";
      echo $str;
    }
  }
?>