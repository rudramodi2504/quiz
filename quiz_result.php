<?php
if(!isset($_POST['category']) || !isset($_POST['level'])){
    header("Location: category.php");
    exit();
}

$category = $_POST['category'];
$level    = $_POST['level'];

/* ================= CORRECT ANSWERS ================= */
$answers = [
'php'=>[
'low'=>[
"Hypertext Preprocessor","Server-side","$",".php","Print","Server","//","<?php ?>","Open Source","POST"
],
'medium'=>[
"mysqli_connect","include","session_start","Superglobal","0",".","isset","error_reporting","exit","_FILES"
],
'high'=>[
"Prepared Statements","password_hash","header","class","__destruct","Code reuse","Conflict","Restrict override","__construct","
_SESSION"
]
],
'java'=>[
'low'=>[
"Sun Microsystems",".java","OOP","void","System.out.println","Java Virtual Machine","Independent","for","class","0"
],
'medium'=>[
"extends","interface","Same as class","Automatic","Throwable","Class","Integer","start","public","Classes"
],
'high'=>[
"Interface","List","Key-Value","Java 8","Java 8","Synchronized","DB","Compile-time","Single","No inheritance"
]
],
'react'=>[
'low'=>[
"Facebook","Library","JavaScript XML","Function","User Interface","Virtual DOM","Read-only","Data","JSX","Reuse"
],
'medium'=>[
"useState","useEffect","Identify list","react-router","State","<>","Global state","Optimized","CamelCase","Redux"
],
'high'=>[
"useEffect(()=>{},[])","Cache function","Global state","Async","Performance","Higher Order Component","Code split","Debug","Async render","Automatic batching"
]
]
];

$score = 0;
$total = 10;

for($i=0;$i<$total;$i++){
    if(isset($_POST["q$i"]) && $_POST["q$i"] == $answers[$category][$level][$i]){
        $score++;
    }
}

$percentage = ($score / $total) * 100;

if($percentage >= 80){
    $status = "Excellent 🎉";
    $color  = "#16a34a";
}elseif($percentage >= 50){
    $status = "Good 👍";
    $color  = "#2563eb";
}else{
    $status = "Needs Improvement 😐";
    $color  = "#dc2626";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Quiz Result</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}
body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
}

/* Card */
.result-box{
    max-width:650px;
    margin:90px auto;
    background:#fff;
    padding:45px;
    border-radius:22px;
    box-shadow:0 25px 50px rgba(0,0,0,0.12);
    text-align:center;
}

/* Title */
.result-box h2{
    font-size:32px;
    margin-bottom:15px;
    color:#4f46e5;
}

/* Info */
.info{
    background:#eef2ff;
    padding:15px;
    border-radius:14px;
    margin-bottom:30px;
    font-weight:600;
}

/* Score */
.score{
    font-size:60px;
    font-weight:800;
    color:#111827;
}
.score span{
    font-size:22px;
    color:#6b7280;
}

/* Status */
.status{
    margin-top:15px;
    font-size:22px;
    font-weight:700;
    color:<?= $color ?>;
}

/* Buttons */
.actions{
    margin-top:35px;
    display:flex;
    justify-content:center;
    gap:20px;
}
.actions a{
    text-decoration:none;
    padding:14px 34px;
    border-radius:40px;
    font-weight:600;
    font-size:16px;
    transition:.3s;
}
.retry{
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:#fff;
}
.home{
    background:#e5e7eb;
    color:#111827;
}
.actions a:hover{
    transform:scale(1.08);
}

/* Responsive */
@media(max-width:600px){
    .result-box{padding:30px;}
    .score{font-size:48px;}
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="result-box">

<h2>🏆 Quiz Result</h2>

<div class="info">
Category: <b><?= strtoupper($category) ?></b> |
Level: <b><?= strtoupper($level) ?></b>
</div>

<div class="score">
<?= $score ?> <span>/ <?= $total ?></span>
</div>

<div class="status">
<?= $percentage ?>% – <?= $status ?>
</div>

<div class="actions">
<a href="category.php" class="retry">Try Again</a>
<a href="home.php" class="home">Home</a>
</div>

</div>

<?php include 'footer.php'; ?>
</body>
</html>
