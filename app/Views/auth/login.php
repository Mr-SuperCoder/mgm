```html
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MGM Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}


/* BACKGROUND */

body{

    min-height:100vh;

    margin:0;

    overflow:hidden;

    background:
    linear-gradient(-45deg,#020617,#0f172a,#1d4ed8,#2563eb);

    background-size:400% 400%;

    animation:bgMove 12s ease infinite;

}


@keyframes bgMove{

    0%{
        background-position:0% 50%;
    }

    50%{
        background-position:100% 50%;
    }

    100%{
        background-position:0% 50%;
    }

}


/* CENTER HOLDER */

.login-wrapper{

    width:100%;

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    position:relative;

    z-index:5;

}



/* FLOATING SHAPES */

.shape{

    position:absolute;

    border-radius:50%;

    background:rgba(255,255,255,.08);

    backdrop-filter:blur(8px);

    animation:float 8s ease-in-out infinite;

}


.shape.one{

    width:250px;

    height:250px;

    top:-100px;

    left:-80px;

}


.shape.two{

    width:350px;

    height:350px;

    bottom:-150px;

    right:-100px;

    animation-delay:2s;

}


.shape.three{

    width:120px;

    height:120px;

    top:20%;

    right:15%;

    animation-delay:4s;

}



@keyframes float{

    50%{

        transform:translateY(-30px);

    }

}




/* LOGIN CARD */

.login-card{

    width:350px;

    padding:28px;

    border-radius:25px;

    background:
    rgba(255,255,255,.12);

    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.2);

    box-shadow:
    0 20px 50px rgba(0,0,0,.35);

    animation:show .8s ease;

}



@keyframes show{

    from{

        opacity:0;

        transform:scale(.95);

    }


    to{

        opacity:1;

        transform:scale(1);

    }

}



/* LOGO */

.logo{

    width:80px;

    height:80px;

    margin:0 auto 15px;

    border-radius:50%;

    overflow:hidden;

    padding:4px;

    background:
    linear-gradient(135deg,#60a5fa,#2563eb);

    box-shadow:
    0 8px 25px rgba(0,0,0,.3);

}


.logo img{

    width:100%;

    height:100%;

    object-fit:cover;

    border-radius:50%;

}



/* TEXT */

h2{

    color:white;

    text-align:center;

    font-size:26px;

    font-weight:800;

    letter-spacing:2px;

}


.subtitle{

    text-align:center;

    color:#cbd5e1;

    font-size:14px;

    margin-bottom:20px;

}



/* INPUTS */

.input-box{

    position:relative;

}


.input-box i{

    position:absolute;

    left:17px;

    top:50%;

    transform:translateY(-50%);

    color:#93c5fd;

}


.form-control{

    height:50px;

    padding-left:45px;

    padding-right:45px;

    border:none;

    border-radius:13px;

    background:
    rgba(255,255,255,.12);

    color:white;

}


.form-control::placeholder{

    color:#cbd5e1;

}


.form-control:focus{

    background:
    rgba(255,255,255,.18);

    color:white;

    box-shadow:
    0 0 0 3px rgba(59,130,246,.35);

}



/* PASSWORD */

.password-toggle{

    position:absolute;

    right:15px;

    top:50%;

    transform:translateY(-50%);

    color:white;

    cursor:pointer;

}



/* BUTTON */

.btn-login{

    height:50px;

    border-radius:13px;

    border:none;

    background:
    linear-gradient(135deg,#3b82f6,#2563eb);

    font-weight:700;

    transition:.3s;

}


.btn-login:hover{

    transform:translateY(-3px);

    box-shadow:
    0 15px 30px rgba(37,99,235,.45);

}



/* FOOTER */

.copyright{

    text-align:center;

    margin-top:18px;

    color:#cbd5e1;

    font-size:12px;

}



/* MOBILE */

@media(max-width:480px){


    .login-wrapper{

        padding:15px;

    }


    .login-card{

        width:100%;

        max-width:350px;

        padding:25px;

    }


    .shape.two{

        width:250px;

        height:250px;

    }


}


</style>

</head>


<body>


<div class="shape one"></div>

<div class="shape two"></div>

<div class="shape three"></div>



<div class="login-wrapper">


<div class="login-card">


<div class="logo">

<img src="/images/logo.jpeg" alt="MGM Logo">

</div>



<h2>MGM</h2>


<p class="subtitle">
Motor Goods Management System
</p>



<?php if(session()->getFlashdata('error')): ?>

<div class="alert alert-danger">

<?= session()->getFlashdata('error') ?>

</div>

<?php endif; ?>



<form method="post" action="<?= site_url('auth/login/auth') ?>">



<div class="mb-3 input-box">

<i class="fa fa-user"></i>

<input

type="text"

name="username"

class="form-control"

placeholder="Username"

required>

</div>



<div class="mb-4 input-box">

<i class="fa fa-lock"></i>


<input

id="password"

type="password"

name="password"

class="form-control"

placeholder="Password"

required>


<span class="password-toggle" onclick="showPassword()">

<i id="eye" class="fa fa-eye"></i>

</span>


</div>



<button class="btn btn-primary btn-login w-100">

<i class="fa fa-right-to-bracket me-2"></i>

Login

</button>



</form>



<div class="copyright">

© 2026 MGM Inventory System

</div>



</div>


</div>



<script>

function showPassword(){

let pass=document.getElementById("password");

let eye=document.getElementById("eye");


if(pass.type==="password"){

    pass.type="text";

    eye.classList.remove("fa-eye");

    eye.classList.add("fa-eye-slash");

}

else{

    pass.type="password";

    eye.classList.remove("fa-eye-slash");

    eye.classList.add("fa-eye");

}

}

</script>


</body>

</html>

