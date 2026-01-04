<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?></title>
    <?php include 'includes_top.php';?>
</head>
<body class="sidebar-mini">
    
<?php
    if($this->session->userdata('is_login') == 1  || $this->input->get('token')):
    if($this->session->userdata('user_role') == 1){
        $role = 'admin';
    }
    if($this->session->userdata('user_role') == 2 || $this->input->get('token')){
        $role = 'user';
    }
?>  <div class="wrapper">
        <?php if (!$this->input->get('token')) : ?>
        <?php include 'header.php' ?>
        <?php include $role.'/'.'navigation.php' ?>
        <?php endif; ?>
                    <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <?php include $role.'/'.$page_name.'.php';?>
                    <!-- END PLACE PAGE CONTENT HERE -->
    </div>
<?php   
    endif;
	include 'footer.php';
?>
</body>
</html>