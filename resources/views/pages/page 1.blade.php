<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nature Gallery - Page 1</title>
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
  <h2>Nature Gallery</h2>
  <p>Explore breathtaking images of nature, from forests to mountains.</p>
</div>
<div class="pagination">
  <button id="backBtn">Back</button>
  <button id="forwardBtn">Forward</button>
</div>
<div class="gallery" id="gallery">
  <div class="page">
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1664877583620-3ba34f1ac990?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Morning Mist Forest</div></div>
    <div class="photo-card"><img src="https://plus.unsplash.com/premium_photo-1673631128603-3fd421af36c7?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Shimmering River Flow</div></div>
    <div class="photo-card"><img src="https://plus.unsplash.com/premium_photo-1673631128603-3fd421af36c7?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Snowy Pine Mountains</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1671120707012-0f8a38c71268?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Golden Sunset Lake</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1714412192114-61dca8f15f68?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Tropical Beach Paradise</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1643226150289-447cb4b73878?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Hidden Forest Path</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1623167299365-3ea55a0c1cd2?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Majestic Waterfall View</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1757073119237-d2116cde1ea5?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Snow Covered Peaks</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1635156612471-94077a311ece?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Canyon Cliff Edge</div></div>
    <div class="photo-card"><img src="https://plus.unsplash.com/premium_photo-1661866193149-4cb5997e111e?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Serene River Bend</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1736787043908-a1fe24032771?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Wildflower Meadow Bloom</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1600957253485-79eb05f09cd9?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Foggy Mountain Lake</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1654854606304-0a00ac1a3dd2?q=80&w=1167&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Autumn Leaves Trail</div></div>
    <div class="photo-card"><img src="https://plus.unsplash.com/premium_photo-1681149342564-8bebc9cc4d16?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Desert Sand Dunes</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1730430965697-0b459b87cc24?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Crystal Clear River</div></div>
    <div class="photo-card"><img src="https://plus.unsplash.com/premium_photo-1697730088901-381108db9328?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Sunset Rocky Cliffs</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1726277785051-ffe938a5beaf?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Open Green Meadow</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1628881092867-b0d64c819b59?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Peaceful Forest Stream</div></div>
    <div class="photo-card"><img src="https://images.unsplash.com/photo-1468413253725-0d5181091126?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Tropical Island Shore</div></div>
    <div class="photo-card"><img src="https://plus.unsplash.com/premium_photo-1664304455335-602b6811149a?q=80&w=685&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"><div class="description">Shore coral reefs</div></div>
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
document.getElementById('backBtn').addEventListener('click',()=>{ if(currentPage>0){ currentPage--; showPage(currentPage); }});
document.getElementById('forwardBtn').addEventListener('click',()=>{ if(currentPage<totalPages-1){ currentPage++; showPage(currentPage); }});
</script>
</body>
</html>
