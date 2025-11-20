<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Events Gallery - Page 1</title>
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
  <h2>Events Gallery</h2>
  <p>Experience colorful celebrations, festivals, and community gatherings.</p>
</div>

<div class="pagination">
  <button id="backBtn">Back</button>
  <button id="forwardBtn">Forward</button>
</div>

<div class="gallery" id="gallery">

  <div class="page">
    <div class="photo-card"><img src="https://images.squarespace-cdn.com/content/v1/671a9ce14a84f2359ce74a1d/3c22f947-a1a6-4066-83ac-a027123ea23c/1.jpg"><div class="description">Street Parade Fiesta</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2019/12/19/10/55/christmas-market-4705877_1280.jpg"><div class="description">Colorful Festival Crowd</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2020/10/01/16/40/lanterns-5619046_1280.jpg"><div class="description">Evening Lantern Festival</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2022/03/04/19/11/band-7047907_1280.jpg"><div class="description">Band Marching Performance</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2019/06/13/16/06/dance-4271941_1280.jpg"><div class="description">Traditional Dance Ritual</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2017/01/04/21/00/new-years-eve-1953253_1280.jpg"><div class="description">Fireworks Night Celebration</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2018/11/19/05/28/concert-3824632_1280.jpg"><div class="description">Crowd Enjoying Concert</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2015/10/11/00/27/arcade-981660_1280.jpg"><div class="description">Decorated Festival Booths</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://ilovetheburg.com/wp-content/uploads/2024/04/MegaMarket-1024x576.webp"><div class="description">Food Festival Street</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2013/06/30/20/16/farbrausch-142576_1280.jpg"><div class="description">Color Powder Party</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2019/05/20/18/57/drum-4217344_1280.jpg"><div class="description">Festival Drum Circle</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2016/03/18/15/21/help-1265227_1280.jpg"><div class="description">Community Charity Event</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://i0.wp.com/digicastnegros.com/wp-content/uploads/2022/05/DSC_0503.jpg?resize=810%2C541&ssl=1"><div class="description">Town Plaza Celebration</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2022/07/20/08/03/people-7333622_1280.jpg"><div class="description">Street Dancers Performing</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2016/07/20/22/15/crowd-1531431_1280.jpg"><div class="description">Outdoor Music Festival</div></div>
    <div class="photo-card"><img src="https://cdn.britannica.com/69/145569-050-7FAF1CC0/lanterns-Lantern-Festival-China-Shanghai.jpg"><div class="description">Lantern Lights Ceremony</div></div>
  </div>

  <div class="page">
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2015/12/09/12/26/rio-carnival-1084654_1280.jpg"><div class="description">Colorful Cultural Parade</div></div>
    <div class="photo-card"><img src="https://gluttodigest.com/wp-content/uploads/2018/06/night-markets.jpg"><div class="description">Night Festival Market</div></div>
    <div class="photo-card"><img src="https://images.stockcake.com/public/b/b/9/bb9e7941-864e-4731-ba28-245bb1c55346_large/band-on-stage-stockcake.jpg"><div class="description">Live Performance Stage</div></div>
    <div class="photo-card"><img src="https://www.cimbbank.com.ph/content/dam/cimbph/images/2024-newsroom/2024/2024-may/CIMB%20Bank%20PH%20-%20Let's%20go%20fiesta-hopping%20this%20May%20with%20CIMB.jpg"><div class="description">Community Fiesta Dance</div></div>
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
