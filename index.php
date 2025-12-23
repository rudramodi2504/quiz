<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Quiz & Typing Website</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Poppins', Arial, sans-serif;
}

body{
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
}

/* ===== CAROUSEL ===== */
.carousel{
    max-width:1100px;
    margin:40px auto;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
    border:2px solid rgba(255,255,255,0.2);
}

.slides{
    display:flex;
    transition:0.8s ease-in-out;
}

.slide{
    min-width:100%;
}

.slide img{
    width:100%;
    height:350px;
    object-fit:cover;
    transition: transform 0.5s;
}

.slide img:hover{
    transform: scale(1.05);
}

/* ===== MAIN CONTAINER ===== */
.container{
    max-width:1100px;
    margin:50px auto;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    padding:50px 30px;
    border-radius:18px;
    box-shadow:0 25px 50px rgba(0,0,0,0.25);
    text-align:center;
    color:#fff;
}

.container h2{
    font-size:32px;
    color:#fff;
    margin-bottom:10px;
}

.container p{
    font-size:16px;
    color:rgba(255,255,255,0.9);
    margin-bottom:40px;
}

/* ===== CARDS ===== */
.cards{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
}

.card{
    width:320px;
    background:rgba(255,255,255,0.15);
    padding:35px 25px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
    transition:0.4s;
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,0.2);
}

.card:hover{
    transform:translateY(-15px) scale(1.03);
    box-shadow:0 25px 50px rgba(0,0,0,0.35);
}

.card h3{
    font-size:24px;
    color:#fff;
    margin-bottom:15px;
}

.card p{
    font-size:15px;
    color:rgba(255,255,255,0.9);
    margin-bottom:25px;
}

/* ===== BUTTON DESIGN ===== */
.btn{
    display:inline-block;
    padding:12px 28px;
    font-size:16px;
    border-radius:30px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
    text-decoration:none;
    transition:0.4s;
    font-weight:600;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}

.btn:hover{
    background:linear-gradient(135deg,#16a34a,#0f9d3f);
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,0.3);
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .slide img{height:220px;}
    .card{width:100%;}
}
</style>
</head>
<body>

<!-- ===== CAROUSEL ===== -->
<div class="carousel">
    <div class="slides">
        <div class="slide"><img src="images/quiz.png" alt="Quiz"></div>
        <div class="slide"><img src="images/image.png" alt="Typing"></div>
        <div class="slide"><img src="images/key.png" alt="Knowledge"></div>
    </div>
</div>

<!-- ===== HOME CONTENT ===== -->
<div class="container">
    <h2>Welcome to Quiz & Typing Skill Platform</h2>
    <p>Improve your <b>knowledge</b> with quizzes and enhance your <b>typing speed & accuracy</b> in one place.</p>

    <div class="cards">
        <div class="card">
            <h3>🧠 Online Quiz</h3>
            <p>Attempt MCQ quizzes and check your knowledge instantly.</p>
            <a href="category.php" class="btn">Start Quiz</a>
        </div>

        <div class="card">
            <h3>⌨️ Typing Test</h3>
            <p>Test your typing speed, accuracy and improve daily.</p>
            <a href="typing_test.php" class="btn">Start Typing</a>
        </div>
    </div>
</div>

<!-- ===== CAROUSEL SCRIPT ===== -->
<script>
let index = 0;
const slides = document.querySelector('.slides');
const total = document.querySelectorAll('.slide').length;

setInterval(()=>{
    index = (index + 1) % total;
    slides.style.transform = `translateX(-${index*100}%)`;
},3000);
</script>

<?php include "footer.php"; ?>
</body>
</html>
