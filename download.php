<?php
$repoReleasesUrl = 'https://github.com/sajidha14-cloud/aban-saudi-odyssey-app/releases';
$downloadBase    = $repoReleasesUrl . '/download';

// Add new release versions at the top when you publish future v* tags
$releases = [
   'v1.0.0' => [
      'label' => 'v1.0.0 (Latest)',
      'notes' => 'Initial multi-platform release of Aban’s Saudi Odyssey.',
      'files' => [
         'windows' => 'AbanSaudiOdyssey-windows.zip',
         'macos'   => 'AbanSaudiOdyssey-macos.zip',
         'linux'   => 'AbanSaudiOdyssey-linux.tar.gz',
         'android' => 'AbanSaudiOdyssey-android.apk',
         'ios'     => null, // Optional: add a TestFlight URL when available
      ],
   ],
];

$versionKeys   = array_keys($releases);
$latestVersion = $versionKeys[0] ?? 'v1.0.0';

$version = trim($_GET['version'] ?? $latestVersion);
if (!isset($releases[$version])) {
   $version = $latestVersion;
}
$currentRelease = $releases[$version];

$type     = strtolower(trim($_GET['type'] ?? ''));
$platform = strtolower(trim($_GET['platform'] ?? ''));

$platforms = [
   'windows' => [
      'group'      => 'computer',
      'title'      => 'Windows',
      'icon'       => 'fab fa-windows',
      'file_label' => "Download Windows ($version)",
      'steps'      => [
         "Click the download button to get AbanSaudiOdyssey-windows.zip for $version.",
         'Right-click the downloaded .zip file and select "Extract All...".',
         'Open the extracted folder and run the app executable.',
         'If Windows SmartScreen appears, click "More info" → "Run anyway".',
      ],
   ],
   'macos' => [
      'group'      => 'computer',
      'title'      => 'macOS',
      'icon'       => 'fab fa-apple',
      'file_label' => "Download macOS ($version)",
      'steps'      => [
         "Click the download button to get AbanSaudiOdyssey-macos.zip for $version.",
         'Double-click the .zip file to extract the .app bundle.',
         'Drag the app into your Applications folder.',
         'On first launch, right-click → "Open" if macOS warns about an unidentified developer.',
      ],
   ],
   'linux' => [
      'group'      => 'computer',
      'title'      => 'Linux',
      'icon'       => 'fab fa-linux',
      'file_label' => "Download Linux ($version)",
      'steps'      => [
         "Click the download button to get AbanSaudiOdyssey-linux.tar.gz for $version.",
         'Extract the archive: tar -xzf AbanSaudiOdyssey-linux.tar.gz',
         'Run the extracted app binary from your file manager or terminal.',
      ],
   ],
   'android' => [
      'group'      => 'phone',
      'title'      => 'Android',
      'icon'       => 'fab fa-android',
      'file_label' => "Download Android APK ($version)",
      'steps'      => [
         "Click the download button on your Android device to get the $version .apk.",
         'Open the file from your Notifications or Downloads folder.',
         'If prompted, allow "Install from this source" for your browser or Files app, then tap Install.',
      ],
   ],
'ios' => [
      'group'      => 'phone',
      'title'      => 'iPhone / iPad (iOS)',
      'icon'       => 'fab fa-apple',
      'file_label' => "Download iOS Release ($version)",
      'steps'      => [
         'Enable Developer Mode on your iPhone or iPad: open Settings → Privacy & Security → Developer Mode, turn it on, and restart your device when prompted.',
         'Download the ' . $version . ' iOS build (.ipa) or open the TestFlight invite link from the GitHub Release page.',
         'If installing via sideloading, sign the .ipa with your Apple ID or developer certificate using a signing tool (such as Xcode, AltStore, or Sideloadly) on your computer.',
         'On your iPhone/iPad, open Settings → General → VPN & Device Management, tap your developer profile, and tap "Trust" so the app can launch.',
         'Return to your Home Screen and open Aban’s Saudi Odyssey.',
      ],
   ],
];

function getPlatformDownloadUrl(
   string $version,
   string $platform,
   array $release,
   string $downloadBase,
   string $repoReleasesUrl
): string {
   $asset = $release['files'][$platform] ?? null;
   if (is_string($asset) && $asset !== '') {
      if (preg_match('#^https?://#i', $asset)) {
         return $asset;
      }
      return $downloadBase . '/' . rawurlencode($version) . '/' . rawurlencode($asset);
   }
   return $repoReleasesUrl . '/tag/' . rawurlencode($version);
}

function buildDownloadUrl(array $params): string {
   $filtered = array_filter($params, static fn($v) => $v !== null && $v !== '');
   return 'download.php' . ($filtered ? '?' . http_build_query($filtered) : '');
}

