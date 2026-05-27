<?php

session_start();

$name=$_SESSION['name'] ?? null;
$alerts=$_SESSION['alerts'] ?? [];
$active_form=$_SESSION['active_form'] ?? '';
session_unset();

if($name !==null) $_SESSION['name']=$name;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="lg1.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <header>
        <a href="#" class="logo">FOODIES</a>
        <nav>
            <a href="#" >HOME</a>
            <a href="#">ABOUT</a>
            <a href="#">Services</a>
            <a href="#">Contact</a>
        </nav>
        <div class="user">
            <?php if(!empty($name)):?>
            <div class="profile">
            <div class="circle"><?=strtoupper($name[0]);?></div>
            <div class="drop">
                <a href="#">my account</a>
                <a href="#">logout</a>
            </div>
            </div>
            <?php else: ?>
            <button type="button" class="login-btn-modal">Login</button>
            <?php endif;?>
        </div>
    </header>
    <section>
        <h1>Hey <?=$name ?? 'Developer'?>!</h1>
    </section>

    <?php if(!empty($alerts)):?>
    <div class="alertbox">
        <?php foreach($alerts as $alert):?>
        <div class="alert <?=$alert['type']; ?>">
            <i class="bx <?= $alert['type'] === 'success' ? 'bx-check-shield' : 'bxs-x-shield';?>'> </i>
            <span><?= $alert['message']; ?></span>
        </div>
        <?php endforeach;?>
    </div>
    <?php endif;?> 
    <div class= "container <?= $active_form==='register' ? 'show slide': ($active_form==='login' ? 'show': '');?>">
        <button type="button" class="close-btn"><i class="bx bx-x" ></i></button>

        <div class="form-box login">
            <h2>login</h2>
            <form action="auth_process.php" method="post">
                <div class="input-box">
                   <input type="email" name="email" placeholder="email" required> 
                   <i class="bx bx-envelope" ></i>
                </div>
                <div class="input-box">
                   <input type="password" name="password" placeholder="Password" required>
                   <i class='bx bxs-lock-alt'></i>
                </div>
                <button type="submit" name="login" class="btn">Login</button>
                <p>Dont have an account?<a href="#" class="register-link">Register</a></p>


            </form>
        </div>
       
        <div class="form-box register">
            <h2>register</h2>
            <form action="auth_process.php"  method="post">
                <div class="input-box">
                   <input type="text" name="name" placeholder="name" required> 
                   <i class="bxf bx-user" ></i>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="email" required>
                    <i class="bx bx-envelope" ></i>
                </div>
                <div class="input-box">
                   <input type="password" name="password" placeholder="Password" required>
                   <i class='bx bxs-lock-alt'></i>
                </div>
                <button type="submit" name="register_btn" class="btn">Register</button>
                <p>Already have an account?<a href="#" class="login-link">Login</a></p>


            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>