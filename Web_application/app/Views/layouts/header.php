<?php 

if(!active('profile_log_search',$activePage)){
 
if(isset($_SESSION["searched"])){
    unset($_SESSION["searched"]);
}
 

}


function active(string $page,string $current):string{
    
    return $page === $current ? 'activelink':'';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social-net</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
     <?php if (active('forum/forum',$activePage)): ?>
          <script src="assets/js/dropdown.js"></script>
          <script src="assets/js/update_like_dislike.js"></script>
        <link rel="stylesheet" href="assets/css/topic_list.css">
         <link rel="stylesheet" href="assets/css/pagination.css">
    <?php endif; ?>
       <?php if (active('forum/add_topic',$activePage)): ?>
          <script src="assets/js/dropdown.js"></script>
        <link rel="stylesheet" href="assets/css/topic_list.css">
         <link rel="stylesheet" href="assets/css/pagination.css">
         <link rel="stylesheet" href="assets/css/table.css">
    <?php endif; ?>
     <?php if($_SESSION["user"]["accounttype"] === 1 || active('forum/forum',$activePage)): ?>
    <link rel="stylesheet" href="assets/css/dropdown.css">
      <script src="assets/js/dropdown.js"></script>
       <?php endif; ?>
    <?php if (active('address/update',$activePage)): ?>
        <script src="assets/js/update_address.js"></script>
    <?php elseif (active('profile_log',$activePage) || active('profile_log_search',$activePage) || active('admin/database_logger',$activePage)
        || active("admin/database_logger_search",$activePage) || active("admin/user_management",$activePage) || active("admin/user_management_search",$activePage) 
        || active('admin/list_of_banned_users',$activePage) || active('admin/banned_users_search',$activePage) || active('admin/list_of_active_users',$activePage) || active('admin/list_of_active_users_search',$activePage)
        || active('admin/list_of_inactive_users',$activePage) || active('admin/list_of_inactive_users_search',$activePage)) : ?>
         <link rel="stylesheet" href="assets/css/table.css">
         <link rel="stylesheet" href="assets/css/pagination.css">
    <?php else: ?>
         <script src="assets/js/js.js"></script>
    <?php endif; ?>

</head>
<body>
    <header>
        <h1>Social network</h1>
        <div id="profilePicture">
             <?php if(!isset($_SESSION['user']['url']) || !isset($_SESSION['user']['alt'])): ?>
            <img src="https://static.vecteezy.com/system/resources/thumbnails/057/068/323/small/single-fresh-red-strawberry-on-table-green-background-food-fruit-sweet-macro-juicy-plant-image-photo.jpg" alt="profilePicture" class="pp">
            <?php else: ?>
            <img src="<?= $_SESSION['user']['url'] ?>" alt="<?= $_SESSION['user']['alt'] ?>" class="pp">
            <?php endif; ?>
        </div>
        <nav>
<!--urls for all unregistered and not logged in users -->
<a href="index.php" class="<?= active('index',$activePage) ?>">Home page</a>
<!--urls for non logged in users -->
<?php if(!isset($_SESSION['user'])): ?>
<a href="index.php?page=register" class="<?= active('register',$activePage) ?>">Registration</a>
<a href="index.php?page=login" class="<?= active('login',$activePage) ?>">Login</a>
<?php else: ?>
<!-- Logout - all logged in users -->
 
 <a href="index.php?page=users/profile" class="<?= active('users/profile',$activePage);    setcookie("selected","",1);
        setcookie("selectedCity","",1); ?>">User profile</a>
<!-- for admins -->
 <?php if($_SESSION["user"]["accounttype"] === 1): ?>
 <div class="dropdown">
  <button onclick="myFunction()" class="dropbtn">User management</button>
  <div id="myDropdown" class="dropdown-content">
    <input type="text" placeholder="Search.." id="myInput" onkeyup="filterFunction()">
    <a href="?page=profile_log&pag=1">Profile logs</a>
    <a href="?page=admin/database_logger">Database logger</a>
    <a href="?page=admin/user_management">User management</a>
    <a href="?page=admin/list_of_banned_users&pag=1">List of banned users</a>
    <a href="?page=admin/list_of_active_users&pag=1">List of active users</a>
    <a href="?page=admin/list_of_inactive_users&pag=1">List of inactive users</a>
  </div>
</div>
<?php endif; ?>
    <a href="index.php?page=forum/forum" class="<?= active('forum/forum',$activePage) ?><?= active('forum/add_topic',$activePage) ?>">Forum</a>
    <?php if (active('forum/forum',$activePage)): ?>
        
         <div class="dropdown">
  <button onclick="showForumDropdown()" class="dropbtn">Forum options</button>
  <div id="myDropdown2" class="dropdown-content">
    <input type="text" placeholder="Search.." id="myInput2" onkeyup="filter_forum_options()">
    <a href="?page=forum/add_topic">Add new topic</a>
  </div>
</div>
    <?php endif; ?>
    <a href="index.php?page=logout">Logout</a>
 <?php  endif; ?>
        </nav>
        

    </header>