<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Select Quiz Category</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body{
    min-height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CONTAINER */
.container{
    width:100%;
    max-width:720px;
    background:rgba(255,255,255,0.15);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-radius:18px;
    padding:45px;
    box-shadow:0 20px 45px rgba(0,0,0,0.25);
    text-align:center;
    color:#fff;
    animation: fadeIn 0.8s ease;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(25px);}
    to{opacity:1; transform:translateY(0);}
}

/* HEADINGS */
h2{
    font-size:30px;
    margin-bottom:8px;
}
.subtitle{
    opacity:0.9;
    margin-bottom:25px;
}

/* TIMER INFO */
.timer-box{
    background:rgba(255,255,255,0.2);
    padding:14px;
    border-radius:12px;
    margin-bottom:35px;
    font-weight:600;
    color:#ffe4e6;
}

/* SECTIONS */
.section{
    margin-bottom:30px;
}
.section h3{
    margin-bottom:15px;
    font-size:18px;
    letter-spacing:0.5px;
}

/* BUTTON GROUP */
.btn-group{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:12px;
}
.btn-group button{
    padding:12px 30px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#6366f1,#4f46e5);
    color:#fff;
    font-size:15px;
    cursor:pointer;
    transition:all 0.3s ease;
    box-shadow:0 6px 15px rgba(0,0,0,0.2);
}
.btn-group button:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 22px rgba(0,0,0,0.3);
}
.btn-group button.active{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

/* START BUTTON */
.start-btn{
    margin-top:35px;
    padding:15px 55px;
    background:linear-gradient(135deg,#facc15,#eab308);
    color:#1f2937;
    border:none;
    border-radius:40px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}
.start-btn:hover{
    transform:scale(1.05);
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        margin:20px;
        padding:30px;
    }
    h2{
        font-size:24px;
    }
}
</style>
</head>

<body>



<div class="container">

<h2>🚀 Start Online Quiz</h2>
<p class="subtitle">Choose your technology & difficulty</p>

<div class="timer-box">
⏱ Quiz Duration: <strong>60 Seconds</strong>
</div>

<form action="quiz.php" method="GET">

<!-- CATEGORY -->
<div class="section">
<h3>📚 Select Category</h3>
<div class="btn-group">
    <button type="button" onclick="selectCategory('php',this)">PHP</button>
    <button type="button" onclick="selectCategory('java',this)">Java</button>
    <button type="button" onclick="selectCategory('react',this)">React</button>
</div>
</div>

<!-- LEVEL -->
<div class="section">
<h3>🎯 Select Level</h3>
<div class="btn-group">
    <button type="button" onclick="selectLevel('low',this)">Low</button>
    <button type="button" onclick="selectLevel('medium',this)">Medium</button>
    <button type="button" onclick="selectLevel('high',this)">High</button>
</div>
</div>

<input type="hidden" name="category" id="category">
<input type="hidden" name="level" id="level">

<button class="start-btn">Start Quiz</button>

</form>

</div>

<script>
function selectCategory(c,btn){
    document.getElementById("category").value = c;
    document.querySelectorAll(".section:nth-of-type(1) button")
        .forEach(b=>b.classList.remove("active"));
    btn.classList.add("active");
}

function selectLevel(l,btn){
    document.getElementById("level").value = l;
    document.querySelectorAll(".section:nth-of-type(2) button")
        .forEach(b=>b.classList.remove("active"));
    btn.classList.add("active");
}
</script>



</body>
</html>
