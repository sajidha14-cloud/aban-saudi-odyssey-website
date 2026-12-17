<style>
   #noNetworkOverlay {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 99999;
      background: rgba(34, 34, 34, 0.92);
      color: #fff;
      font-family: 'Poppins', Arial, sans-serif;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 1.6rem;
   }

   #noNetworkOverlay.active {
      display: flex;
   }

   #noNetworkBox {
      background: #fff;
      color: #222;
      border: .1rem solid #222;
      padding: 2rem 2.4rem;
      max-width: 94rem;
      width: 100%;
      box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .3);
      max-height: 95vh;
      overflow-y: auto;
   }

   #noNetworkBox img.offline-gif {
      width: 8rem;
      height: 8rem;
      object-fit: cover;
      border-radius: .6rem;
      margin: 0 auto .8rem;
      display: block;
   }

   #noNetworkBox h2 {
      font-size: 2.2rem;
      color: #8e44ad;
      margin-bottom: .4rem;
      text-transform: uppercase;
   }

   #noNetworkBox p.offline-text {
      font-size: 1.4rem;
      margin-bottom: 1.4rem;
      color: #555;
   }

   .no-net-actions {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
   }

   #noNetworkBox button {
      background: #222;
      color: #fff;
      border: none;
      padding: .9rem 2rem;
      font-size: 1.4rem;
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
      margin-top: 1.4rem;
      border: .15rem solid #463726;
      background: #f7f4ec;
      padding: 1rem;
   }

   #runnerStage.active {
      display: block;
   }

   #runnerTopBar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: .8rem;
      margin-bottom: .8rem;
      font-size: 1.35rem;
      font-weight: 700;
      color: #222;
   }

   #runnerCanvas {
      width: 100%;
      max-width: 900px;
      height: auto;
      aspect-ratio: 900 / 360;
      display: block;
      margin: 0 auto;
      background: #f7f4ec;
      border: .1rem solid #222;
      cursor: pointer;
      touch-action: manipulation;
   }

   .runner-controls {
      display: flex;
      justify-content: center;
      gap: 1rem;
      flex-wrap: wrap;
      margin-top: .9rem;
   }

   #runnerHelp {
      font-size: 1.2rem;
      color: #5a5a5a;
      margin-top: .6rem;
   }
</style>

<div id="noNetworkOverlay">
   <div id="noNetworkBox">
      <img class="offline-gif" src="images/no_network.gif" alt="No network animation">
      <h2>no network</h2>
      <p class="offline-text">Please check your internet connection and try again, or play Aban’s Saudi Odyssey Offline Tourist Runner.</p>
      <div class="no-net-actions">
         <button type="button" class="play-python-btn" onclick="launchPythonGame()">Play Game</button>
         <button type="button" onclick="checkNetworkNow()">Retry</button>
      </div>

      <div id="runnerStage">
         <div id="runnerTopBar">
            <span id="runnerHud">Score: 0000   Best: 0000   Landmarks: 0</span>
            <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
               <button type="button" id="runnerMuteBtn" onclick="toggleRunnerMute()" style="padding:.45rem 1.1rem;font-size:1.2rem;">Sound: ON [M]</button>
               <button type="button" onclick="resetRunnerGame()" style="padding:.45rem 1.1rem;font-size:1.2rem;">Restart [R]</button>
            </div>
         </div>
         <canvas id="runnerCanvas" width="900" height="360"></canvas>
         <div class="runner-controls">
            <button type="button" onpointerdown="runnerJumpAction()">Jump (Space/Up)</button>
            <button type="button" onpointerdown="setRunnerDuck(true)" onpointerup="setRunnerDuck(false)" onpointerleave="setRunnerDuck(false)">Duck (Down)</button>
         </div>
         <div id="runnerHelp">SPACE/UP: Jump   DOWN: Duck   Avoid AIRPORTs, collect KSA places!   [M: Mute]</div>
      </div>
   </div>
</div>