$active = $platforms[$platform] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Download the App - Aban's Saudi Odyssey</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <style>
      .dl-section { padding: 3rem 5%; min-height: 60vh; }
.dl-heading { text-align: center; margin-bottom: 1.2rem; font-size: clamp(2.2rem, 5vw, 3.2rem); color: #222; }
.dl-sub { text-align: center; margin-bottom: 2rem; font-size: clamp(1.4rem, 2.5vw, 1.7rem); color: #555; }
.dl-bar { display: flex; justify-content: center; align-items: center; gap: 1rem; margin-bottom: 2.5rem; flex-wrap: wrap; }
.dl-version-select { padding: 1rem 1.4rem; font-size: 1.5rem; border: 1px solid #ccc; border-radius: .5rem; background: #fff; max-width: 100%; }
.dl-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 24rem), 1fr)); gap: 1.8rem; }
.dl-card { background: #fff; border: 1px solid #ddd; border-radius: .6rem; padding: 2.2rem 1.6rem; text-align: center; box-shadow: 0 .5rem 1rem rgba(0,0,0,.08); }
.dl-card i { font-size: 3.6rem; color: #8e44ad; margin-bottom: 1.2rem; }
.dl-card h3 { font-size: 2rem; color: #222; margin-bottom: 1rem; }
.dl-detail { max-width: 72rem; width: 100%; margin: 0 auto; background: #fff; border: 1px solid #ddd; border-radius: .6rem; padding: clamp(1.8rem, 4vw, 3rem); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08); }
.dl-detail h2 { font-size: clamp(2rem, 4vw, 2.6rem); margin-bottom: 1rem; color: #222; }
.dl-steps { margin: 1.8rem 0; padding-left: 2rem; font-size: clamp(1.4rem, 2.5vw, 1.6rem); line-height: 1.7; color: #333; overflow-wrap: break-word; }
.dl-steps li { margin-bottom: .9rem; }
.dl-back { display: inline-block; margin-top: 1.5rem; font-size: 1.5rem; color: #8e44ad; }

@media (max-width: 600px) {
   .dl-section { padding: 2.5rem 1.5rem; }
   .dl-bar { flex-direction: column; align-items: stretch; }
   .dl-bar .btn, .dl-version-select { width: 100%; text-align: center; }
   .dl-card .btn, .dl-detail .btn { width: 100%; text-align: center; }
}
   </style>
</head>
<body>

<section class="header">
   <a href="home.php" class="logo">Aban's Saudi Odyssey</a>
   <nav class="navbar">
      <a href="home.php">home</a>
      <a href="about.php">about</a>
      <a href="package.php">package</a>
      <a href="book.php">book</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<section class="dl-section">
   <h1 class="dl-heading">Download the App</h1>
   <p class="dl-sub"><?= htmlspecialchars($currentRelease['notes']) ?></p>

   <form method="get" action="download.php" class="dl-bar">
      <?php if ($type !== ''): ?>
         <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
      <?php endif; ?>
      <?php if ($platform !== ''): ?>
         <input type="hidden" name="platform" value="<?= htmlspecialchars($platform) ?>">
      <?php endif; ?>
      <label for="version" style="font-size:1.5rem; color:#333;">Version:</label>
      <select id="version" name="version" class="dl-version-select" onchange="this.form.submit()">
         <?php foreach ($releases as $verKey => $verInfo): ?>
            <option value="<?= htmlspecialchars($verKey) ?>" <?= $verKey === $version ? 'selected' : '' ?>>
               <?= htmlspecialchars($verInfo['label'] ?? $verKey) ?>
            </option>
         <?php endforeach; ?>
      </select>
      <a href="<?= htmlspecialchars(buildDownloadUrl(['version' => $version, 'type' => 'computer'])) ?>" class="btn">
         <i class="fas fa-desktop"></i> Computer
      </a>
      <a href="<?= htmlspecialchars(buildDownloadUrl(['version' => $version, 'type' => 'phone'])) ?>" class="btn">
         <i class="fas fa-mobile-alt"></i> Phone
      </a>
      <a href="<?= htmlspecialchars(buildDownloadUrl(['version' => $version])) ?>" class="btn">All</a>
   </form>

   <?php if ($active): ?>
      <?php $downloadUrl = getPlatformDownloadUrl($version, $platform, $currentRelease, $downloadBase, $repoReleasesUrl); ?>
      <div class="dl-detail">
         <h2><i class="<?= htmlspecialchars($active['icon']) ?>"></i> <?= htmlspecialchars($active['title']) ?></h2>
         <p style="font-size:1.6rem; color:#555; margin-bottom:1.5rem;">
            Release <strong><?= htmlspecialchars($version) ?></strong> — follow the steps below to install.
         </p>
         <a href="<?= htmlspecialchars($downloadUrl) ?>" target="_blank" rel="noopener" class="btn">
            <i class="fas fa-download"></i> <?= htmlspecialchars($active['file_label']) ?>
         </a>
         <ol class="dl-steps">
            <?php foreach ($active['steps'] as $step): ?>
               <li><?= htmlspecialchars($step) ?></li>
            <?php endforeach; ?>
         </ol>
         <a class="dl-back" href="<?= htmlspecialchars(buildDownloadUrl(['version' => $version, 'type' => $active['group']])) ?>">
            <i class="fas fa-arrow-left"></i> Back to <?= htmlspecialchars(ucfirst($active['group'])) ?> options
         </a>
      </div>
   <?php else: ?>
      <div class="dl-grid">
         <?php foreach ($platforms as $key => $info): ?>
            <?php if ($type === '' || $info['group'] === $type): ?>
               <?php $cardUrl = getPlatformDownloadUrl($version, $key, $currentRelease, $downloadBase, $repoReleasesUrl); ?>
               <div class="dl-card">
                  <i class="<?= htmlspecialchars($info['icon']) ?>"></i>
                  <h3><?= htmlspecialchars($info['title']) ?></h3>
                  <div style="display:flex; gap:.8rem; justify-content:center; flex-wrap:wrap;">
                     <a href="<?= htmlspecialchars(buildDownloadUrl(['version' => $version, 'platform' => $key])) ?>" class="btn">
                        Guide &amp; Steps
                     </a>
                     <a href="<?= htmlspecialchars($cardUrl) ?>" target="_blank" rel="noopener" class="btn">
                        Direct (<?= htmlspecialchars($version) ?>)
                     </a>
                  </div>
               </div>
            <?php endif; ?>
         <?php endforeach; ?>
      </div>
   <?php endif; ?>
</section>

<section class="footer">
   <div class="box-container">
      <div class="box">
         <h3>quick links</h3>
         <a href="home.php"> <i class="fas fa-angle-right"></i> home</a>
         <a href="about.php"> <i class="fas fa-angle-right"></i> about</a>
         <a href="package.php"> <i class="fas fa-angle-right"></i> package</a>
         <a href="book.php"> <i class="fas fa-angle-right"></i> book</a>
      </div>
      <div class="box">
         <h3>extra links</h3>
         <a href="(ask_questions).php"> <i class="fas fa-angle-right"></i> ask questions</a>
         <a href="about.php"> <i class="fas fa-angle-right"></i> about us</a>
         <a href="(privacy policy).php"> <i class="fas fa-angle-right"></i> privacy policy</a>
         <a href="(terms_of_use).php"> <i class="fas fa-angle-right"></i> terms of use</a>
      </div>
      <div class="box">
         <h3>contact info</h3>
         <a href=""> <i class="fas fa-phone"></i> +966-12-114-1916 </a>
         <a href=""> <i class="fas fa-phone"></i> +966-11-400-0000 </a>
         <a href=""> <i class="fas fa-envelope"></i> abanssaudiodyssey@gmail.com </a>
         <a href="https://www.google.com/maps/place/Riyad+Bank+ATM/@24.732917,46.8188418,17z/data=!3m1!4b1!4m6!3m5!1s0x3e2f01c59916a239:0x5cf0c8fcade9a693!8m2!3d24.7329121!4d46.8214167!16s%2Fg%2F11k7jqmpts!5m1!1e1?entry=ttu&g_ep=EgoyMDI2MTExMC4wIKXMDSoASAFQAw%3D%3D"> <i class="fas fa-map"></i> 2596 العريجاء, An Nasim Al Gharbi, Riyadh 14231 </a>
      </div>
      <div class="box">
         <h3>follow us</h3>
         <a href="https://www.facebook.com/ALYasmin/"> <i class="fab fa-facebook-f"></i> facebook </a>
         <a href="https://x.com/ataaeduco/status/2008833007017455900"> <i class="fab fa-twitter"></i> twitter </a>
         <a href="https://www.instagram.com/p/DXEG0-TjGAI/"> <i class="fab fa-instagram"></i> instagram </a>
         <a href="https://www.linkedin.com/company/al-yasmin-international-school/home/"> <i class="fab fa-linkedin"></i> LinkedIn </a>
      </div>
      <div class="box">
         <h3>download the app</h3>
         <a href="download.php?type=computer"> <i class="fas fa-desktop"></i> download for computer </a>
         <a href="download.php?type=phone"> <i class="fas fa-mobile-alt"></i> download for phone </a>
      </div>
   </div>
   <div class="credit"> created by <span>Aban Adam Syed Gavasker Hyder</span> | all rights reserved! </div>
</section>

<script src="js/script.js"></script>
</body>
</html>
