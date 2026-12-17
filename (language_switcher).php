<style>
   .odyssey-lang-box {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      margin-left: 1.8rem;
      position: relative;
   }

   .odyssey-lang-box i.fa-globe {
      font-size: 1.6rem;
      color: #8e44ad;
   }

   #odysseyLangSelect {
      appearance: none;
      -webkit-appearance: none;
      background: #fff url("data:image/svg+xml;utf8,<svg fill='%23222222' height='16' viewBox='0 0 24 24' width='16' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>") no-repeat right .8rem center;
      color: #222;
      border: .15rem solid #222;
      padding: .55rem 2.8rem .55rem 1rem;
      font-family: 'Poppins', sans-serif;
      font-size: 1.4rem;
      font-weight: 500;
      cursor: pointer;
      transition: .2s linear;
   }

   #odysseyLangSelect:hover,
   #odysseyLangSelect:focus {
      border-color: #8e44ad;
      outline: none;
   }

   .goog-te-banner-frame.skiptranslate,
   iframe.VIpgJd-ZVi9od-ORHb-OEVmcd,
   body > .skiptranslate {
      display: none !important;
   }

   body {
      top: 0 !important;
   }

   #google_translate_element {
      display: none !important;
   }
</style>

<div class="odyssey-lang-box notranslate" translate="no">
   <i class="fas fa-globe" aria-hidden="true"></i>
   <select id="odysseyLangSelect" aria-label="Select website language">
      <option value="en">English</option>
      <option value="ar">العربية (Arabic)</option>
      <option value="fr">Français (French)</option>
      <option value="de">Deutsch (German)</option>
      <option value="hi">हिन्दी (Hindi)</option>
      <option value="ta">தமிழ் (Tamil)</option>
      <option value="te">తెలుగు (Telugu)</option>
      <option value="ml">മലയാളം (Malayalam)</option>
      <option value="kn">ಕನ್ನಡ (Kannada)</option>
      <option value="ur">اردو (Urdu)</option>
      <option value="th">ไทย (Thai)</option>
      <option value="ms">Bahasa Melayu (Malay)</option>
      <option value="zh-CN">中文 (Chinese)</option>
      <option value="ja">日本語 (Japanese)</option>
      <option value="ko">한국어 (Korean)</option>
      <option value="es">Español (Spanish)</option>
   </select>
</div>

<div id="google_translate_element"></div>

<script>
   function googleTranslateElementInit() {
      new google.translate.TranslateElement({
         pageLanguage: 'en',
         includedLanguages: 'en,ar,fr,de,hi,ta,te,ml,kn,ur,th,ms,zh-CN,ja,ko,es',
         autoDisplay: false
      }, 'google_translate_element');
   }

   (function () {
      const select = document.getElementById('odysseyLangSelect');
      const rtlLangs = ['ar', 'ur'];

      function getSavedLang() {
         const match = document.cookie.match(/(?:^|;\s*)googtrans=\/en\/([^;]+)/);
         if (match && match[1]) return decodeURIComponent(match[1]);
         return localStorage.getItem('odyssey_lang') || 'en';
      }

      function applyDirection(lang) {
         if (rtlLangs.includes(lang)) {
            document.documentElement.setAttribute('dir', 'rtl');
            document.documentElement.setAttribute('lang', lang);
         } else {
            document.documentElement.setAttribute('dir', 'ltr');
            document.documentElement.setAttribute('lang', lang);
         }
      }

      function setTranslateCookie(lang) {
         const cookieVal = lang === 'en' ? '/en/en' : `/en/${lang}`;
         document.cookie = `googtrans=${cookieVal}; path=/`;
         document.cookie = `googtrans=${cookieVal}; path=/; domain=${window.location.hostname}`;
         localStorage.setItem('odyssey_lang', lang);
      }

      function triggerGoogleTranslate(lang) {
         const combo = document.querySelector('.goog-te-combo');
         if (combo) {
            combo.value = lang === 'en' ? '' : lang;
            combo.dispatchEvent(new Event('change'));
            return true;
         }
         return false;
      }

      const initialLang = getSavedLang();
      select.value = initialLang;
      applyDirection(initialLang);

      select.addEventListener('change', function () {
         const chosen = this.value;
         setTranslateCookie(chosen);
         applyDirection(chosen);

         if (chosen === 'en') {
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            localStorage.setItem('odyssey_lang', 'en');
            window.location.reload();
            return;
         }

         if (!triggerGoogleTranslate(chosen)) {
            window.location.reload();
         }
      });

      let attempts = 0;
      const syncTimer = setInterval(() => {
         attempts++;
         const combo = document.querySelector('.goog-te-combo');
         if (combo) {
            const current = getSavedLang();
            if (current !== 'en' && combo.value !== current) {
               triggerGoogleTranslate(current);
            }
            clearInterval(syncTimer);
         }
         if (attempts > 30) clearInterval(syncTimer);
      }, 200);
   })();
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>