<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
          content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css" />
    <link rel="shortcut icon" href="http://www.pokedex.moritz.web.bbq/assets/images/favicon.ico" type="image/x-icon">
    <title>Pokédex Home</title>
</head>
<body>
<header class="site-header">
    <div class="logo-container">
        <div class="pokeball"></div>
        <a href="http://www.pokedex.moritz.web.bbq/" rel="noopener"> <h1>Pokédex</h1> <a/>
    </div>
</header>

<main class="container homepage-container">
    <section class="intro">
        <h2>Welcome to your Pokédex!</h2>
        <p>Manage your Pokémon collection by adding new Pokémon or viewing your full list.</p>
    </section>



    <a href="/pokemon/create"><h3 style="display:inline;">Create a new Pokémon</h3></a>
    &nbsp;&nbsp;&nbsp;
    <a href="/pokemon/read/"><h3 style="display:inline;">Show all Pokémon</h3></a>

    <br><br>

    <section class="featured-pokemon">
        <div class="pokemon-card">
            <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png" alt="Pikachu" />
        </div>
        <div class="pokemon-card">
            <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/4.png" alt="Charmander" />
        </div>
    </section>
</main>
<canvas id="effectCanvas" style="position:fixed;top:0;left:0;width:100vw;height:100vh;pointer-events:none;displaylay:none;z-index:9999;"></canvas>
<script>
const canvas = document.getElementById('effectCanvas');
const ctx = canvas.getContext('2d');

let width, height;
function resize() {
width = window.innerWidth;
height = window.innerHeight;
canvas.width = width;
canvas.height = height;
}
window.addEventListener('resize', resize);
resize();

let animationId;
let effectRunning = false;

// --- Lightning (verästelter Blitz) ---

function drawBranch(x, y, length, angle, depth) {
if (depth === 0) return;

ctx.save();
ctx.strokeStyle = `rgba(255, 255, 255, ${1 - depth * 0.1})`;
ctx.lineWidth = depth;
ctx.beginPath();
ctx.moveTo(x, y);
const endX = x + length * Math.cos(angle);
const endY = y + length * Math.sin(angle);
ctx.lineTo(endX, endY);
ctx.stroke();

// Zufällige Winkel für Verzweigungen
drawBranch(endX, endY, length * 0.7, angle + (Math.random() * 0.5 + 0.1), depth - 1);
drawBranch(endX, endY, length * 0.7, angle - (Math.random() * 0.5 + 0.1), depth - 1);
ctx.restore();
}

function lightningEffect() {
let flashesLeft = 10;
function flash() {
ctx.clearRect(0, 0, width, height);
ctx.fillStyle = 'rgba(0,0,0,0.3)';
ctx.fillRect(0, 0, width, height);

// Blitz von oberem Bereich zufällig
const startX = width / 2 + (Math.random() * 400 - 200);
const startY = 0;

drawBranch(startX, startY, 80, Math.PI / 2 + (Math.random() * 0.3 - 0.15), 6);

flashesLeft--;
if (flashesLeft > 0) {
animationId = setTimeout(flash, Math.random() * 300 + 100);
}
else {
stopEffect();
}
}
flash();
}

// --- Feuer (Partikelfeuer) ---

class Particle {
constructor() {
this.x = width / 2 + Math.random() * 100 - 50;
this.y = height;
this.vx = (Math.random() - 0.5) * 1.5;
this.vy = -(Math.random() * 3 + 2);
this.alpha = 1;
this.size = 5 + Math.random() * 5;
this.color = `rgba(255, ${Math.floor(50 + Math.random() * 150)}, 0,`;
}
update() {
this.x += this.vx;
this.y += this.vy;
this.alpha -= 0.02;
}
draw() {
ctx.beginPath();
ctx.fillStyle = this.color + this.alpha + ')';
ctx.shadowColor = this.color + this.alpha + ')';
ctx.shadowBlur = 10;
ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
ctx.fill();
}
}

let particles = [];

function fireEffect() {
particles = [];
for(let i=0; i<150; i++) {
particles.push(new Particle());
}

function animate() {
ctx.clearRect(0,0,width,height);
particles.forEach((p, i) => {
p.update();
if (p.alpha <= 0) {
particles[i] = new Particle();
}
p.draw();
});
animationId = requestAnimationFrame(animate);
}
animate();
}

function stopEffect() {
effectRunning = false;
clearTimeout(animationId);
cancelAnimationFrame(animationId);
ctx.clearRect(0, 0, width, height);
canvas.style.display = 'none';
}

function startEffect(type) {
if (effectRunning) return;
effectRunning = true;
canvas.style.display = 'block';

if (type === 'lightning') {
lightningEffect();
} else if (type === 'fire') {
fireEffect();
}

setTimeout(stopEffect, 4000); // stoppt Effekt nach 4 Sekunden
}

// Pokémon Klicks verknüpfen
document.querySelectorAll('.pokemon-card img').forEach(img => {
img.style.cursor = 'pointer';
img.addEventListener('click', () => {
const alt = img.alt.toLowerCase();
if (alt === 'pikachu') {
startEffect('lightning');
} else if (alt === 'charmander') {
startEffect('fire');
}
});
});
</script>

</body>


</html>
