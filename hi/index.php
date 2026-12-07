<?php
require __DIR__ . '/../inc/config.php';
ge_lang('hi');
require __DIR__ . '/../inc/ui.php';
$page = [
    'title' => 'घर की छत पर सोलर लगवाएँ – पीएम सूर्य घर सब्सिडी ₹1,08,000 तक | Greenedge Infratech, अलीगढ़',
    'description' => 'अलीगढ़ और पूरे उत्तर प्रदेश में घर, दुकान, फ़ैक्ट्री के लिए रूफ़टॉप सोलर। पीएम सूर्य घर रजिस्टर्ड वेंडर – सब्सिडी के कागज़, नेट मीटर और इंस्टॉलेशन सब हम करेंगे। फ़्री साइट सर्वे।',
    'path' => '/hi/',
    'nav' => 'home',
    'alt' => ['en' => '/', 'hi' => '/hi/'],
    'preload' => '/assets/hero-solar.jpg',
];
include __DIR__ . '/../inc/header.php';
?>
<section class="relative bg-slate-900 text-white overflow-hidden">
  <img src="/assets/hero-solar.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30" fetchpriority="high" width="1600" height="900">
  <div class="absolute inset-0 bg-gradient-to-r from-green-950/95 via-green-900/85 to-slate-900/60"></div>
  <div class="relative container mx-auto px-4 py-14 lg:py-20 grid lg:grid-cols-[1.25fr_1fr] gap-10 items-center">
    <div>
      <p class="inline-flex flex-wrap gap-2 mb-5"><span class="rounded-full bg-white/15 px-4 py-1 text-sm font-medium"><?= BIZ_SINCE ?> से सोलर के काम में</span><span class="rounded-full bg-yellow-400 text-green-950 px-4 py-1 text-sm font-semibold">पीएम सूर्य घर रजिस्टर्ड वेंडर, उत्तर प्रदेश</span></p>
      <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">बिजली का बिल 70–80% तक कम करें, छत पर सोलर लगवाएँ</h1>
      <p class="mt-5 text-lg text-green-50 max-w-xl">उत्तर प्रदेश में घर पर सोलर लगवाने पर <strong class="text-white">₹1,08,000 तक की सरकारी सब्सिडी</strong> मिल सकती है (₹78,000 केंद्र + ₹30,000 यूपी सरकार)। पोर्टल पर आवेदन, कागज़ात, नेट मीटर और इंस्टॉलेशन – सब Greenedge करेगा।</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="/hi/calculator" class="btn-accent text-base" data-track="cta_calculator">अपनी बचत देखें</a>
        <a href="#survey" class="btn-outline-light text-base" data-track="cta_site_survey">फ़्री साइट सर्वे बुक करें</a>
      </div>
      <ul class="mt-8 grid grid-cols-3 gap-3 max-w-lg text-center">
        <li class="rounded-lg bg-white/10 p-3"><span class="block text-xl sm:text-2xl font-bold"><?= BIZ_INSTALLS ?></span><span class="text-xs text-green-100">सोलर इंस्टॉलेशन</span></li>
        <li class="rounded-lg bg-white/10 p-3"><span class="block text-xl sm:text-2xl font-bold">70–80%</span><span class="text-xs text-green-100">तक बिल में बचत*</span></li>
        <li class="rounded-lg bg-white/10 p-3"><span class="block text-xl sm:text-2xl font-bold">₹1.08 लाख</span><span class="text-xs text-green-100">तक सब्सिडी (यूपी)</span></li>
      </ul>
      <p class="mt-3 text-xs text-green-100/80">*बचत आपकी खपत, छत, सिस्टम साइज़ और बिजली दर पर निर्भर है। अपने लिए अनुमान कैलकुलेटर से देखें।</p>
    </div>
    <form action="/hi/calculator" method="get" class="card p-6 text-slate-800">
      <h2 class="text-xl font-bold">1 मिनट में अपनी बचत जानें</h2>
      <p class="text-sm text-slate-600 mt-1">महीने का बिजली बिल डालें – साइज़, सब्सिडी, खर्च और EMI तुरंत देखें।</p>
      <label class="block mt-4"><span class="label">सोलर किसके लिए</span>
        <select name="cat" class="input">
          <option value="residential">घर</option>
          <option value="society">हाउसिंग सोसाइटी / RWA</option>
          <option value="commercial">दुकान / ऑफ़िस / स्कूल / अस्पताल</option>
          <option value="industrial">फ़ैक्ट्री / इंडस्ट्री</option>
        </select></label>
      <label class="block mt-3"><span class="label">महीने का बिजली बिल (₹)</span>
        <input name="bill" type="number" min="300" step="100" inputmode="numeric" required class="input" placeholder="जैसे 3500"></label>
      <button class="btn-primary w-full mt-4" data-track="calculator_start_home">मेरी बचत देखें</button>
      <p class="text-xs text-slate-500 mt-3">बिल्कुल फ़्री। कोई बाध्यता नहीं।</p>
    </form>
  </div>
