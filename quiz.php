<?php
$category = $_GET['category'] ?? '';
$level    = $_GET['level'] ?? '';

if($category=='' || $level==''){
    header("Location: category.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Quiz</title>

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

/* Container */
.container{
    max-width:950px;
    margin:70px auto;
    background:#ffffff;
    padding:45px;
    border-radius:18px;
    box-shadow:0 25px 50px rgba(0,0,0,0.12);
}

/* Header */
h2{
    text-align:center;
    font-size:32px;
    margin-bottom:15px;
    color:#4f46e5;
}
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    padding:14px 20px;
    background:#eef2ff;
    border-radius:12px;
    font-weight:600;
}
.timer{
    color:#dc2626;
}

/* Questions */
.question{
    margin-bottom:25px;
    background:#f9fafb;
    padding:20px;
    border-radius:14px;
    border:1px solid #e5e7eb;
}
.question p{
    font-weight:600;
    margin-bottom:12px;
}
.question label{
    display:block;
    margin-bottom:8px;
    cursor:pointer;
}

/* Submit */
.submit-btn{
    margin-top:30px;
    padding:14px 45px;
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:#fff;
    border:none;
    border-radius:40px;
    font-size:17px;
    cursor:pointer;
    display:block;
    margin-left:auto;
    margin-right:auto;
}
.submit-btn:hover{
    transform:scale(1.05);
}

/* Responsive */
@media(max-width:600px){
    .container{padding:30px;}
    h2{font-size:26px;}
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">

<h2>📝 Online Quiz</h2>

<div class="top-bar">
    <div>⏱ Time Left: <span class="timer" id="time">60</span> sec</div>
    <div><?= strtoupper($category) ?> | <?= strtoupper($level) ?></div>
</div>

<form method="POST" action="quiz_result.php" id="quizForm">
<input type="hidden" name="category" value="<?= $category ?>">
<input type="hidden" name="level" value="<?= $level ?>">

<div id="questions"></div>

<button class="submit-btn">Submit Quiz</button>
</form>

</div>

<script>
let timeLeft = 60;

/* ================= QUESTIONS DATA ================= */
const questionsData = {
php:{
low:[
{q:"PHP stands for?",a:["Hypertext Preprocessor","Personal Home Page","Private Page"]},
{q:"PHP is?",a:["Server-side","Client-side","Desktop"]},
{q:"Variable symbol?",a:["$","@","#"]},
{q:"PHP file extension?",a:[".php",".html",".js"]},
{q:"Echo is used to?",a:["Print","Scan","Store"]},
{q:"PHP runs on?",a:["Server","Browser","OS"]},
{q:"Correct comment?",a:["//","#","/* */"]},
{q:"Correct PHP tag?",a:["<?php ?>","<php>","<? ?>"]},
{q:"PHP is?",a:["Open Source","Paid","Closed"]},
{q:"Form data method?",a:["POST","PUSH","SEND"]}
],
medium:[
{q:"DB connect function?",a:["mysqli_connect","db_open","mysql_open"]},
{q:"Include file?",a:["include","attach","add"]},
{q:"Session start?",a:["session_start","start_session","session"]},
{q:"POST is?",a:["Superglobal","Loop","Function"]},
{q:"Array index starts?",a:["0","1","-1"]},
{q:"String concat operator?",a:[".","+","&"]},
{q:"Check variable?",a:["isset","check","defined"]},
{q:"Error control?",a:["error_reporting","debug","show_error"]},
{q:"Exit script?",a:["exit","stop","end"]},
{q:"Upload files via?",a:["$_FILES","$_UPLOAD","$_FILE"]}
],
high:[
{q:"Prevent SQL Injection?",a:["Prepared Statements","echo","var_dump"]},
{q:"Hash password?",a:["password_hash","md5","sha1"]},
{q:"Redirect user?",a:["header","goto","redirect"]},
{q:"OOP keyword?",a:["class","object","define"]},
{q:"Destructor method?",a:["__destruct","destroy","end"]},
{q:"Traits used for?",a:["Code reuse","Security","DB"]},
{q:"Namespace avoids?",a:["Conflict","Loop","Error"]},
{q:"Final keyword?",a:["Restrict override","Scope","Loop"]},
{q:"Magic method?",a:["__construct","create","init"]},
{q:"Session superglobal?",a:["$_SESSION","$SESSION","$_SESS"]}
]
},
java:{
low:[
{q:"Java developed by?",a:["Sun Microsystems","Google","IBM"]},
{q:"Java file extension?",a:[".java",".js",".class"]},
{q:"Java is?",a:["OOP","Procedural","Script"]},
{q:"main() returns?",a:["void","int","string"]},
{q:"Print statement?",a:["System.out.println","print","echo"]},
{q:"JVM stands for?",a:["Java Virtual Machine","Java VM","Joint VM"]},
{q:"Platform?",a:["Independent","Dependent","OS"]},
{q:"Loop keyword?",a:["for","repeat","iterate"]},
{q:"Class keyword?",a:["class","define","newclass"]},
{q:"Array index?",a:["0","1","-1"]}
],
medium:[
{q:"Inheritance keyword?",a:["extends","inherits","implements"]},
{q:"Interface keyword?",a:["interface","implements","class"]},
{q:"Constructor name?",a:["Same as class","Any","Main"]},
{q:"Garbage collection?",a:["Automatic","Manual","None"]},
{q:"Exception base?",a:["Throwable","Bug","Error"]},
{q:"Static belongs to?",a:["Class","Object","Method"]},
{q:"Wrapper class?",a:["Integer","int","num"]},
{q:"Thread start?",a:["start","runNow","begin"]},
{q:"Access modifier?",a:["public","open","free"]},
{q:"Package groups?",a:["Classes","Files","Loops"]}
],
high:[
{q:"Multiple inheritance?",a:["Interface","Class","Method"]},
{q:"Allows duplicates?",a:["List","Set","Map"]},
{q:"HashMap stores?",a:["Key-Value","Index","Tree"]},
{q:"Lambda added in?",a:["Java 8","Java 6","Java 10"]},
{q:"Stream API?",a:["Java 8","Java 7","Java 9"]},
{q:"Thread safety?",a:["Synchronized","Speed","IO"]},
{q:"JDBC used for?",a:["DB","UI","API"]},
{q:"Checked exception?",a:["Compile-time","Runtime","Logic"]},
{q:"Comparable sorts?",a:["Single","Multiple","None"]},
{q:"Final class?",a:["No inheritance","No object","No method"]}
]
},
react:{
low:[
{q:"React developed by?",a:["Facebook","Google","Microsoft"]},
{q:"React is?",a:["Library","Framework","Language"]},
{q:"JSX stands for?",a:["JavaScript XML","JS Syntax","JS X"]},
{q:"Component type?",a:["Function","Loop","Array"]},
{q:"UI means?",a:["User Interface","Unique ID","Universal"]},
{q:"React uses?",a:["Virtual DOM","Real DOM","XML"]},
{q:"Props are?",a:["Read-only","Mutable","Static"]},
{q:"State stores?",a:["Data","Style","Route"]},
{q:"Render returns?",a:["JSX","HTML","CSS"]},
{q:"Export used for?",a:["Reuse","Delete","Hide"]}
],
medium:[
{q:"State hook?",a:["useState","useEffect","useRef"]},
{q:"Effect hook?",a:["useEffect","useState","useMemo"]},
{q:"Key helps?",a:["Identify list","Style","Speed"]},
{q:"Router library?",a:["react-router","redux","axios"]},
{q:"Controlled input?",a:["State","DOM","CSS"]},
{q:"Fragment tag?",a:["<>","div","span"]},
{q:"Context API?",a:["Global state","CSS","API"]},
{q:"Pure component?",a:["Optimized","Styled","Loop"]},
{q:"Event handling?",a:["CamelCase","Lower","Snake"]},
{q:"Global store?",a:["Redux","Axios","Router"]}
],
high:[
{q:"Run once effect?",a:["useEffect(()=>{},[])","useState","useMemo"]},
{q:"useCallback?",a:["Cache function","Loop","State"]},
{q:"Redux stores?",a:["Global state","Local","CSS"]},
{q:"Thunk used for?",a:["Async","Sync","Style"]},
{q:"Virtual DOM improves?",a:["Performance","Security","Design"]},
{q:"HOC means?",a:["Higher Order Component","High Output","Hybrid Object"]},
{q:"Lazy loading?",a:["Code split","Cache","Style"]},
{q:"StrictMode?",a:["Debug","Deploy","Build"]},
{q:"Concurrent React?",a:["Async render","CSS","API"]},
{q:"React 18 feature?",a:["Automatic batching","Hooks","JSX"]}
]
}
};

const category = "<?= $category ?>";
const level = "<?= $level ?>";
const qDiv = document.getElementById("questions");

questionsData[category][level].forEach((item,i)=>{
    let html = `<div class="question"><p>Q${i+1}. ${item.q}</p>`;
    item.a.forEach(opt=>{
        html+=`<label><input type="radio" name="q${i}" value="${opt}" required> ${opt}</label>`;
    });
    html+=`</div>`;
    qDiv.innerHTML+=html;
});

// TIMER
setInterval(()=>{
    timeLeft--;
    document.getElementById("time").innerText=timeLeft;
    if(timeLeft<=0){
        alert("Time Over! Quiz Submitted");
        document.getElementById("quizForm").submit();
    }
},1000);
</script>

<?php include 'footer.php'; ?>
</body>
</html>
