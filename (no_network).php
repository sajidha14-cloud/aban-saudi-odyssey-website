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
      padding: 2.4rem 3rem;
      max-width: 44rem;
      width: 100%;
      box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .3);
   }

   #noNetworkBox img.offline-gif {
      width: 10rem;
      height: 10rem;
      object-fit: cover;
      border-radius: .6rem;
      margin: 0 auto 1rem;
      display: block;
   }

   #noNetworkBox h2 {
      font-size: 2.4rem;
      color: #8e44ad;
      margin-bottom: .6rem;
      text-transform: uppercase;
   }

   #noNetworkBox p.offline-text {
      font-size: 1.5rem;
      margin-bottom: 1.8rem;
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
      padding: 1rem 2.4rem;
      font-size: 1.5rem;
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
</style>

<div id="noNetworkOverlay">
   <div id="noNetworkBox">
      <img class="offline-gif" src="images/no_network.gif" alt="No network animation">
      <h2>no network</h2>
      <p class="offline-text">Please check your internet connection and try again.</p>
      <div class="no-net-actions">
         <button type="button" class="play-python-btn" onclick="launchPythonGame()">Play Game</button>
         <button type="button" onclick="checkNetworkNow()">Retry</button>
      </div>
   </div>
</div>

<script>
   const noNetworkOverlay = document.getElementById('noNetworkOverlay');
   const GO_LAUNCHER_URL = 'http://127.0.0.1:8787/launch-game';

   function launchPythonGame() {
      fetch(GO_LAUNCHER_URL).catch(() => {});
   }

   function updateNetworkStatus(isOnline) {
      if (!isOnline) {
         noNetworkOverlay.classList.add('active');
      } else {
         noNetworkOverlay.classList.remove('active');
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