<style>
   #noNetworkOverlay {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 99999;
      background: rgba(34, 34, 34, 0.92);
      color: #fff;
      font-family: 'Poppins', sans-serif;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
   }

   #noNetworkOverlay.active {
      display: flex;
   }

   #noNetworkBox {
      background: #fff;
      color: #222;
      border: .1rem solid #222;
      padding: 2.2rem 2.6rem;
      max-width: 48rem;
      width: 100%;
      box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .3);
   }

   #noNetworkBox img.offline-gif {
      width: 9rem;
      height: 9rem;
      object-fit: cover;
      border-radius: .6rem;
      margin: 0 auto 1rem;
      display: block;
   }

   #noNetworkBox h2 {
      font-size: 2.2rem;
      color: #8e44ad;
      margin-bottom: .5rem;
      text-transform: uppercase;
   }

   #noNetworkBox p.offline-text {
      font-size: 1.45rem;
      margin-bottom: 1.6rem;
      color: #555;
   }

   .no-net-actions {
      display: flex;
      gap: 1.2rem;
      justify-content: center;
      flex-wrap: wrap;
   }

   #noNetworkBox button {
      background: #222;
      color: #fff;
      border: none;
      padding: 1rem 2.2rem;
      font-size: 1.45rem;
      cursor: pointer;
      text-transform: uppercase;
      transition: .2s linear;
   }

   #noNetworkBox button:hover {
      background: #8e44ad;
   }

   #noNetworkBox button.play-python-btn {
      background: #8e44ad;
   }

   #noNetworkBox button.play-python-btn:hover {
      background: #222;
   }

   #runnerStage {
      display: none;
      margin-top: 1.6rem;
      border: .15rem solid #222;
      background: #fdf6e7;
      padding: 1rem;
   }

   #runnerStage.active {
      display: block;
   }

   #runnerHud {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 1.35rem;
      font-weight: 600;
      color: #222;
      margin-bottom: .8rem;
   }

   #runnerCanvas {
      width: 100%;
      height: 170px;
      display: block;
      background: linear-gradient(to bottom, #fceabb 0%, #f8e5b4 75%, #e6c27a 75%, #d4a857 100%);
      cursor: pointer;
   }

   #runnerHint {
      font-size: 1.25rem;
      color: #555;
      margin-top: .7rem;
   }
</style>

<div id="noNetworkOverlay">
   <div id="noNetworkBox">
      <img class="offline-gif" src="images/no_network.gif" alt="No network animation">
      <h2>no network</h2>
      <p class="offline-text">Please check your internet connection and try again, or play the offline runner below.</p>
      <div class="no-net-actions">
         <button type="button" class="play-python-btn" onclick="launchPythonGame()">Play Game</button>
         <button type="button" onclick="checkNetworkNow()">Retry</button>
      </div>

      <div id="runnerStage">
         <div id="runnerHud">
            <span>Score: <strong id="runnerScore">0</strong></span>
            <span>Best: <strong id="runnerBest">0</strong></span>
            <button type="button" id="runnerRestartBtn" onclick="startRunnerGame()" style="padding:.4rem 1rem;font-size:1.2rem;">Restart</button>
         </div>
         <canvas id="runnerCanvas" width="420" height="170"></canvas>
         <div id="runnerHint">Press <strong>Space</strong> / <strong>Up Arrow</strong> or tap the canvas to jump over dunes &amp; rocks.</div>
      </div>
   </div>
</div>

