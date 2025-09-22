<?php
  $page='login';
  include_once('./includes/header.php');
?>
<?php 
  if(isset($_GET['type']) && $_GET['type']=='passwordreset') {
?>
  <form class="form-signin" role="form" action="<?= $GLOBALS['base_url'];?>" method="POST">
    <input type="hidden" name="email" value="<?=$_GET['user'];?>">
    <h2 class="form-signin-heading">Set Your Password</h2>
    <input type="password" class="form-control setpassword" placeholder="Password" name="setpassword" autofocus>
    <input type="password" class="form-control confirmpassword" placeholder="Confirm Password" name="passwordconfirm">
    <button class="btn btn-lg btn-primary btn-block setpasswordtbn" type="button">Set Password</button>
    <div class="mssg"></div>
  </form>
<?php
  } else {
    if(@$_GET['requested_page']!='') {
      if(strstr($_SERVER['SERVER_NAME'], 'localhost')) {
        $req = str_replace("/itascaplastics/", "", $_GET['requested_page']);
      } else {
        $req = str_replace("/parts/", "", $_GET['requested_page']);
      }
    }
    if(isset($_GET['mssg'])) {
      echo '<h5 class="text-center text-danger my-5 py-3" style="border:1px solid #ccc">'.$_GET['mssg'].'</h5>';
    }
?>  
  <form class="form-signin" role="form" action="<?php echo $GLOBALS['base_url'].@$req;?>" method="POST">
    <h2 class="form-signin-heading">Please Sign In</h2>
    <input type="text" class="form-control" placeholder="Email" name="email" required autofocus>
    <input type="password" class="form-control" placeholder="Password" name="password">
    <label class="checkbox">
      <input type="checkbox" value="remember-me"> Remember me
    </label>
    <button class="btn btn-lg btn-primary btn-block" type="submit">Sign in</button>
  </form>
  <div>
    <a href="../status/" class="btn btn-primary">Line Status</a>
  </div>
<?php
  }
?>
<?php
  include_once('./includes/footer.php');
?>
