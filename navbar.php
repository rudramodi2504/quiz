<!-- navbar.php -->
<style>
/* ===== Global Styles ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Poppins', Arial, sans-serif;
}

/* Body */
body{
    background: #f4f6fb;
    color: #333;
    min-height: 100vh;
}

/* Navbar */
.navbar{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    position: sticky;
    top: 0;
    z-index: 1000;
    margin: 10px 20px;
}

/* Logo */
.logo{
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
    background: linear-gradient(135deg,#4e4ef7,#6a6aff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Nav Links */
.nav-links{
    list-style: none;
    display: flex;
    gap: 25px;
}

.nav-links li a{
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    color: #333;
    padding: 8px 14px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* Hover Effects */
.nav-links li a:hover{
    background: linear-gradient(135deg,#4e4ef7,#6a6aff);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* Register Button */
.nav-links li a.register{
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color: #fff;
}
.nav-links li a.register:hover{
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* Login Button */
.nav-links li a.login{
    border: 1px solid #333;
    padding: 8px 16px;
}
.nav-links li a.login:hover{
    background: linear-gradient(135deg,#4e4ef7,#6a6aff);
    color: #fff;
    border: none;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* Responsive */
@media(max-width:768px){
    .navbar{
        flex-direction: column;
        gap: 15px;
    }
    .nav-links{
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<div class="navbar">
    <div class="logo">QuizTyping</div>
    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="category.php">Quiz</a></li>
        <li><a href="typing_test.php">Typing Test</a></li> 
        <li><a href="register.php" class="register">Register</a></li>
        <li><a href="login.php" class="login">Login</a></li>
    </ul>
</div>
