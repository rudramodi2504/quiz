<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Typing Speed Test</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Arial, sans-serif;}
body{background:#f4f7ff;}
.container{max-width:1100px;margin:50px auto;text-align:center;}
h1{font-size:46px;color:#5b5bf0;}
.subtitle{margin-top:10px;color:#6b7280;font-size:18px;}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin:40px 0;}
.stat-card{background:#fff;padding:25px;border-radius:14px;box-shadow:0 6px 16px rgba(0,0,0,0.08);}
.stat-card h2{font-size:32px;}
.stat-card span{color:#6b7280;}
.test-box{background:#fff;padding:30px;border-radius:18px;box-shadow:0 10px 25px rgba(0,0,0,0.08);margin-top:20px;}
.progress-bar{width:100%;height:10px;background:#edf0f7;border-radius:20px;overflow:hidden;margin-bottom:10px;}
.progress{height:100%;width:0%;background:#5b5bf0;}
.text{background:#f8fafc;padding:20px;border-radius:12px;font-size:20px;margin:20px 0;}
textarea{width:100%;height:120px;padding:15px;font-size:18px;border-radius:12px;border:1px solid #d1d5db;resize:none;outline:none;}
button{margin-top:20px;padding:14px 40px;background:linear-gradient(to right,#22c55e,#3b82f6);color:#fff;border:none;border-radius:10px;font-size:16px;cursor:pointer;}
button:hover{opacity:0.9;}
#resultBox{display:none;}
.features{margin-top:60px;display:grid;grid-template-columns:repeat(3,1fr);gap:30px;}
.feature p{color:#6b7280;}
@media(max-width:900px){.stats,.features{grid-template-columns:1fr;}}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

<h1>Your Typing Speed</h1>
<p class="subtitle">Test your typing speed and accuracy with our engaging typing test.</p>

<!-- Level Selector -->
<div class="test-box">
    <label for="level">Select Level:</label>
    <select id="level">
        <option value="easy">Easy</option>
        <option value="medium">Medium</option>
        <option value="hard">Hard</option>
    </select>
</div>

<!-- Stats -->
<div class="stats">
    <div class="stat-card"><h2 id="wpm">0</h2><span>WPM</span></div>
    <div class="stat-card"><h2 id="cpm">0</h2><span>CPM</span></div>
    <div class="stat-card"><h2 id="errors">0</h2><span>Errors</span></div>
    <div class="stat-card"><h2 id="time">60s</h2><span>Time Left</span></div>
</div>

<!-- Typing Box -->
<div class="test-box">
    <div class="progress-bar"><div class="progress" id="progress"></div></div>
    <p id="progressText">0% Complete</p>

    <div class="text" id="paragraph"></div>

    <textarea id="input" placeholder="Start typing here..." disabled></textarea><br>
    <button onclick="startTest()">Start Test</button>
    <button onclick="submitTest()">Submit Test</button>
</div>

<!-- RESULT BOX -->
<div class="test-box" id="resultBox">
    <h2 style="color:#5b5bf0;">📊 Typing Test Result</h2>
    <p style="font-size:18px; margin-top:10px;">
        WPM: <b id="r_wpm">0</b> |
        CPM: <b id="r_cpm">0</b> |
        Errors: <b id="r_errors">0</b> |
        Accuracy: <b id="r_accuracy">0%</b>
    </p>
</div>

<!-- Features -->
<div class="features">
    <div class="feature"><h3>⚡ Speed Training</h3><p>Improve your typing speed with practice</p></div>
    <div class="feature"><h3>🎯 Accuracy Focus</h3><p>Build muscle memory for error-free typing</p></div>
    <div class="feature"><h3>🏆 Track Progress</h3><p>Monitor your improvement over time</p></div>
</div>

</div>

<script>
const TOTAL_TIME = 60;
let startTime = null;
let timer = null;
let started = false;

const input = document.getElementById("input");
const paragraphDiv = document.getElementById("paragraph");

// Texts for different levels
const texts = {
    easy: "Typing is a useful skill. Practice every day to get faster and more accurate.",
    medium: "Learning to type quickly is a useful skill. With regular practice, you can type accurately and efficiently.",
    hard: "Education is not only about books or exams it is a continuous journey of learning self discovery and personal development that shapes our future in complex ways."
};

function startTest(){
    if(started) return;
    started = true;

    const level = document.getElementById("level").value;
    paragraphDiv.innerText = texts[level];

    input.disabled = false;
    input.value = "";
    input.focus();
    startTime = Date.now();

    timer = setInterval(updateTimer, 1000);
}

function updateTimer(){
    let elapsed = Math.floor((Date.now() - startTime) / 1000);
    let remaining = TOTAL_TIME - elapsed;
    document.getElementById("time").innerText = remaining + "s";

    if(remaining <= 0){
        clearInterval(timer);
        finishTest();
    }
}

function finishTest(){
    if(!started) return;
    started = false;
    input.disabled = true;
    clearInterval(timer);

    let typed = input.value;
    let text = paragraphDiv.innerText;
    let errors = 0;

    for(let i=0;i<typed.length;i++){
        if(typed[i] !== text[i]) errors++;
    }

    let cpm = typed.length;
    let wpm = Math.round(cpm / 5);
    let accuracy = typed.length
        ? Math.round(((typed.length - errors) / typed.length) * 100)
        : 0;

    document.getElementById("r_wpm").innerText = wpm;
    document.getElementById("r_cpm").innerText = cpm;
    document.getElementById("r_errors").innerText = errors;
    document.getElementById("r_accuracy").innerText = accuracy + "%";

    document.getElementById("resultBox").style.display = "block";
}

function submitTest(){
    finishTest();
}

input.addEventListener("input",()=>{
    if(!started) return;

    let typed = input.value;
    let text = paragraphDiv.innerText;
    let errors = 0;

    for(let i=0;i<typed.length;i++){
        if(typed[i] !== text[i]) errors++;
    }

    let elapsed = Math.max(1, Math.floor((Date.now() - startTime) / 1000));
    let wpm = Math.round(((typed.length / 5) / elapsed) * 60);

    document.getElementById("wpm").innerText = wpm;
    document.getElementById("cpm").innerText = typed.length;
    document.getElementById("errors").innerText = errors;

    let progress = Math.min((typed.length / text.length) * 100,100);
    document.getElementById("progress").style.width = progress + "%";
    document.getElementById("progressText").innerText = Math.round(progress) + "% Complete";
});
</script>

<?php include 'footer.php'; ?>

</body>
</html>