</section>

<?php ui_trust(); ?>

<section class="container mx-auto px-4 py-16 grid lg:grid-cols-2 gap-10 items-center">
  <div>
    <p class="eyebrow">सरकारी सब्सिडी</p>
    <h2 class="section-title mt-1">पीएम सूर्य घर: मुफ़्त बिजली योजना में कितनी सब्सिडी?</h2>
    <p class="mt-3 text-slate-700">घरेलू बिजली कनेक्शन वाले परिवारों को छत पर सोलर लगवाने पर सब्सिडी सीधे बैंक खाते में आती है। यूपी में केंद्र सरकार के साथ राज्य सरकार (UPNEDA) भी सब्सिडी देती है।</p>
    <div class="overflow-x-auto mt-6">
      <table class="w-full text-sm bg-white rounded-lg overflow-hidden border border-slate-200">
        <thead class="bg-green-700 text-white"><tr><th class="p-3 text-left">सिस्टम</th><th class="p-3 text-right">केंद्र सरकार</th><th class="p-3 text-right">यूपी सरकार</th><th class="p-3 text-right">कुल</th></tr></thead>
        <tbody class="divide-y">
          <tr><td class="p-3">1 kW</td><td class="p-3 text-right">₹30,000</td><td class="p-3 text-right">₹15,000</td><td class="p-3 text-right font-bold">₹45,000</td></tr>
          <tr><td class="p-3">2 kW</td><td class="p-3 text-right">₹60,000</td><td class="p-3 text-right">₹30,000</td><td class="p-3 text-right font-bold">₹90,000</td></tr>
          <tr><td class="p-3">3 kW या ज़्यादा</td><td class="p-3 text-right">₹78,000</td><td class="p-3 text-right">₹30,000</td><td class="p-3 text-right font-bold">₹1,08,000</td></tr>
        </tbody>
      </table>
    </div>
    <p class="text-xs text-slate-500 mt-3">सब्सिडी सरकार देती है, Greenedge नहीं। पात्रता और भुगतान नेशनल पोर्टल, DISCOM और UPNEDA तय करते हैं। नवंबर 2026 तक की जानकारी।</p>
    <div class="mt-6 flex flex-wrap gap-3"><a href="/hi/pm-surya-ghar" class="btn-primary">आवेदन कैसे करें</a><a href="/hi/calculator" class="btn-secondary">अपनी सब्सिडी देखें</a></div>
  </div>
  <img src="/assets/installation-team.jpg" alt="Greenedge की टीम छत पर सोलर पैनल लगाते हुए" loading="lazy" width="800" height="600" class="rounded-xl shadow-lg w-full object-cover">
</section>

<section class="bg-slate-50">
  <div class="container mx-auto px-4 py-16">
    <?php ui_heading('किसके लिए सोलर?', 'हर सिस्टम आपके बिजली बिल, छत और लोड देखकर बनाया जाता है – कोई तय पैकेज नहीं।', 'हमारी सेवाएँ'); ?>
    <?php ui_cards([
        ['घर और पीएम सूर्य घर', 'ऑन-ग्रिड, हाइब्रिड (बैटरी वाला) और ऑफ़-ग्रिड सिस्टम। सब्सिडी का पूरा काम हम करते हैं।', '/hi/pm-surya-ghar', 'सब्सिडी की जानकारी'],
        ['दुकान, ऑफ़िस, स्कूल, अस्पताल', 'दिन में बिजली ज़्यादा लगती है, इसलिए सोलर से पैसा जल्दी वसूल होता है।', '/hi/calculator?cat=commercial', 'बचत देखें'],
        ['फ़ैक्ट्री और इंडस्ट्री', 'छत या ज़मीन पर बड़े सोलर प्लांट। बिना निवेश वाला RESCO मॉडल भी उपलब्ध।', '/hi/calculator?cat=industrial', 'बचत देखें'],
        ['हाउसिंग सोसाइटी / RWA', 'लिफ़्ट, पंप, कॉमन लाइट और EV चार्जिंग के लिए सोलर – ₹18,000 प्रति kW सब्सिडी।', '/hi/calculator?cat=society', 'बचत देखें'],
        ['खेती और सोलर पंप', 'सिंचाई के लिए सोलर पंप और पीएम-कुसुम योजना की जानकारी।', '/solar-pumps-kusum', 'और जानें'],
        ['मेंटेनेंस और AMC', 'किसी भी सोलर प्लांट की सफ़ाई, जाँच और मरम्मत।', '/solar-maintenance', 'और जानें'],
    ]); ?>
  </div>
</section>

