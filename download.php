<?php
$releasesBase = 'https://github.com/sajidha14-cloud/aban-saudi-odyssey-app/releases/latest';

$type     = strtolower(trim($_GET['type'] ?? ''));
$platform = strtolower(trim($_GET['platform'] ?? ''));

$platforms = [
   'windows' => [
      'group'       => 'computer',
      'title'       => 'Windows',
      'icon'        => 'fab fa-windows',
      'file_label'  => 'Download for Windows (.exe / .zip)',
      'url'         => $releasesBase,
      'steps'       => [
         'Click the download button above to open the latest GitHub Release.',
         'Download the Windows installer (.exe) or archive (.zip).',
         'If .zip, right-click the file and choose "Extract All...".',
         'Run the installer. If Windows SmartScreen appears, click "More info" → "Run anyway".',
         'Open Aban’s Saudi Odyssey from your Start Menu or Desktop.'
      ]
   ],
   'macos' => [
      'group'       => 'computer',
      'title'       => 'macOS',
      'icon'        => 'fab fa-apple',
      'file_label'  => 'Download for macOS (.dmg / .zip)',
      'url'         => $releasesBase,
      'steps'       => [
         'Click the download button above to open the latest GitHub Release.',
         'Download the macOS package (.dmg or .zip).',
         'Open the .dmg and drag Aban’s Saudi Odyssey into your Applications folder.',
         'On first launch, if macOS blocks an unidentified developer, right-click the app in Applications and click "Open", then confirm "Open".'
      ]
   ],
   'linux' => [
      'group'       => 'computer',
      'title'       => 'Linux',
      'icon'        => 'fab fa-linux',
      'file_label'  => 'Download for Linux (.AppImage / .tar.gz)',
      'url'         => $releasesBase,
      'steps'       => [
         'Click the download button above to open the latest GitHub Release.',
         'Download the Linux bundle (.AppImage or .tar.gz).',
         'For .AppImage: open a terminal in your Downloads folder and run: chmod +x AbanSaudiOdyssey*.AppImage',
         'Double-click the file or run it from the terminal to launch.'
      ]
   ],
   'android' => [
      'group'       => 'phone',
      'title'       => 'Android',
      'icon'        => 'fab fa-android',
      'file_label'  => 'Download for Android (.apk)',
      'url'         => $releasesBase,
      'steps'       => [
         'Click the download button above on your Android phone.',
         'Download the latest .apk file from GitHub Releases.',
         'Open the downloaded .apk from your Notifications or Files app.',
         'If prompted, tap "Settings" and allow "Install from this source" for your browser or Files app.',
         'Tap "Install", then open Aban’s Saudi Odyssey from your home screen.'
      ]
   ],
   'ios' => [
      'group'       => 'phone',
      'title'       => 'iPhone / iPad (iOS)',
      'icon'        => 'fab fa-apple',
      'file_label'  => 'View iOS Release / Instructions',
      'url'         => $releasesBase,
      'steps'       => [
         'iOS requires apps to be installed via the App Store, TestFlight, or a signed build.',
         'If a TestFlight link is listed in the GitHub Release, install TestFlight from the App Store first and tap the invite link.',
         'If no iOS build is uploaded yet, you can still use the full live site in Safari and tap Share → "Add to Home Screen".'
      ]
   ],
];

$active = isset($platforms[$platform]) ? $platforms[$platform] : null;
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
      .dl-section { padding: 4rem 9%; min-height: 60vh; }
      .dl-heading { text-align: center; margin-bottom: 2.5rem; font-size: 3rem; color: #222; }
      .dl-sub { text-align: center; margin-bottom: 3rem; font-size: 1.6rem; color: #555; }
      .dl-tabs { display: flex; justify-content: center; gap: 1.2rem; margin-bottom: 3rem; flex-wrap: wrap; }
      .dl-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(24rem, 1fr)); gap: 2rem; }
      .dl-card { background: #fff; border: 1px solid #ddd; border-radius: .6rem; padding: 2.5rem; text-align: center; box-shadow: 0 .5rem 1rem rgba(0,0,0,.08); }
      .dl-card i { font-size: 4rem; color: #8e44ad; margin-bottom: 1.2rem; }
      .dl-card h3 { font-size: 2.2rem; color: #222; margin-bottom: 1rem; }
      .dl-detail { max-width: 72rem; margin: 0 auto; background: #fff; border: 1px solid #ddd; border-radius: .6rem; padding: 3rem; box-shadow: 0 .5rem 1rem rgba(0,0,0,.08); }
      .dl-detail h2 { font-size: 2.6rem; margin-bottom: 1rem; color: #222; }
      .dl-steps { margin: 2rem 0; padding-left: 2.2rem; font-size: 1.6rem; line-height: 1.8; color: #333; }
      .dl-steps li { margin-bottom: .8rem; }
      .dl-back { display: inline-block; margin-top: 1.5rem; font-size: 1.5rem; color: #8e44ad; }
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

   <?php if ($active): ?>
      <div class="dl-detail">
         <h2><i class="<?= htmlspecialchars($active['icon']) ?>"></i> <?= htmlspecialchars($active['title']) ?></h2>
         <p style="font-size:1.6rem; color:#555; margin-bottom:1.5rem;">
            Follow these steps to download and install <strong>Aban's Saudi Odyssey</strong> on <?= htmlspecialchars($active['title']) ?>.
         </p>
         <a href="<?= htmlspecialchars($active['url']) ?>" target="_blank" rel="noopener" class="btn">
            <i class="fas fa-download"></i> <?= htmlspecialchars($active['file_label']) ?>
         </a>
         <ol class="dl-steps">
            <?php foreach ($active['steps'] as $step): ?>
               <li><?= htmlspecialchars($step) ?></li>
            <?php endforeach; ?>
         </ol>
         <a class="dl-back" href="download.php?type=<?= htmlspecialchars($active['group']) ?>">
            <i class="fas fa-arrow-left"></i> Back to <?= htmlspecialchars(ucfirst($active['group'])) ?> options
         </a>
      </div>
   <?php else: ?>
      <p class="dl-sub">Choose your device type and platform to get the app and installation instructions.</p>

      <div class="dl-tabs">
         <a href="download.php?type=computer" class="btn"><i class="fas fa-desktop"></i> Computer</a>
         <a href="download.php?type=phone" class="btn"><i class="fas fa-mobile-alt"></i> Phone</a>
         <a href="download.php" class="btn">All Platforms</a>
      </div>

      <div class="dl-grid">
         <?php foreach ($platforms as $key => $info): ?>
            <?php if ($type === '' || $info['group'] === $type): ?>
               <div class="dl-card">
                  <i class="<?= htmlspecialchars($info['icon']) ?>"></i>
                  <h3><?= htmlspecialchars($info['title']) ?></h3>
                  <a href="download.php?platform=<?= htmlspecialchars($key) ?>" class="btn">Get <?= htmlspecialchars($info['title']) ?></a>
               </div>
            <?php endif; ?>
         <?php endforeach; ?>
      </div>
   <?php endif; ?>
</section>

<script src="js/script.js"></script>
</body>
</html>