<script>
   const noNetworkOverlay = document.getElementById('noNetworkOverlay');
   const runnerStage = document.getElementById('runnerStage');
   const runnerCanvas = document.getElementById('runnerCanvas');
   const runnerCtx = runnerCanvas ? runnerCanvas.getContext('2d') : null;
   const runnerScoreEl = document.getElementById('runnerScore');
   const runnerBestEl = document.getElementById('runnerBest');

   let runnerAnimId = null;
   let runnerActive = false;
   let runnerGameOver = false;
   let runnerScore = 0;
   let runnerBest = Number(localStorage.getItem('ksaRunnerBest') || 0);
   if (runnerBestEl) runnerBestEl.textContent = runnerBest;

   const groundY = 138;
   const player = {
      x: 42,
      y: groundY - 28,
      w: 24,
      h: 28,
      vy: 0,
      gravity: 0.65,
      jumpPower: -11.5,
      onGround: true
   };

   let obstacles = [];
   let spawnTimer = 0;
   let gameSpeed = 4.2;

   function resetPlayer() {
      player.y = groundY - player.h;
      player.vy = 0;
      player.onGround = true;
      obstacles = [];
      spawnTimer = 35;
      gameSpeed = 4.2;
      runnerScore = 0;
      runnerGameOver = false;
      if (runnerScoreEl) runnerScoreEl.textContent = '0';
   }

   function triggerJump() {
      if (!runnerActive) return;
      if (runnerGameOver) {
         startRunnerGame();
         return;
      }
      if (player.onGround) {
         player.vy = player.jumpPower;
         player.onGround = false;
      }
   }

   function updateRunner() {
      if (!runnerActive || !runnerCtx) return;

      runnerCtx.clearRect(0, 0, runnerCanvas.width, runnerCanvas.height);

      // Sun
      runnerCtx.fillStyle = '#f39c12';
      runnerCtx.beginPath();
      runnerCtx.arc(365, 34, 16, 0, Math.PI * 2);
      runnerCtx.fill();

      // Ground line
      runnerCtx.strokeStyle = '#8d6e3f';
      runnerCtx.lineWidth = 2;
      runnerCtx.beginPath();
      runnerCtx.moveTo(0, groundY);
      runnerCtx.lineTo(runnerCanvas.width, groundY);
      runnerCtx.stroke();

      if (!runnerGameOver) {
         // Player physics
         player.vy += player.gravity;
         player.y += player.vy;
         if (player.y >= groundY - player.h) {
            player.y = groundY - player.h;
            player.vy = 0;
            player.onGround = true;
         }

         // Spawn obstacles
         spawnTimer--;
         if (spawnTimer <= 0) {
            const h = 18 + Math.floor(Math.random() * 14);
            const w = 14 + Math.floor(Math.random() * 10);
            obstacles.push({
               x: runnerCanvas.width + 10,
               y: groundY - h,
               w: w,
               h: h
            });
            spawnTimer = 65 + Math.floor(Math.random() * 55);
         }

         // Move & check collisions
         for (let i = obstacles.length - 1; i >= 0; i--) {
            const obs = obstacles[i];
            obs.x -= gameSpeed;

            const hitX = player.x + 3 < obs.x + obs.w && player.x + player.w - 3 > obs.x;
            const hitY = player.y + 3 < obs.y + obs.h && player.y + player.h - 2 > obs.y;
            if (hitX && hitY) {
               runnerGameOver = true;
               if (runnerScore > runnerBest) {
                  runnerBest = runnerScore;
                  localStorage.setItem('ksaRunnerBest', String(runnerBest));
                  if (runnerBestEl) runnerBestEl.textContent = runnerBest;
               }
            }

            if (obs.x + obs.w < -10) {
               obstacles.splice(i, 1);
               if (!runnerGameOver) {
                  runnerScore += 1;
                  if (runnerScoreEl) runnerScoreEl.textContent = runnerScore;
                  gameSpeed = Math.min(8.5, gameSpeed + 0.12);
               }
            }
         }
      }

      // Draw runner character
      runnerCtx.fillStyle = '#8e44ad';
      runnerCtx.fillRect(player.x, player.y, player.w, player.h);
      runnerCtx.fillStyle = '#fff';
      runnerCtx.fillRect(player.x + 15, player.y + 6, 4, 4);

      // Draw obstacles
      runnerCtx.fillStyle = '#2c3e50';
      obstacles.forEach((obs) => {
         runnerCtx.fillRect(obs.x, obs.y, obs.w, obs.h);
      });

      if (runnerGameOver) {
         runnerCtx.fillStyle = 'rgba(0, 0, 0, 0.55)';
         runnerCtx.fillRect(0, 0, runnerCanvas.width, runnerCanvas.height);
         runnerCtx.fillStyle = '#fff';
         runnerCtx.font = 'bold 18px Poppins, sans-serif';
         runnerCtx.textAlign = 'center';
         runnerCtx.fillText('Game Over — Click or Press Space to Retry', runnerCanvas.width / 2, 90);
      }

      runnerAnimId = requestAnimationFrame(updateRunner);
   }

   function startRunnerGame() {
      if (!runnerStage || !runnerCtx) return;
      runnerStage.classList.add('active');
      resetPlayer();
      runnerActive = true;
      if (runnerAnimId) cancelAnimationFrame(runnerAnimId);
      runnerAnimId = requestAnimationFrame(updateRunner);
   }

   function launchPythonGame() {
      startRunnerGame();
   }

   if (runnerCanvas) {
      runnerCanvas.addEventListener('pointerdown', triggerJump);
   }

   document.addEventListener('keydown', (e) => {
      if (!runnerActive || !noNetworkOverlay.classList.contains('active')) return;
      if (e.code === 'Space' || e.code === 'ArrowUp') {
         e.preventDefault();
         triggerJump();
      }
   });

   function updateNetworkStatus(isOnline) {
      if (!isOnline) {
         noNetworkOverlay.classList.add('active');
      } else {
         noNetworkOverlay.classList.remove('active');
         runnerActive = false;
         if (runnerAnimId) cancelAnimationFrame(runnerAnimId);
      }
   }

   function checkNetworkNow() {
      if (!navigator.onLine) {
         updateNetworkStatus(false);
         return;
      }

      const controller = new AbortController();
      const timer = setTimeout(() => controller.abort(), 4000);

      fetch('https://www.google.com/generate_204', {
         mode: 'no-cors',
         cache: 'no-store',
         signal: controller.signal
      })
      .then(() => {
         clearTimeout(timer);
         updateNetworkStatus(true);
      })
      .catch(() => {
         clearTimeout(timer);
         updateNetworkStatus(false);
      });
   }

   window.addEventListener('DOMContentLoaded', checkNetworkNow);
   window.addEventListener('offline', () => updateNetworkStatus(false));
   window.addEventListener('online', checkNetworkNow);
</script>
