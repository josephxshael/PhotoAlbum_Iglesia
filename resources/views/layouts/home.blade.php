<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Photo Album - Homepage</title>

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
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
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


.intro {
  text-align: center;
  margin-top: 50px;
  position: relative;
  z-index: 1;
}
.intro h1 { font-size: 40px; margin-bottom: 10px; }
.intro p { font-size: 18px; opacity: 0.9; max-width: 800px; margin: 0 auto; }


.gallery-header {
  text-align: center;
  margin-top: 40px;
  position: relative;
  z-index: 1;
}
.gallery-header h2 { font-size: 34px; margin-bottom: 10px; }
.gallery-header p { opacity: 0.8; font-size: 18px; max-width:700px; margin:0 auto; }


.slider {
  width: 80%;
  margin: 50px auto;
  height: 400px;
  perspective: 1000px;
  position: relative;
}

.slides img {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
  backface-visibility: hidden;
  opacity: 0;
  animation: flip 25s infinite;
}

.slides img:nth-child(1) { animation-delay: 0s; }
.slides img:nth-child(2) { animation-delay: 5s; }
.slides img:nth-child(3) { animation-delay: 10s; }
.slides img:nth-child(4) { animation-delay: 15s; }
.slides img:nth-child(5) { animation-delay: 20s; }

@keyframes flip {
  0% { opacity: 0; transform: rotateY(0deg) scale(1); }
  5% { opacity: 1; transform: rotateY(0deg) scale(1.1); }
  20% { opacity: 1; transform: rotateY(180deg) scale(1.1); }
  25% { opacity: 0; transform: rotateY(180deg) scale(1); }
  100% { opacity: 0; }
}


.below-flip-description {
  text-align:center;
  max-width:800px;
  margin:20px auto 40px auto;
  opacity:0.85;
  position: relative;
  z-index: 1;
}


#bubble-layer {
  position: fixed;
  width: 100%;
  height: 100%;
  pointer-events: none;
  left: 0;
  top: 0;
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


.button-container {
  text-align: center;
  margin: 30px 0;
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
  transition: 0.3s;
  box-shadow: 0 0 10px #a020f0;
  position: relative;
  width: 180px;
  height: 45px;
  overflow: hidden;
}

.album-button::before,
.album-button::after {
  content: attr(data-text);
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  pointer-events: none;
  color: #a020f0;
}

.album-button:hover::before {
  animation: glitchTop 0.3s steps(2) infinite;
}
.album-button:hover::after {
  animation: glitchBottom 0.3s steps(2) infinite;
}

@keyframes glitchTop {
  0% { clip-path: inset(0 0 80% 0); transform: translate(calc(-50% - 2px), calc(-50% - 2px)); }
  100% { clip-path: inset(0 0 60% 0); transform: translate(calc(-50% + 2px), calc(-50% - 1px)); }
}

@keyframes glitchBottom {
  0% { clip-path: inset(80% 0 0 0); transform: translate(calc(-50% + 2px), calc(-50% + 1px)); }
  100% { clip-path: inset(60% 0 0 0); transform: translate(calc(-50% - 3px), calc(-50% + 1px)); }
}

.album-button:hover {
  background: rgba(160,32,240,0.2);
  transform: scale(1.1);
}

footer {
  text-align: center;
  margin: 100px 0 50px 0;
  opacity: 0.7;
  position: relative;
  z-index: 1;
}
</style>
</head>
<body>


<div id="particle-bg"></div>




<div class="gallery-header">
  <h2>Welcome to My Gallery</h2>
  <p>A curated showcase of visual stories captured from around the world.</p>
</div>


<div class="slider">
  <div class="slides">
    <img src="https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?q=80&w=688&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
    <img src="https://plus.unsplash.com/premium_photo-1673292293042-cafd9c8a3ab3?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
    <img src="https://plus.unsplash.com/premium_photo-1684445035564-c98efbe1fb7d?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
    <img src="https://plus.unsplash.com/premium_photo-1664474653221-8412b8dfca3e?q=80&w=1169&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
    <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
  </div>
</div>


<div class="below-flip-description">
  This website is created to share beautiful imagery in an immersive and futuristic visual experience.
  Enjoy smooth 3D animations, glitch effects, and vibrant particle backgrounds as you explore each album.
</div>


<div class="button-container">
  <button class="album-button" data-text="page 1" onclick="location.href='{{ route('page 1') }}'"></button>
  <button class="album-button" data-text="page 2" onclick="location.href='{{ route('page 2') }}'"></button>
  <button class="album-button" data-text="page 3" onclick="location.href='{{ route('page 3') }}'"></button>
  <button class="album-button" data-text="page 4" onclick="location.href='{{ route('page 4') }}'"></button>
  <button class="album-button" data-text="page 5" onclick="location.href='{{ route('page 5') }}'"></button>
</div>

<footer>
  &copy; 2025 Joseph My Photo Album
</footer>


<div id="bubble-layer"></div>

<script>
const bubbleLayer = document.getElementById("bubble-layer");
let lastSpawn = 0;

document.addEventListener("mousemove", (e) => {
  const now = Date.now();
  if (now - lastSpawn > 20) {
    for (let i = 0; i < 3; i++) createBubble(e.clientX, e.clientY);
    lastSpawn = now;
  }
});

function createBubble(x, y) {
  const bubble = document.createElement("div");
  bubble.className = "bubble";
  const size = Math.random() * 18 + 8;
  bubble.style.width = size + "px";
  bubble.style.height = size + "px";
  bubble.style.left = (x + Math.random()*30 - 15) + "px";
  bubble.style.top = (y + Math.random()*30 - 15) + "px";
  bubbleLayer.appendChild(bubble);
  setTimeout(() => bubble.remove(), 1200);
}


const particleContainer = document.getElementById("particle-bg");

function createParticle() {
  const p = document.createElement("div");
  p.classList.add("particle");
  const size = Math.random() * 6 + 3;
  p.style.width = size + "px";
  p.style.height = size + "px";
  p.style.left = Math.random() * 100 + "vw";
  p.style.top = "100vh";
  const colors = ["#ff3b3b","#00eaff","#7dff00","#ff00e0","#ffa600"];
  p.style.background = colors[Math.floor(Math.random()*colors.length)];
  p.style.animationDuration = (Math.random()*5 + 4) + "s";
  particleContainer.appendChild(p);
  setTimeout(() => p.remove(), 9000);
}

setInterval(createParticle, 120);
</script>
</body>
</html>
