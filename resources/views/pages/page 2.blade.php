<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Architecture Gallery - Page 1</title>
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
  <h2>Architecture Gallery</h2>
  <p>Discover stunning buildings, bridges, cityscapes.</p>
</div>

<div class="pagination">
  <button id="backBtn">Back</button>
  <button id="forwardBtn">Forward</button>
</div>

<div class="gallery" id="gallery">
  <div class="page">
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2023/11/07/22/56/skyscraper-8373617_1280.jpg"><div class="description">Modern Glass Skyscraper Tower</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2023/06/29/09/52/angkor-thom-8096092_1280.jpg"><div class="description">Ancient Stone Temple Ruins</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2024/01/18/14/51/train-8517093_1280.jpg"><div class="description">Futuristic Steel Bridge Structure</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2021/02/13/14/51/building-6011756_1280.jpg"><div class="description">Glass Facade Office Building</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2021/11/13/12/19/cochem-castle-6791148_1280.jpg"><div class="description">Historic Medieval Castle Walls</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2025/03/20/22/49/architecture-9483952_1280.jpg"><div class="description">Modern Urban Skyline View</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2018/08/08/18/49/church-3592874_1280.jpg"><div class="description">Cathedral Stone Facade Design</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2018/10/14/13/01/ruin-3746423_1280.jpg"><div class="description">Ancient Stone Archway Entry</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2018/11/29/19/43/bridge-3846372_1280.jpg"><div class="description">Suspension Bridge Over River</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2015/12/06/18/02/architecture-1079806_1280.jpg"><div class="description"> </div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2022/06/02/11/33/dubai-7237750_1280.jpg"><div class="description">Cluster Of Skyscraper Towers</div></div>
    <div class="photo-card"><img src="https://townofbabylonny.gov/ImageRepository/Document?documentID=3631"><div class="description">Historic Town Hall Facade</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://www.marazzigroup.com/app/uploads/2023/10/import-blog_leleganza-della-semplicita-tra-rustico-e-minimal-1.jpg"><div class="description">Minimalist White Modern House</div></div>
    <div class="photo-card"><img src="https://img.freepik.com/free-photo/industrial-park-factory-building-warehouse_1417-1939.jpg"><div class="description">Industrial Factory Warehouse Exterior</div></div>
    <div class="photo-card"><img src="https://substackcdn.com/image/fetch/$s_!Q7_F!,f_auto,q_auto:good,fl_progressive:steep/https%3A%2F%2Fsubstack-post-media.s3.amazonaws.com%2Fpublic%2Fimages%2F3b397f5e-a1c7-4780-a34a-23aded959864_1600x1200.jpeg"><div class="description">Gothic Church Stone Facade</div></div>
    <div class="photo-card"><img src="https://images.pexels.com/photos/12564034/pexels-photo-12564034.jpeg?auto=compress&cs=tinysrgb&h=627&fit=crop&w=1200"><div class="description">City Courthouse Classical Architecture</div></div>
  </div>
  <div class="page">
    <div class="photo-card"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQP52Dn47AFYWeKV95o162pUtf9JrG1Jq8uag&s"><div class="description">Mountain Resort Luxury Building</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2020/11/01/21/45/architecture-5705042_1280.jpg"><div class="description">Modern Library Glass Exterior</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2022/01/13/00/05/austria-6934162_1280.jpg"><div class="description">Riverside Pavilion Open Structure</div></div>
    <div class="photo-card"><img src="https://cdn.pixabay.com/photo/2023/08/06/18/37/lighthouse-8173577_1280.jpg"><div class="description">Historic Lighthouse Coastal Tower</div></div>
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

<footer>&copy; 2025 Joseph My Architecture Album</footer>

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