<section class="container mx-auto px-4 py-16">
  <?php ui_heading('Greenedge के साथ सोलर कैसे लगता है', '3 kW घर हो या 1 MW फ़ैक्ट्री – काम का तरीक़ा एक जैसा, साफ़ और भरोसेमंद।', 'प्रक्रिया'); ?>
  <?php ui_steps([
      ['फ़्री सलाह', 'कॉल या व्हाट्सऐप पर अपना बिजली बिल भेजें। हम साइज़ और बजट बताएँगे।'],
      ['साइट सर्वे', 'हमारे इंजीनियर छत, छाया, वायरिंग और लोड की जाँच करके डिज़ाइन बनाते हैं।'],
      ['साफ़ कोटेशन', 'पैनल, इन्वर्टर, स्ट्रक्चर, वायर, वारंटी – सब कुछ लिखित में।'],
      ['पोर्टल और मंज़ूरी', 'पीएम सूर्य घर पोर्टल पर आवेदन, DISCOM की मंज़ूरी और नेट मीटर – सब हम करते हैं।'],
      ['इंस्टॉलेशन', 'हमारी ट्रेंड टीम सुरक्षा के साथ सिस्टम लगाती है और चालू करती है।'],
      ['सब्सिडी और सर्विस', 'सब्सिडी आने तक साथ, और उसके बाद भी सफ़ाई व मेंटेनेंस की सुविधा।'],
  ]); ?>
</section>

<?php ui_projects(6); ?>

<section id="survey" class="bg-green-50 scroll-mt-24">
  <div class="container mx-auto px-4 py-16 grid lg:grid-cols-[1fr_1.2fr] gap-10 items-start">
    <div>
      <h2 class="section-title">फ़्री साइट सर्वे बुक करें</h2>
      <p class="mt-3 text-slate-700">अपनी सुविधा की तारीख़ और समय चुनें। हमारे इंजीनियर आपके घर आकर छत देखेंगे और सही साइज़, कीमत और सब्सिडी बताएँगे। कोई चार्ज नहीं, कोई बाध्यता नहीं।</p>
      <ul class="mt-6 space-y-3 tick-list text-slate-700">
        <li>उत्तर प्रदेश में पीएम सूर्य घर का रजिस्टर्ड वेंडर</li>
        <li>पोर्टल, DISCOM, नेट मीटर – सारा कागज़ी काम हमारा</li>
        <li>हर बात लिखित कोटेशन में – कोई छिपा खर्च नहीं</li>
        <li>लगाने के बाद भी सर्विस और मेंटेनेंस</li>
      </ul>
      <p class="mt-6 text-sm text-slate-600">अभी बात करनी है? कॉल करें <a class="font-semibold text-green-800 underline" href="tel:<?= BIZ_PHONE ?>" data-track="phone_click"><?= BIZ_PHONE_DISPLAY ?></a></p>
    </div>
    <?php $lf = ['type' => 'site-survey', 'category' => 'pm-surya-ghar', 'heading' => 'साइट सर्वे के लिए जानकारी दें', 'button' => 'फ़्री सर्वे बुक करें', 'hide_type' => true]; include __DIR__ . '/../inc/lead-form.php'; ?>
  </div>
</section>

<?php ui_faqs([
    ['घर पर सोलर लगवाने में कितना खर्च आता है?', 'घर के ऑन-ग्रिड सिस्टम का खर्च लगभग ₹55,000 से ₹65,000 प्रति kW (सब्सिडी से पहले) आता है – पैनल, इन्वर्टर और स्ट्रक्चर के हिसाब से। यूपी में 3 kW सिस्टम पर ₹1,08,000 तक सब्सिडी मिलने से आपका असली खर्च काफ़ी कम हो जाता है। अपने लिए अनुमान <a href="/hi/calculator">कैलकुलेटर</a> से देखें।'],
    ['मुझे कितने kW का सोलर चाहिए?', '1 kW सोलर से रोज़ लगभग 4–5 यूनिट, यानी महीने में 120–150 यूनिट बिजली बनती है। अगर आपकी खपत महीने में 300–400 यूनिट है, तो लगभग 3 kW सही रहेगा। हर kW के लिए लगभग 100 वर्ग फ़ुट छाया-रहित छत चाहिए।'],
    ['सब्सिडी कब और कैसे मिलती है?', 'सोलर लगने, नेट मीटर लगने और पोर्टल पर कमीशनिंग के बाद सब्सिडी सीधे आपके बैंक खाते में आती है। केंद्र की सब्सिडी आमतौर पर कुछ हफ़्तों में आती है; यूपी की सब्सिडी UPNEDA के ज़रिए आती है।'],
    ['क्या लोन मिल सकता है?', 'हाँ। सरकारी बैंक पीएम सूर्य घर में बिना गारंटी के सस्ता सोलर लोन देते हैं। ब्याज दर और शर्तें बैंक से पक्की करें। कैलकुलेटर में अनुमानित EMI दिखती है।'],
    ['बिजली कटने पर सोलर चलेगा?', 'साधारण ऑन-ग्रिड सिस्टम सुरक्षा के लिए बिजली कटने पर बंद हो जाता है। अगर बैकअप चाहिए, तो बैटरी वाला हाइब्रिड सिस्टम लें – सब्सिडी के नियम हम समझा देंगे।'],
], 'अक्सर पूछे जाने वाले सवाल'); ?>
<?php include __DIR__ . '/../inc/footer.php'; ?>
