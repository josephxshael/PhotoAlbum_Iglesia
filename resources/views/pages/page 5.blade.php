<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sports Gallery - Page 1</title>
<style>
body {
  margin: 0;
  background: black;
  font-family: Arial, sans-serif;
  color: white;
  overflow-x: hidden;
}
#particle-bg {
  position: fixed;
  top: 0; left: 0;
  width: 100vw; height: 100vh;
  overflow: hidden;
  z-index: -2;
}
.particle {
  position: absolute;
  border-radius: 50%;
  opacity: 0.6;
  filter: blur(2px);
  animation: floatUp linear infinite;
}
@keyframes floatUp {
  from { transform: translateY(0) scale(1); opacity: 0.8; }
  to   { transform: translateY(-150vh) scale(0.3); opacity: 0; }
}
#bubble-layer {
  position: fixed;
  width: 100%;
  height: 100%;
  pointer-events: none;
  left: 0; top: 0;
  z-index: 9999;
}
.bubble {
  position: absolute;
  background: radial-gradient(circle, #00eaff, #007bff);
  border-radius: 50%;
  animation: bubbleFade 1.2s linear forwards;
}
@keyframes bubbleFade {
  from { opacity: 1; transform: translate(-50%, -50%) scale(1); }
  to   { opacity: 0; transform: translate(-50%, -50%) scale(2.8); }
}
@keyframes neonPulse {
  0%, 100% { text-shadow: 0 0 5px #00eaff, 0 0 10px #00eaff, 0 0 20px #00eaff, 0 0 40px #007bff; }
  50% { text-shadow: 0 0 10px #00eaff, 0 0 20px #00eaff, 0 0 30px #00eaff, 0 0 60px #007bff; }
}
.gallery-header {
  text-align: center;
  margin: 20px 0;
  position: relative; z-index:1;
}
.gallery-header h2 {
  font-size: 36px;
  margin-bottom:10px;
  color: #00eaff;
  animation: neonPulse 2s ease-in-out infinite;
}
.gallery-header p {
  font-size:18px;
  opacity:0.8;
  color: #00eaff;
  animation: neonPulse 2s ease-in-out infinite;
}
.pagination {
  text-align: center;
  margin-bottom: 20px;
}
.pagination button {
  margin: 0 10px;
  padding: 10px 25px;
  font-size: 16px;
  color: #0b0b1d;
  background: #00eaff;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-weight: bold;
  transition: 0.3s;
}
.pagination button:hover:enabled {
  background: #007bff;
  color: white;
  box-shadow: 0 0 20px #00eaff, 0 0 40px #00eaff inset;
}
.pagination button:disabled { opacity:0.5; cursor:not-allowed; }
.gallery {
  width: 90%;
  max-width: 1000px;
  margin: 0 auto 40px auto;
}
.page {
  display: none;
  display: grid;
  grid-template-columns: repeat(2,1fr);
  grid-gap: 20px;
}
.photo-card {
  position: relative;
  overflow: hidden;
  border-radius: 15px;
  cursor: pointer;
  transition: transform 0.3s ease;
}
.photo-card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
  border-radius: 15px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.photo-card:hover img {
  transform: scale(1.1);
  box-shadow: 0 0 20px #00eaff, 0 0 40px #00eaff inset;
}
.description {
  position: absolute;
  bottom:10px; left:10px;
  font-size:16px; font-weight:bold;
  text-shadow:0 0 5px black;
  color: #00eaff;
  animation: neonPulse 2s ease-in-out infinite;
}
.button-container {
  text-align: center;
  margin-bottom: 50px;
}
.album-button {
  margin: 5px;
  padding: 12px 20px;
  font-size: 16px;
  border-radius: 8px;
  border: 2px solid #a020f0;
  background: transparent;
  color: #a020f0;
  cursor: pointer;
  transition:0.3s;
  box-shadow:0 0 10px #a020f0;
  position: relative;
  width: 120px;
  height: 45px;
  overflow: hidden;
}
.album-button::before,
.album-button::after {
  content: attr(data-text);
  position: absolute;
  left:50%;
  top:50%;
  transform: translate(-50%,-50%);
  pointer-events:none;
  color:#a020f0;
  text-shadow: 0 0 5px #a020f0, 0 0 10px #a020f0, 0 0 20px #a020f0;
}
.album-button:hover::before { animation: glitchTop 0.3s steps(2) infinite; }
.album-button:hover::after { animation: glitchBottom 0.3s steps(2) infinite; }
@keyframes glitchTop {
  0% { clip-path: inset(0 0 80% 0); transform: translate(calc(-50%-2px), calc(-50%-2px)); }
  100% { clip-path: inset(0 0 60% 0); transform: translate(calc(-50%+2px), calc(-50%-1px)); }
}
@keyframes glitchBottom {
  0% { clip-path: inset(80% 0 0 0); transform: translate(calc(-50%+2px), calc(-50%+1px)); }
  100% { clip-path: inset(60% 0 0 0); transform: translate(calc(-50%-3px), calc(-50%+1px)); }
}
footer { 
  text-align:center; 
  margin:50px 0 30px 0; 
  opacity:0.7; 
  color: #00eaff;
  animation: neonPulse 2s ease-in-out infinite;
}
</style>
</head>
<body>

<div id="particle-bg"></div>
<div id="bubble-layer"></div>

<div class="gallery-header">
  <h2>Sports Gallery</h2>
  <p>Action-packed sports moments and athletic highlights.</p>
</div>

<div class="pagination">
  <button id="backBtn">Back</button>
  <button id="forwardBtn">Forward</button>
</div>

<div class="gallery" id="gallery">

  <div class="page">
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2013/03/03/16/53/basketball-89616_1280.jpg"><div class="description">Basketball Slam Dunk</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2022/11/17/12/30/football-7597932_1280.jfif"><div class="description">Football Goal Celebration</div></div>
    <div class="photo-card"><img src="https://simplifaster.com/wp-content/uploads/2025/06/Lean-to-Win.jpg"><div class="description">Track Sprint Finish</div></div>
    <div class="photo-card"><img src="https://img.redbull.com/images/q_auto,f_auto/redbullcom/2025/1/16/e1db4g23otbvdn1kxnhk/volleyball-serve"><div class="description">Volleyball Jump Serve</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://pop-tennis.org/wp-content/uploads/2024/08/5b3c7e_8f439df41c5348478ac55fae1e3ecb10mv2.webp"><div class="description">Tennis Backhand Shot</div></div>
    <div class="photo-card"><img src="https://media.newyorker.com/photos/64c2c66669af7f86491421f7/master/pass/Sanneh-Boxing-Virtuosos.jpg"><div class="description">Boxing Ring Fight</div></div>
    <div class="photo-card"><img src="https://vmrw8k5h.tinifycdn.com/news/wp-content/uploads/2021/06/caeleb-dressel-o-trials-2021-10418.jpg"><div class="description">Swimming Freestyle Race</div></div>
    <div class="photo-card"><img src="https://images.stockcake.com/public/c/f/b/cfb08373-e02a-48c3-91bf-4929c5d160b2_large/stadium-crowd-excitement-stockcake.jpg"><div class="description">Soccer Stadium Crowd</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://assets.usacycling.org/prod/assets/_1200xAUTO_crop_center-center_none/USPROWRR_063019-034.jpg"><div class="description">Cycling Road Race</div></div>
    <div class="photo-card"><img src="https://orangemagazine.ph/wp-content/uploads/2025/10/Athlete_ActionShot_01-1-1024x683.jpg"><div class="description">Basketball Court Action</div></div>
    <div class="photo-card"><img src="https://www.champions-uae.com/_next/image?url=%2F_next%2Fstatic%2Fmedia%2FcompetitionHero.23656bbf.jpg&w=3840&q=75"><div class="description">Karate Tournament</div></div>
    <div class="photo-card"><img src="https://sportcoaching.com.au/wp-content/uploads/2025/09/best-age-for-a-marathon-runner.webp"><div class="description">Marathon Runners</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://images.stockcake.com/public/2/9/4/29439db9-160d-4c5e-a4c9-aee89f206500_large/skateboarding-aerial-trick-stockcake.jpg"><div class="description">Skateboard Trick</div></div>
    <div class="photo-card"><img src="https://www.badmintonpanam.org/wp-content/uploads/2020/04/20190521_1438_SudirmanCup2019_BPMP0514.jpg"><div class="description">Badminton Smash</div></div>
    <div class="photo-card"><img src="https://media-cldnry.s-nbcnews.com/image/upload/t_social_share_1024x768_scale,f_auto,q_auto:best/rockcms/2024-07/240730-Teahupoo-ew-407p-4cfa29.jpg"><div class="description">Surfing Wave Ride</div></div>
    <div class="photo-card"><img src="https://sandymillin.wordpress.com/wp-content/uploads/2012/08/img_2857.jpg"><div class="description">Weightlifting Arena</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://bostonglobe-prod.cdn.arcpublishing.com/resizer/v2/5VYQQD7M5IYAFWZGUTGV5V6UDQ.jpg?auth=0802564afe98512eca95b8cb5cfd2d26ddb91ea7f8dd5e4677e3709fb09a1791&width=1440"><div class="description">Baseball Home Run</div></div>
    <div class="photo-card"><img src="https://thenordstick.com/cdn/shop/articles/565ccfef-0491-4778-8e1c-e171660d7d2d.jpg?crop=center&height=1200&v=1732737581&width=1200"><div class="description">Rugby Tackle</div></div>
    <div class="photo-card"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLwDRrb5WIZa1DpAq1Xwpe_9zVgzeuOesL1g&s"><div class="description">Table Tennis Rally</div></div>
    <div class="photo-card"><img src="https://img.redbull.com/images/c_crop,w_4225,h_2112,x_0,y_705/c_auto,w_1200,h_600/f_auto,q_auto/redbullcom/2023/10/25/rluunnzkq1zea0r0xdgs/fencing"><div class="description">Fencing Duel</div></div>
  </div>

</div>

<div class="button-container">
  <button class="album-button" data-text="home" onclick="location.href='{{ route('home') }}'"></button>
  <button class="album-button" data-text="page 1" onclick="location.href='{{ route('page 1') }}'"></button>
  <button class="album-button" data-text="page 2" onclick="location.href='{{ route('page 2') }}'"></button>
  <button class="album-button" data-text="page 3" onclick="location.href='{{ route('page 3') }}'"></button>
  <button class="album-button" data-text="page 4" onclick="location.href='{{ route('page 4') }}'"></button>
  <button class="album-button" data-text="page 5" onclick="location.href='{{ route('page 5') }}'"></button>
</div>

<footer>&copy; 2025 Joseph My Photo Album</footer>

<script>
const particleContainer = document.getElementById("particle-bg");
function createParticle() {
  const p = document.createElement("div");
  p.classList.add("particle");
  const size = Math.random()*6+3;
  p.style.width=size+"px";
  p.style.height=size+"px";
  p.style.left=Math.random()*100+"vw";
  p.style.top="100vh";
  const colors=["#ff3b3b","#00eaff","#7dff00","#ff00e0","#ffa600"];
  p.style.background=colors[Math.floor(Math.random()*colors.length)];
  p.style.animationDuration=(Math.random()*5+4)+"s";
  particleContainer.appendChild(p);
  setTimeout(()=>p.remove(),9000);
}
setInterval(createParticle,120);

const bubbleLayer = document.getElementById("bubble-layer");
let lastSpawn = 0;
document.addEventListener("mousemove",(e)=>{
  const now = Date.now();
  if(now-lastSpawn>20){ for(let i=0;i<3;i++) createBubble(e.clientX,e.clientY); lastSpawn=now; }
});
function createBubble(x,y){
  const bubble=document.createElement("div");
  bubble.className="bubble";
  const size=Math.random()*18+8;
  bubble.style.width=size+"px";
  bubble.style.height=size+"px";
  bubble.style.left=(x+Math.random()*30-15)+"px";
  bubble.style.top=(y+Math.random()*30-15)+"px";
  bubbleLayer.appendChild(bubble);
  setTimeout(()=>bubble.remove(),1200);
}

let currentPage=0;
const pages=document.querySelectorAll('.page');
const totalPages=pages.length;
function showPage(index){
  pages.forEach((p,i)=> p.style.display=i===index?'grid':'none');
  document.getElementById('backBtn').disabled = index===0;
  document.getElementById('forwardBtn').disabled = index===totalPages-1;
}
showPage(currentPage);
document.getElementById('backBtn').addEventListener('click',()=>{
  if(currentPage>0){ currentPage--; showPage(currentPage); }
});
document.getElementById('forwardBtn').addEventListener('click',()=>{
  if(currentPage<totalPages-1){ currentPage++; showPage(currentPage); }
});
</script>

</body>
</html>
