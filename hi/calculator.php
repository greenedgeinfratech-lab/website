<?php
require __DIR__ . '/../inc/config.php';
ge_lang('hi');
$page = [
    'title' => 'सोलर कैलकुलेटर: कितना सोलर, कितनी सब्सिडी, कितनी बचत | Greenedge Infratech',
    'description' => 'अपना बिजली बिल डालें और जानें आपके घर या बिज़नेस के लिए कितने kW का सोलर चाहिए, पीएम सूर्य घर सब्सिडी (यूपी में ₹1,08,000 तक), खर्च, EMI और हर महीने की बचत। बिल्कुल फ़्री।',
    'path' => '/hi/calculator',
    'nav' => 'calculator',
    'alt' => ['en' => '/calculator', 'hi' => '/hi/calculator'],
    'crumbs' => [['सोलर कैलकुलेटर', '/hi/calculator']],
    'scripts' => ['/assets/js/solar-config.js', '/assets/js/calculator.js'],
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'WebApplication', 'inLanguage' => 'hi-IN',
        'name' => 'Greenedge सोलर बचत कैलकुलेटर', 'url' => SITE_URL . '/hi/calculator',
        'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'],
        'provider' => ['@id' => SITE_URL . '/#business'],
    ]],
];
$states = ['Andhra Pradesh' => 'आंध्र प्रदेश', 'Assam' => 'असम', 'Bihar' => 'बिहार', 'Chhattisgarh' => 'छत्तीसगढ़', 'Delhi' => 'दिल्ली', 'Gujarat' => 'गुजरात',
    'Haryana' => 'हरियाणा', 'Himachal Pradesh' => 'हिमाचल प्रदेश', 'Jharkhand' => 'झारखंड', 'Jammu and Kashmir' => 'जम्मू और कश्मीर', 'Karnataka' => 'कर्नाटक',
    'Kerala' => 'केरल', 'Madhya Pradesh' => 'मध्य प्रदेश', 'Maharashtra' => 'महाराष्ट्र', 'Odisha' => 'ओडिशा', 'Punjab' => 'पंजाब', 'Rajasthan' => 'राजस्थान',
    'Tamil Nadu' => 'तमिलनाडु', 'Telangana' => 'तेलंगाना', 'Uttar Pradesh' => 'उत्तर प्रदेश', 'Uttarakhand' => 'उत्तराखंड', 'West Bengal' => 'पश्चिम बंगाल'];
include __DIR__ . '/../inc/header.php';
?>
<section class="bg-green-900 text-white">
  <div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl sm:text-4xl font-extrabold">सोलर बचत कैलकुलेटर</h1>
    <p class="mt-3 text-green-100 max-w-2xl text-lg">अपना महीने का बिजली बिल डालें और 1 मिनट में जानें: आपको कितने kW का सोलर चाहिए, कितनी सरकारी सब्सिडी मिलेगी, कुल खर्च, EMI और हर महीने कितनी बचत होगी। उत्तर प्रदेश में घरों को <strong class="text-white">₹1,08,000 तक</strong> सब्सिडी मिल सकती है।</p>
  </div>
</section>

