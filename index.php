<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>FraudLens – Phishing URL and Smishing SMS Detector</title>
<style>
:root{--bg:#f4f7fa;--card:#fff;--ink:#0b1f3a;--mut:#556170;--teal:#0f9d8a;--amber:#f2a51f;--red:#d64545;--line:#dde4ec;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#0b1220;--card:#121c30;--ink:#e8eef7;--mut:#9fb0c6;--line:#24324d}}
:root[data-theme="dark"]{--bg:#0b1220;--card:#121c30;--ink:#e8eef7;--mut:#9fb0c6;--line:#24324d}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Georgia,"Times New Roman",serif;line-height:1.6}
.sans{font-family:"Segoe UI",Roboto,Arial,sans-serif}
header{background:#0b1f3a;color:#fff;padding:56px 20px 64px;border-bottom:5px solid var(--amber)}
.wrap{max-width:980px;margin:0 auto}
h1{font-size:clamp(28px,5vw,46px);line-height:1.15;margin:0 0 12px}
header p{margin:0;color:#b8c4d6;max-width:640px}
nav{position:sticky;top:env(safe-area-inset-top,0px);background:var(--card);border-bottom:1px solid var(--line);z-index:5}
nav .wrap{display:flex;gap:6px;overflow-x:auto;padding:8px 20px}
nav a{color:var(--ink);text-decoration:none;padding:8px 14px;border-radius:8px;white-space:nowrap;font:600 14px "Segoe UI",Arial,sans-serif}
nav a:hover{background:var(--bg)}
section{padding:44px 20px}
h2{font-size:28px;margin:0 0 18px}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;box-shadow:0 2px 10px rgba(11,31,58,.05)}
.tabs{display:flex;gap:8px;margin-bottom:16px}
.tabs button{flex:1;padding:12px;border:1px solid var(--line);background:var(--bg);color:var(--ink);border-radius:10px;font:600 15px "Segoe UI",Arial,sans-serif;cursor:pointer}
.tabs button.on{background:var(--teal);color:#fff;border-color:var(--teal)}
input,textarea{width:100%;padding:14px;border:1px solid var(--line);border-radius:10px;background:var(--bg);color:var(--ink);font:16px "Segoe UI",Arial,sans-serif}
textarea{min-height:130px;resize:vertical}
.go{margin-top:14px;padding:13px 26px;background:#0b1f3a;color:#fff;border:0;border-radius:10px;font:600 16px "Segoe UI",Arial,sans-serif;cursor:pointer}
.go:hover{background:var(--teal)}
#res{margin-top:18px;display:none;border-radius:12px;padding:18px;border:2px solid var(--line)}
#res.safe{border-color:var(--teal)}#res.warn{border-color:var(--amber)}#res.bad{border-color:var(--red)}
.bar{height:10px;border-radius:6px;background:var(--line);overflow:hidden;margin:10px 0}
.bar i{display:block;height:100%;background:var(--teal);width:0;transition:width .5s}
#res.warn .bar i{background:var(--amber)}#res.bad .bar i{background:var(--red)}
.reasons{margin:8px 0 0;padding-left:20px;color:var(--mut);font:14px "Segoe UI",Arial,sans-serif}
.note{font:13px "Segoe UI",Arial,sans-serif;color:var(--mut);margin-top:12px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}
.step{border-left:5px solid var(--teal);padding-left:14px}
.step b{display:block}
.hist li{font:14px "Segoe UI",Arial,sans-serif;margin:4px 0;overflow-wrap:anywhere}
footer{background:#0b1f3a;color:#b8c4d6;text-align:center;padding:26px 20px;font:14px "Segoe UI",Arial,sans-serif}
</style>
</head>
<body>
<img src="logo.png" style="width:75px;height:75px;border-radius:50%;background:white;padding:5px;position:fixed;top:12px;right:12px;z-index:999;box-shadow:0 2px 10px rgba(0,0,0,.3);">
<header><div class="wrap">
<h1>FraudLens</h1>
<p>An intelligent web platform for detecting phishing URLs and smishing SMS messages using Machine Learning.</p>
<p class="sans" style="margin-top:14px;font-size:14px">Leila Djerdjour · Mebarka Boucif — Supervised by Dr. Abdelkader Boudaoud · Centre Universitaire Nour El-Bachir, El Bayadh · 2025–2026</p>
</div></header>
<nav><div class="wrap"><a href="#check">Check</a><a href="#how">How it works</a><a href="#history">History</a><a href="#about">About</a></div></nav>

<section id="check"><div class="wrap">
<h2>Check a URL or an SMS</h2>
<div class="card">
<div class="tabs"><button id="tu" class="on" type="button">URL</button><button id="ts" type="button">SMS</button></div>
<div id="pu"><input id="url" type="text" placeholder="https://example.com/login" autocomplete="off"></div>
<div id="ps" style="display:none"><textarea id="sms" placeholder="Paste the SMS text here..."></textarea></div>
<button class="go" id="run" type="button">Analyse</button>
<div id="res" aria-live="polite"><strong id="verdict"></strong><div class="bar"><i id="fill"></i></div><span id="score" class="sans"></span><ul class="reasons" id="why"></ul></div>
<p class="note">Demo mode: this page scores inputs with transparent rules mirroring the features of the trained models. Connect it to your Flask API (<code>/predict/url</code>, <code>/predict/sms</code>) to use the real Machine Learning models.</p>
</div></div></section>

<section id="how" style="background:var(--card)"><div class="wrap">
<h2>How it works</h2>
<div class="grid">
<div class="step"><b>1. Input</b>The user submits a URL or an SMS in the web interface.</div>
<div class="step"><b>2. Features</b>URL: length, dots, hyphens, IP address, “@”, HTTPS. SMS: TF-IDF of the text.</div>
<div class="step"><b>3. Model</b>Two separate classifiers: one for URLs, one for SMS messages.</div>
<div class="step"><b>4. Verdict</b>Safe or suspicious, with a confidence score and the reasons.</div>
</div></div></section>

<section id="history"><div class="wrap">
<h2>Recent analyses</h2>
<div class="card"><ul class="hist" id="hist"><li>No analysis yet.</li></ul></div>
</div></section>

<section id="about" style="background:var(--card)"><div class="wrap">
<h2>About the project</h2>
<p>Phishing and smishing steal credentials through fake websites and fraudulent messages. FraudLens develops two distinct Machine Learning models, evaluates each one separately (accuracy, precision, recall, F1-score) and integrates them in a single platform. The work follows the software development life cycle: analysis, design with UML, implementation, testing, delivery and maintenance.</p>
</div></section>
<footer>FraudLens — End-of-Studies Project 2025–2026</footer>

<script>
(function(){
var mode="url",items=[];
var $=function(i){return document.getElementById(i)};
function setMode(m){mode=m;$("tu").className=m==="url"?"on":"";$("ts").className=m==="sms"?"on":"";$("pu").style.display=m==="url"?"block":"none";$("ps").style.display=m==="sms"?"block":"none";$("res").style.display="none"}
$("tu").onclick=function(){setMode("url")};$("ts").onclick=function(){setMode("sms")};
function scoreUrl(u){
 var s=0,r=[],x=u.trim();
 if(/bit\.ly|tinyurl|shortlink\.band|t\.co|goo\.gl|cutt\.ly|is\.gd/i.test(u)){s+=40;r.push("URL shortener detected - hides real destination");}
 if(!x){return null}
 var host=x.replace(/^[a-z]+:\/\//i,"").split(/[\/?#]/)[0];
 if(x.length>75){s+=18;r.push("Very long URL")}
 if(/^\d{1,3}(\.\d{1,3}){3}/.test(host)){s+=30;r.push("IP address instead of a domain name")}
 if(x.indexOf("@")>-1){s+=22;r.push("Contains the “@” symbol")}
 if((host.match(/\./g)||[]).length>3){s+=15;r.push("Many subdomains")}
 if((host.match(/-/g)||[]).length>1){s+=12;r.push("Several hyphens in the domain")}
 if(!/^https:\/\//i.test(x)){s+=12;r.push("No HTTPS")}
 if(/(login|verify|secure|update|account|bank|confirm|password)/i.test(x)){s+=15;r.push("Sensitive keywords (login, verify, secure…)")}
 if(/(bit\.ly|tinyurl|t\.co|cutt\.ly|goo\.gl)/i.test(host)){s+=20;r.push("URL shortener hides the destination")}
 return {s:Math.min(s,98),r:r};
}
function scoreSms(t){
  var s=0, r=[]; var low=t.toLowerCase();
  function add(points, msg){ s+=points; r.push(msg); }

  if(low.includes("congrat") || low.includes("félicitation") || low.includes("مبروك")) add(25, "تهنئة وهمية بالفوز");
  if(low.includes("won") || low.includes("win now") || low.includes("prize") || low.includes("1000") || low.includes("1000000") || low.includes("$")) add(25, "وعد بجائزة / مبلغ مالي");
  if(low.includes("click here") || low.includes("click") || low.includes("link") || low.includes("http")) add(20, "يحتوي على رابط / يطلب الضغط");
  if(low.includes("now") || low.includes("urgent") || low.includes("immediately") || low.includes("hurry")) add(15, "يحث شعورا بالإلحاح");
  if(low.includes("verify") || low.includes("account") || low.includes("bank") || low.includes("password") || low.includes("code")) add(20, "يطلب معلومات حساسة / تحقق");
  if(low.includes("free")) add(10, "عرض مجاني مشبوه");

  if(s>95) s=95;
  return {s:s, r:r};
}
function esc(t){return t.replace(/[&<>"]/g,function(c){return{"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
$("run").onclick=async function(){
  var input=mode==="url"?$("url").value:$("sms").value;
  if(!input.trim()){alert("Enter text first!");return;}
  var res=$("res");res.style.display="block";
  $("verdict").textContent="Analyzing with AI Model...";
  try{
    var fd=new FormData();fd.append('text',input);
    var r=await fetch('api.php',{method:'POST',body:fd});
    var j=await r.json();
    var parts=(j.result||"").split("|");
    var pred=parseInt(parts[0]);var prob=parseInt(parts[1])||70;
    var ruleObj=mode==="url"?scoreUrl(input):scoreSms(input);
    var aiScore=pred===1?prob:100-prob;
    var finalScore=Math.max(aiScore, ruleObj.s);
    var allReasons=["AI Model: "+(pred===1?"Phishing":"Legitimate")+" ("+prob+"%)", "Rules: "+ruleObj.s+"%"];
    for(var k=0;k<ruleObj.r.length;k++){ allReasons.push(ruleObj.r[k]); }
    var o={s:finalScore, r:allReasons};
    var cls=o.s>=55?"bad":o.s>=45?"warn":"safe";
    var label=cls==="bad"?"Suspicious - Likely "+(mode==="url"?"phishing":"scam"):cls==="warn"?"Caution - Review carefully":"Likely Safe";
    res.style.display="block";res.className=cls;
    $("verdict").textContent=label;$("fill").style.width=o.s+"%";$("score").textContent=o.s+"% risk";
    $("why").innerHTML=o.r.length?o.r.map(function(x){return "<li>"+esc(x)+"</li>"}).join(""):"";
    items.unshift({m:mode.toUpperCase(),t:input.trim().slice(0,90),l:label,s:o.s});
    $("hist").innerHTML=items.map(function(i){return "<li><b>"+i.m+"</b> "+esc(i.t)+" - "+i.l+" ("+i.s+"%)</li>"}).join("");
  }catch(e){ alert("AI error: "+e); }
};
})();
</script>
</body>
</html>