<script>
   const noNetworkOverlay = document.getElementById('noNetworkOverlay');
   const runnerStage = document.getElementById('runnerStage');
   const runnerCanvas = document.getElementById('runnerCanvas');
   const runnerCtx = runnerCanvas ? runnerCanvas.getContext('2d') : null;
   const runnerHudEl = document.getElementById('runnerHud');
   const runnerMuteBtn = document.getElementById('runnerMuteBtn');

   const GAME_WIDTH = 900;
   const GAME_HEIGHT = 360;
   const GROUND_Y = 285;
   const LANDMARKS = ['AlUla', 'Diriyah', 'Red Sea', 'Riyadh', 'Abha', 'Taif'];

   const SKY_DAY = '#f7f4ec';
   const SAND_COLOR = '#dab981';
   const GROUND_LINE = '#463726';
   const PURPLE = '#8e44ad';
   const DARK = '#222222';
   const GOLD = '#d4a017';
   const AIRPORT_RED = '#b71c1c';
   const AIRPORT_BLUE = '#1976d2';

   function tryLoadImage(paths) {
      const img = new Image();
      let idx = 0;
      img.loadedOk = false;
      img.onload = () => { img.loadedOk = true; };
      img.onerror = () => {
         idx += 1;
         if (idx < paths.length) {
            img.src = paths[idx];
         }
      };
      img.src = paths[0];
      return img;
   }

   const touristImg = tryLoadImage(['game_assets/tourist_game.png']);
   const landmarkImg = tryLoadImage(['game_assets/landmark_game.png', 'game_assets/landmark_game..png']);
   const airportImg = tryLoadImage(['game_assets/airport_game.png']);

   let audioCtx = null;
   let runnerMuted = false;

   function playTone(freqHz, durationSec, volume) {
      if (runnerMuted) return;
      try {
         const AudioContextClass = window.AudioContext || window.webkitAudioContext;
         if (!AudioContextClass) return;
         if (!audioCtx) audioCtx = new AudioContextClass();
         if (audioCtx.state === 'suspended') audioCtx.resume();

         const osc = audioCtx.createOscillator();
         const gain = audioCtx.createGain();
         osc.type = 'sine';
         osc.frequency.setValueAtTime(freqHz, audioCtx.currentTime);

         gain.gain.setValueAtTime(volume, audioCtx.currentTime);
         gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + durationSec);

         osc.connect(gain);
         gain.connect(audioCtx.destination);
         osc.start();
         osc.stop(audioCtx.currentTime + durationSec);
      } catch (e) {}
   }

   function toggleRunnerMute() {
      runnerMuted = !runnerMuted;
      if (runnerMuteBtn) {
         runnerMuteBtn.textContent = runnerMuted ? 'Sound: OFF [M]' : 'Sound: ON [M]';
      }
   }

   let tourist = null;
   let landmarks = [];
   let airports = [];
   let speed = 310.0;
   let distanceScore = 0.0;
   let landmarkScore = 0;
   let bestScore = Number(localStorage.getItem('ksaTouristBestScore') || 0);
   let spawnTimer = 0.9;
   let gameOver = false;
   let gameOverReason = '';
   let runnerAnimId = null;
   let lastFrameTime = 0;

   function createTourist() {
      return {
         x: 110,
         y: GROUND_Y,
         w: 42,
         h: 54,
         duckH: 32,
         vy: 0.0,
         gravity: 2200.0,
         jumpVel: -740.0,
         onGround: true,
         ducking: false,
         stepPhase: 0.0,
         jump() {
            if (this.onGround) {
               this.vy = this.jumpVel;
               this.onGround = false;
            }
         },
         setDuck(active) {
            this.ducking = Boolean(active && this.onGround);
         },
         update(dt) {
            if (!this.onGround) {
               this.vy += this.gravity * dt;
               this.y += this.vy * dt;
               if (this.y >= GROUND_Y) {
                  this.y = GROUND_Y;
                  this.vy = 0.0;
                  this.onGround = true;
               }
            }
            this.stepPhase += dt * 14.0;
         },
         rect() {
            const currentH = this.ducking ? this.duckH : this.h;
            return {
               x: this.x,
               y: this.y - currentH,
               w: this.w,
               h: currentH
            };
         },
         draw(ctx) {
            const r = this.rect();
            if (touristImg.loadedOk) {
               ctx.drawImage(touristImg, r.x, r.y, r.w, r.h);
               return;
            }
            ctx.fillStyle = PURPLE;
            ctx.beginPath();
            ctx.roundRect(r.x + 6, r.y + 12, r.w - 12, r.h - 12, 4);
            ctx.fill();

            ctx.fillStyle = '#f0c49e';
            ctx.beginPath();
            ctx.arc(r.x + r.w / 2, r.y + 8, 8, 0, Math.PI * 2);
            ctx.fill();

            ctx.strokeStyle = GOLD;
            ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(r.x + r.w / 2 - 13, r.y + 3);
            ctx.lineTo(r.x + r.w / 2 + 13, r.y + 3);
            ctx.stroke();

            const legOffset = (this.onGround && !this.ducking) ? Math.sin(this.stepPhase) * 6 : 0;
            ctx.strokeStyle = DARK;
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(r.x + 11, r.y + r.h);
            ctx.lineTo(r.x + 11 + legOffset, GROUND_Y + 6);
            ctx.moveTo(r.x + 23, r.y + r.h);
            ctx.lineTo(r.x + 23 - legOffset, GROUND_Y + 6);
            ctx.stroke();
         }
      };
   }

   function rectsOverlap(a, b) {
      return a.x < b.x + b.w &&
             a.x + a.w > b.x &&
             a.y < b.y + b.h &&
             a.y + a.h > b.y;
   }

   function resetRunnerGame() {
      tourist = createTourist();
      landmarks = [];
      airports = [];
      speed = 310.0;
      distanceScore = 0.0;
      landmarkScore = 0;
      spawnTimer = 0.9;
      gameOver = false;
      gameOverReason = '';
      lastFrameTime = performance.now();
      updateHud(0);
   }

   function setRunnerDuck(active) {
      if (tourist && !gameOver) {
         tourist.setDuck(active);
      }
   }

   function runnerJumpAction() {
      if (gameOver) {
         resetRunnerGame();
         return;
      }
      if (tourist) {
         tourist.jump();
      }
   }

   function updateHud(totalScore) {
      if (!runnerHudEl) return;
      const paddedScore = String(totalScore).padStart(4, '0');
      const paddedBest = String(bestScore).padStart(4, '0');
      const count = Math.floor(landmarkScore / 25);
      runnerHudEl.textContent = `Score: ${paddedScore}   Best: ${paddedBest}   Landmarks: ${count}`;
   }

   function stepRunner(now) {
      if (!runnerStage || !runnerStage.classList.contains('active') || !runnerCtx) return;

      const dt = Math.min((now - lastFrameTime) / 1000.0, 0.05);
      lastFrameTime = now;

      let totalScore = Math.floor(distanceScore) + landmarkScore;

      if (!gameOver && tourist) {
         speed = Math.min(680.0, speed + 8.0 * dt);
         distanceScore += speed * dt * 0.04;
         tourist.update(dt);

         spawnTimer -= dt;
         if (spawnTimer <= 0) {
            const spawnX = GAME_WIDTH + 40;
            const elevatedAirport = Math.random() < 0.25;
            const apH = elevatedAirport ? 36 : 52;
            const apY = elevatedAirport ? (GROUND_Y - 78) : (GROUND_Y - apH);
            airports.push({
               x: spawnX,
               y: apY,
               w: 64,
               h: apH
            });

            const lmY = GROUND_Y - (Math.random() < 0.6 ? 85 : 22);
            const lmX = spawnX + 90 + Math.floor(Math.random() * 91);
            landmarks.push({
               x: lmX,
               y: lmY,
               size: 38,
               radius: 19,
               label: LANDMARKS[Math.floor(Math.random() * LANDMARKS.length)],
               collected: false
            });

            spawnTimer = (1.15 + Math.random() * 0.7) * (310.0 / speed);
         }

         const tRect = tourist.rect();

         for (const lm of landmarks) {
            lm.x -= speed * dt;
            const lmRect = {
               x: lm.x - lm.radius,
               y: lm.y - lm.radius,
               w: lm.size,
               h: lm.size
            };
            if (!lm.collected && rectsOverlap(tRect, lmRect)) {
               lm.collected = true;
               landmarkScore += 25;
               playTone(880, 0.12, 0.22);
            }
         }

         for (const ap of airports) {
            ap.x -= speed * dt;
            if (rectsOverlap(tRect, ap)) {
               gameOver = true;
               gameOverReason = 'Hit an AIRPORT — you got flown out of Saudi Arabia!';
               playTone(190, 0.35, 0.30);
            }
         }

         landmarks = landmarks.filter((lm) => lm.x > -60 && !lm.collected);
         airports = airports.filter((ap) => ap.x > -80);

         totalScore = Math.floor(distanceScore) + landmarkScore;
         if (totalScore > bestScore) {
            bestScore = totalScore;
            localStorage.setItem('ksaTouristBestScore', String(bestScore));
         }
         updateHud(totalScore);
      }

      // Render frame
      runnerCtx.fillStyle = SKY_DAY;
      runnerCtx.fillRect(0, 0, GAME_WIDTH, GAME_HEIGHT);

      runnerCtx.fillStyle = SAND_COLOR;
      runnerCtx.fillRect(0, GROUND_Y, GAME_WIDTH, GAME_HEIGHT - GROUND_Y);

      runnerCtx.strokeStyle = GROUND_LINE;
      runnerCtx.lineWidth = 3;
      runnerCtx.beginPath();
      runnerCtx.moveTo(0, GROUND_Y);
      runnerCtx.lineTo(GAME_WIDTH, GROUND_Y);
      runnerCtx.stroke();

      // Landmarks
      runnerCtx.font = 'bold 12px Arial, sans-serif';
      runnerCtx.textAlign = 'center';
      for (const lm of landmarks) {
         if (lm.collected) continue;
         const r = {
            x: lm.x - lm.radius,
            y: lm.y - lm.radius,
            w: lm.size,
            h: lm.size
         };
         if (landmarkImg.loadedOk) {
            runnerCtx.drawImage(landmarkImg, r.x, r.y, r.w, r.h);
         } else {
            runnerCtx.fillStyle = GOLD;
            runnerCtx.beginPath();
            runnerCtx.arc(lm.x, lm.y, lm.radius, 0, Math.PI * 2);
            runnerCtx.fill();
            runnerCtx.strokeStyle = DARK;
            runnerCtx.lineWidth = 2;
            runnerCtx.stroke();
         }
         runnerCtx.fillStyle = DARK;
         runnerCtx.fillText(lm.label, lm.x, r.y - 6);
      }

      // Airport hazards
      for (const ap of airports) {
         if (airportImg.loadedOk) {
            runnerCtx.drawImage(airportImg, ap.x, ap.y, ap.w, ap.h);
         } else {
            runnerCtx.fillStyle = AIRPORT_BLUE;
            runnerCtx.fillRect(ap.x, ap.y, ap.w, ap.h);
            runnerCtx.strokeStyle = AIRPORT_RED;
            runnerCtx.lineWidth = 2;
            runnerCtx.strokeRect(ap.x, ap.y, ap.w, ap.h);

            runnerCtx.strokeStyle = '#ffffff';
            runnerCtx.lineWidth = 3;
            runnerCtx.beginPath();
            runnerCtx.moveTo(ap.x + 10, ap.y + ap.h / 2);
            runnerCtx.lineTo(ap.x + ap.w - 10, ap.y + ap.h / 2);
            runnerCtx.stroke();
         }
         runnerCtx.fillStyle = airportImg.loadedOk ? AIRPORT_RED : '#ffffff';
         runnerCtx.fillText('AIRPORT', ap.x + ap.w / 2, ap.y - 5);
      }

      if (tourist) {
         tourist.draw(runnerCtx);
      }

      // Top-left HUD & instructions matching original game
      const count = Math.floor(landmarkScore / 25);
      runnerCtx.textAlign = 'left';
      runnerCtx.fillStyle = DARK;
      runnerCtx.font = 'bold 16px Arial, sans-serif';
      runnerCtx.fillText(
         `Score: ${String(totalScore).padStart(4, '0')}   Best: ${String(bestScore).padStart(4, '0')}   Landmarks: ${count}   [M: Mute]`,
         18,
         28
      );

      runnerCtx.fillStyle = '#5a5a5a';
      runnerCtx.font = 'bold 12px Arial, sans-serif';
      runnerCtx.fillText('SPACE/UP: Jump   DOWN: Duck   Avoid AIRPORTs, collect KSA places!', 18, 48);

      if (gameOver) {
         runnerCtx.fillStyle = 'rgba(34, 34, 34, 0.68)';
         runnerCtx.fillRect(0, 0, GAME_WIDTH, GAME_HEIGHT);

         runnerCtx.textAlign = 'center';
         runnerCtx.fillStyle = '#ffffff';
         runnerCtx.font = 'bold 22px Arial, sans-serif';
         runnerCtx.fillText(gameOverReason, GAME_WIDTH / 2, GAME_HEIGHT / 2 - 24);

         runnerCtx.fillStyle = '#ffeb82';
         runnerCtx.font = 'bold 16px Arial, sans-serif';
         runnerCtx.fillText(
            `Final Score: ${totalScore} — Press SPACE or R to run again`,
            GAME_WIDTH / 2,
            GAME_HEIGHT / 2 + 12
         );
      }

      runnerAnimId = requestAnimationFrame(stepRunner);
   }

   function launchPythonGame() {
      if (!runnerStage) return;
      runnerStage.classList.add('active');
      resetRunnerGame();
      if (runnerAnimId) cancelAnimationFrame(runnerAnimId);
      runnerAnimId = requestAnimationFrame(stepRunner);
   }

   if (runnerCanvas) {
      runnerCanvas.addEventListener('pointerdown', runnerJumpAction);
   }

   document.addEventListener('keydown', (e) => {
      if (!noNetworkOverlay.classList.contains('active') || !runnerStage.classList.contains('active')) {
         return;
      }
      if (e.code === 'Space' || e.code === 'ArrowUp' || e.code === 'KeyW') {
         e.preventDefault();
         runnerJumpAction();
      } else if (e.code === 'ArrowDown' || e.code === 'KeyS') {
         e.preventDefault();
         setRunnerDuck(true);
      } else if (e.code === 'KeyR' && gameOver) {
         e.preventDefault();
         resetRunnerGame();
      } else if (e.code === 'KeyM') {
         e.preventDefault();
         toggleRunnerMute();
      }
   });

   document.addEventListener('keyup', (e) => {
      if (e.code === 'ArrowDown' || e.code === 'KeyS') {
         setRunnerDuck(false);
      }
   });

   function updateNetworkStatus(isOnline) {
      if (!isOnline) {
         noNetworkOverlay.classList.add('active');
      } else {
         noNetworkOverlay.classList.remove('active');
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
