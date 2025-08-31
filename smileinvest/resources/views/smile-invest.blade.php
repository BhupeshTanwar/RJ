<!DOCTYPE html>
<html lang="en" x-data="smileInvest()" x-init="init()">
<head>
  <meta charset="UTF-8">
  <title>Smile Invest — Mini Game Platform</title>
  @vite('resources/css/app.css')
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <script src="//unpkg.com/alpinejs" defer></script>
  <style>
    canvas { background: #f3f4f6; display: block; margin: auto; border-radius: 1rem; }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-50 to-rose-50 p-6 font-sans">

<header class="max-w-6xl mx-auto flex items-center justify-between mb-6">
  <h1 class="text-3xl font-bold">😊 Smile Invest — Mini Game Platform</h1>
  <div class="flex items-center gap-4">
    <div class="p-3 bg-white rounded-2xl shadow flex items-center gap-3">
      <div class="text-2xl">💳</div>
      <div>
        <div class="text-sm text-gray-500">Account</div>
        <div class="text-lg font-medium">₹<span x-text="balance"></span></div>
      </div>
    </div>
  </div>
</header>

<main class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
  <!-- Marketplace -->
  <section class="col-span-2 bg-white rounded-2xl p-4 shadow">
    <h2 class="text-xl font-semibold mb-3">Investable Items</h2>
    <div class="grid grid-cols-2 gap-4">
      <template x-for="it in items" :key="it.id">
        <div class="relative p-4 rounded-xl border border-gray-100 hover:shadow-md bg-gradient-to-tr from-white to-slate-50">
          <div class="text-5xl" x-text="it.img"></div>
          <div class="mt-2 flex items-center justify-between">
            <div>
              <div class="font-semibold" x-text="it.name"></div>
              <div class="text-sm text-gray-500">Price: ₹<span x-text="it.price"></span></div>
            </div>
            <button @click="invest(it)" class="px-3 py-1 bg-emerald-500 text-white rounded">Invest</button>
          </div>
        </div>
      </template>
    </div>
  </section>

  <!-- Games -->
  <aside class="bg-white rounded-2xl p-4 shadow">
    <h3 class="text-lg font-semibold mb-2">Games</h3>
    <div class="flex flex-col gap-3">
      <div class="p-3 rounded-lg border hover:bg-slate-50 flex items-center justify-between">
        <div>
          <div class="font-medium">Racing Dash</div>
          <div class="text-xs text-gray-500">Short racing mini-game</div>
        </div>
        <button @click="startRacing()" class="px-3 py-1 bg-indigo-600 text-white rounded">Play</button>
      </div>
      <div class="p-3 rounded-lg border hover:bg-slate-50 flex items-center justify-between">
        <div>
          <div class="font-medium">Chicken Road</div>
          <div class="text-xs text-gray-500">Cross the road challenge</div>
        </div>
        <button @click="startChicken()" class="px-3 py-1 bg-indigo-600 text-white rounded">Play</button>
      </div>
    </div>
  </aside>
</main>

<!-- Modal -->
<div x-show="openGame" class="fixed inset-0 bg-black/40 flex items-center justify-center">
  <div class="bg-white rounded-2xl p-4 w-[90%] max-w-3xl">
    <div class="flex justify-between items-center mb-3">
      <h4 class="font-semibold" x-text="openGameTitle"></h4>
      <button @click="stopGame()" class="px-3 py-1 border rounded">Close</button>
    </div>
    <canvas id="gameCanvas" width="600" height="400"></canvas>
    <div class="mt-3 text-sm text-gray-600" x-text="gameMessage"></div>
  </div>
</div>

<footer class="max-w-6xl mx-auto mt-8 text-center text-sm text-gray-500">
  Prototype — Laravel + Tailwind + Alpine.js
</footer>

<script>
function smileInvest() {
  return {
    balance: 2500,
    items: [
      {id:1, name:'Speedy Car', price:300, img:'🚗'},
      {id:2, name:'Lucky Chicken', price:150, img:'🐔'},
      {id:3, name:'Golden Egg', price:500, img:'🥚'},
      {id:4, name:'Racing Helmet', price:220, img:'🏁'},
    ],
    openGame: null,
    openGameTitle: '',
    gameMessage: '',
    gameLoop: null,
    ctx: null,

    invest(it) {
      this.balance += it.price;
    },

    stopGame() {
      cancelAnimationFrame(this.gameLoop);
      this.openGame = null;
      this.gameMessage = '';
    },

    startRacing() {
      this.openGame = 'racing';
      this.openGameTitle = '🚗 Racing Dash';
      this.$nextTick(() => this.racingGame());
    },

    startChicken() {
      this.openGame = 'chicken';
      this.openGameTitle = '🐔 Chicken Road';
      this.$nextTick(() => this.chickenGame());
    },

    // ----------------- Racing Game ----------------
    racingGame() {
      const canvas = document.getElementById('gameCanvas');
      const ctx = canvas.getContext('2d');
      let car = { x: 280, y: 340, w:40, h:40 };
      let obstacles = [];
      let frame = 0;
      let speed = 3;

      const loop = () => {
        frame++;
        ctx.clearRect(0,0,600,400);

        // Draw car
        ctx.fillStyle='blue';
        ctx.fillRect(car.x,car.y,car.w,car.h);

        // Controls
        document.onkeydown = (e)=>{
          if(e.key==='ArrowLeft' && car.x>0) car.x-=20;
          if(e.key==='ArrowRight' && car.x<560) car.x+=20;
        }

        // Obstacles
        if(frame%50===0){
          obstacles.push({x:Math.random()*560,y:-20,w:40,h:40});
        }
        ctx.fillStyle='red';
        obstacles.forEach(o=>{
          o.y+=speed;
          ctx.fillRect(o.x,o.y,o.w,o.h);
          if(o.y>400) obstacles.shift();
          if(o.x<car.x+car.w && o.x+o.w>car.x && o.y<car.y+car.h && o.y+o.h>car.y){
            this.gameMessage = '💥 Crash! You lost.';
            this.stopGame();
          }
        });

        // Win
        if(frame>1000){
          this.balance+=200;
          this.gameMessage = '🎉 You win ₹200!';
          this.stopGame();
        } else {
          this.gameLoop = requestAnimationFrame(loop);
        }
      }
      loop();
    },

    // ----------------- Chicken Road ----------------
    chickenGame() {
      const canvas = document.getElementById('gameCanvas');
      const ctx = canvas.getContext('2d');
      let chicken = { x:280,y:360,w:40,h:40 };
      let cars = [];
      let frame = 0;
      let speed = 4;

      const loop = () => {
        frame++;
        ctx.clearRect(0,0,600,400);

        // Chicken
        ctx.fillStyle='yellow';
        ctx.fillRect(chicken.x,chicken.y,chicken.w,chicken.h);

        // Controls
        document.onkeydown=(e)=>{
          if(e.key==='ArrowUp' && chicken.y>0) chicken.y-=20;
          if(e.key==='ArrowDown' && chicken.y<360) chicken.y+=20;
          if(e.key==='ArrowLeft' && chicken.x>0) chicken.x-=20;
          if(e.key==='ArrowRight' && chicken.x<560) chicken.x+=20;
        }

        // Cars
        if(frame%60===0){
          cars.push({x:Math.random()*560,y:0,w:40,h:40});
        }
        ctx.fillStyle='red';
        cars.forEach(c=>{
          c.y+=speed;
          ctx.fillRect(c.x,c.y,c.w,c.h);
          if(c.y>400) cars.shift();
          if(c.x<chicken.x+chicken.w && c.x+c.w>chicken.x && c.y<chicken.y+chicken.h && c.y+c.h>chicken.y){
            this.gameMessage = '💥 Car hit! You lost.';
            this.stopGame();
          }
        });

        // Win
        if(chicken.y<=0){
          this.balance+=300;
          this.gameMessage='🎉 You crossed! ₹300 reward.';
          this.stopGame();
        } else {
          this.gameLoop=requestAnimationFrame(loop);
        }
      }
      loop();
    }
  }
}
</script>
</body>
</html>