<section class="container mx-auto px-4 py-10 grid lg:grid-cols-[minmax(0,420px)_1fr] gap-8 items-start">
  <form id="calc-form" class="card p-6 space-y-5 lg:sticky lg:top-24" novalidate>
    <label class="block"><span class="label">सोलर किसके लिए</span>
      <select name="category" class="input">
        <option value="residential">घर</option>
        <option value="society">हाउसिंग सोसाइटी / RWA (कॉमन एरिया)</option>
        <option value="commercial">दुकान / ऑफ़िस / स्कूल / अस्पताल</option>
        <option value="industrial">फ़ैक्ट्री / इंडस्ट्री</option>
      </select></label>
    <label class="block"><span class="label">राज्य</span>
      <select name="state" class="input">
        <option value="">राज्य चुनें</option>
        <?php foreach ($states as $v => $t): ?><option value="<?= e($v) ?>" <?= $v === 'Uttar Pradesh' ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
        <option value="Outside India">भारत से बाहर</option>
      </select>
      <span class="hint">उत्तर प्रदेश चुनने पर केंद्र के साथ यूपी सरकार की सब्सिडी भी जुड़ जाती है।</span></label>
    <label class="block hidden" id="houses-wrap"><span class="label">सोसाइटी में कुल घर / फ़्लैट</span>
      <input name="houses" type="number" min="2" max="5000" step="1" inputmode="numeric" class="input" placeholder="जैसे 120"></label>
    <fieldset>
      <legend class="label">मुझे पता है</legend>
      <div class="flex gap-2 mt-1">
        <label class="chip"><input type="radio" name="mode" value="bill" checked> महीने का बिल</label>
        <label class="chip"><input type="radio" name="mode" value="units"> महीने की यूनिट</label>
      </div>
    </fieldset>
    <label class="block"><span class="label" id="value-label">महीने का औसत बिजली बिल (₹)</span>
      <input name="value" type="number" min="1" step="any" inputmode="decimal" required class="input" placeholder="जैसे 3500"></label>
    <label class="block"><span class="label">प्रति यूनिट बिजली की दर (₹)</span>
      <input name="tariff" type="number" min="2" max="25" step="0.1" inputmode="decimal" class="input">
      <span class="hint">पता न हो तो जैसा भरा है वैसा ही छोड़ दें।</span></label>
    <label class="block"><span class="label">छाया-रहित छत (वर्ग फ़ुट) – ज़रूरी नहीं</span>
      <input name="roofArea" type="number" min="0" step="10" inputmode="numeric" class="input" placeholder="जैसे 400"></label>
    <input type="hidden" name="sizeOverride" value="">
    <button type="submit" class="btn-primary w-full text-base py-3" id="calc-btn">मेरी बचत देखें</button>
    <p id="calc-error" class="hidden text-sm rounded-md p-3 bg-red-50 text-red-800 border border-red-200" role="alert"></p>
  </form>

  <div>
    <div id="results" class="hidden scroll-mt-24 space-y-6" aria-live="polite">
      <div class="card p-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div>
            <p class="text-sm text-slate-500">आपके लिए सही सिस्टम</p>
            <p id="r-kw" class="text-4xl font-extrabold text-green-700">&ndash;</p>
            <p id="r-roof" class="text-sm text-slate-600"></p>
          </div>
          <div class="flex items-end gap-2">
            <label class="block"><span class="label">दूसरा साइज़ देखें (kW)</span>
              <input form="calc-form" id="size-input" type="number" min="1" step="0.5" class="input w-28"></label>
            <button form="calc-form" type="submit" id="resize-btn" class="btn-secondary">बदलें</button>
          </div>
        </div>
        <p id="r-notes" class="hidden mt-4 text-sm rounded-md p-3 bg-amber-50 text-amber-900 border border-amber-200"></p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div class="card p-5"><p class="text-sm text-slate-500">कितनी बिजली बनेगी</p><p id="r-gen" class="text-2xl font-bold">&ndash;</p><p id="r-gen-sub" class="text-sm text-slate-600"></p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">साल की अनुमानित बचत</p><p id="r-save" class="text-2xl font-bold text-green-700">&ndash;</p><p id="r-save-sub" class="text-sm text-slate-600"></p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">सिस्टम का अनुमानित खर्च</p><p id="r-cost" class="text-2xl font-bold">&ndash;</p><p class="text-sm text-slate-600">सब्सिडी से पहले, GST सहित (अनुमान)</p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">सरकारी सब्सिडी</p><p id="r-sub" class="text-2xl font-bold text-green-700">&ndash;</p><p id="r-sub-sub" class="text-sm text-slate-600"></p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">आपका असली खर्च</p><p id="r-net" class="text-2xl font-bold">&ndash;</p><p class="text-sm text-slate-600">खर्च में से सब्सिडी घटाकर (पात्र होने पर)</p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">पैसा कितने साल में वसूल</p><p id="r-payback" class="text-2xl font-bold">&ndash;</p><p class="text-sm text-slate-600">असली खर्च ÷ पहले साल की बचत</p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">25 साल में कुल बचत (अनुमान)</p><p id="r-life" class="text-2xl font-bold">&ndash;</p><p class="text-sm text-slate-600">बिजली के रेट हर साल 3% बढ़ने के हिसाब से</p></div>
        <div class="card p-5 sm:col-span-2 bg-yellow-50 border-yellow-200"><p class="text-sm text-slate-500">लोन / EMI</p><p id="r-emi" class="text-2xl font-bold">&ndash;</p><p id="r-emi-sub" class="text-sm text-slate-600"></p></div>
        <div class="card p-5"><p class="text-sm text-slate-500">पर्यावरण को फ़ायदा</p><p id="r-co2" class="text-2xl font-bold">&ndash;</p><p class="text-sm text-slate-600">कम कार्बन उत्सर्जन</p></div>
      </div>
      <p id="r-selfuse" class="text-sm text-slate-600"></p>

      <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 text-sm text-slate-600">
        <strong class="text-slate-800">ये अनुमान हैं, गारंटी नहीं।</strong> असली बिजली उत्पादन छत की दिशा, छाया, धूल और मौसम पर निर्भर है। सब्सिडी की पात्रता और भुगतान सरकार (नेशनल पोर्टल, DISCOM और UPNEDA) तय करती है। सही कीमत साइट सर्वे के बाद तय होती है।
      </div>

      <div class="card p-5 flex flex-wrap items-center justify-between gap-3 bg-green-50">
        <p class="font-semibold text-slate-800">अगला कदम: फ़्री साइट सर्वे से सही साइज़ और कीमत पक्की करें।</p>
        <div class="flex flex-wrap gap-2">
          <a href="/hi/#survey" class="btn-primary" data-track="cta_site_survey">फ़्री साइट सर्वे बुक करें</a>
          <a href="tel:<?= BIZ_PHONE ?>" class="btn-secondary" data-track="phone_click">एक्सपर्ट से बात करें</a>
          <a href="<?= e(wa_link('नमस्ते Greenedge, मैंने आपका सोलर कैलकुलेटर देखा, मुझे कोटेशन चाहिए।')) ?>" target="_blank" rel="noopener" class="btn-whatsapp" data-track="whatsapp_click">व्हाट्सऐप करें</a>
        </div>
      </div>
    </div>

    <div id="calc-gate" class="hidden scroll-mt-24">
      <p class="rounded-lg bg-green-50 border border-green-200 p-4 text-green-900 mb-4"><strong>आपका सोलर अनुमान तैयार है।</strong> देखने के लिए अपना नाम और मोबाइल नंबर डालें। हमारे सोलर एक्सपर्ट आपके सवालों के जवाब देने के लिए कॉल भी करेंगे।</p>
      <?php $lf = ['type' => 'calculator', 'heading' => 'अपनी सोलर बचत देखें', 'sub' => 'भेजते ही आपका सिस्टम साइज़, बचत, सब्सिडी और EMI यहीं दिख जाएगा।', 'button' => 'मेरी बचत दिखाएँ', 'email_label' => 'ईमेल (रिपोर्ट पाने के लिए, ज़रूरी नहीं)', 'hide_type' => true]; include __DIR__ . '/../inc/lead-form.php'; ?>
    </div>

    <div id="results-empty" class="card p-8 text-slate-600">
      <h2 class="text-xl font-bold text-slate-900">आपको क्या पता चलेगा</h2>
      <ul class="mt-3 space-y-2 list-disc pl-5">
        <li>आपके लिए कितने kW का सिस्टम सही है और कितनी छत चाहिए</li>
        <li>हर महीने कितनी बिजली बनेगी और नया बिल कितना आएगा</li>
        <li>पीएम सूर्य घर में केंद्र और यूपी सरकार की सब्सिडी</li>
        <li>लोन लेने पर महीने की EMI</li>
        <li>कुल खर्च, पैसा कितने साल में वसूल और 25 साल की बचत</li>
      </ul>
      <p class="mt-4 text-sm"><a class="underline" href="/calculator" lang="en">Calculator in English</a></p>
    </div>
  </div>
</section>
<script>window.SOLAR_OVERRIDES = <?= json_encode(ge_load_json('calculator', new stdClass()), JSON_UNESCAPED_SLASHES) ?>;</script>
<?php include __DIR__ . '/../inc/footer.php'; ?>
