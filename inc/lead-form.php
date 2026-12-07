<?php
/**
 * Reusable enquiry form. Optional before including:
 * $lf = ['type'=>'quotation', 'category'=>'residential', 'heading'=>'...', 'sub'=>'...', 'message'=>true,
 *        'button'=>'...', 'business'=>true (asks organisation + monthly bill), 'partner'=>true (partner application)]
 * The form follows the page language (ge_lang()). A free site survey asks for a preferred date and time slot.
 */
require_once __DIR__ . '/config.php';
$lf = $lf ?? [];
$lfType = $lf['type'] ?? 'contact';
$lfCat  = $lf['category'] ?? 'residential';
$lfId   = $lf['id'] ?? 'lead-form';
$lfPartner = !empty($lf['partner']);
$lfHi = ge_lang() === 'hi';
$lfCats = $lfHi ? [
    'residential'     => 'घर (रेज़िडेंशियल)',
    'pm-surya-ghar'   => 'घर – पीएम सूर्य घर सब्सिडी के साथ',
    'housing-society' => 'हाउसिंग सोसाइटी / RWA',
    'commercial'      => 'दुकान / ऑफ़िस / स्कूल / अस्पताल',
    'industrial'      => 'फ़ैक्ट्री / इंडस्ट्री',
    'government'      => 'सरकारी विभाग / PSU',
    'agriculture'     => 'खेती / सोलर पंप / पीएम-कुसुम',
    'other'           => 'अन्य',
] : [
    'residential'     => 'Home (residential)',
    'pm-surya-ghar'   => 'Home with PM Surya Ghar subsidy',
    'housing-society' => 'Housing society / RWA',
    'commercial'      => 'Commercial / institution',
    'industrial'      => 'Industrial / factory',
    'government'      => 'Government / PSU / public body',
    'agriculture'     => 'Farm / solar pump / PM-KUSUM',
    'other'           => 'Other',
];
$lfSlots = $lfHi
    ? ['morning' => 'सुबह (9 से 12 बजे)', 'afternoon' => 'दोपहर (12 से 3 बजे)', 'evening' => 'शाम (3 से 6 बजे)']
    : ['morning' => 'Morning (9 am – 12 noon)', 'afternoon' => 'Afternoon (12 – 3 pm)', 'evening' => 'Evening (3 – 6 pm)'];
$lfSurveyAlways = $lfType === 'site-survey' && !empty($lf['hide_type']);
?>
<form id="<?= e($lfId) ?>" class="lead-form card p-6 sm:p-8 space-y-4" novalidate>
  <div>
    <h2 class="text-2xl font-bold text-slate-900"><?= e($lf['heading'] ?? tr('Get your free solar consultation', 'फ़्री सोलर सलाह पाएँ')) ?></h2>
    <p class="text-slate-600 mt-1 text-sm"><?= e($lf['sub'] ?? tr('Share your details and a Greenedge solar expert will call you within one working day.', 'अपनी जानकारी दें, Greenedge के सोलर एक्सपर्ट एक कार्य-दिवस के अंदर आपको कॉल करेंगे।')) ?></p>
  </div>
  <div class="grid sm:grid-cols-2 gap-4">
    <label class="block"><span class="label"><?= tr('Full name', 'आपका नाम') ?> *</span>
      <input name="name" type="text" autocomplete="name" required maxlength="80" class="input" placeholder="<?= tr('Your name', 'नाम लिखें') ?>"></label>
    <label class="block"><span class="label"><?= tr('Mobile number', 'मोबाइल नंबर') ?> *</span>
      <input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" required maxlength="14" pattern="[0-9+\s-]{10,14}" class="input" placeholder="<?= tr('10-digit mobile', '10 अंकों का मोबाइल') ?>"></label>
    <label class="block"><span class="label"><?= tr('City &amp; state', 'शहर / ज़िला') ?> *</span>
      <input name="city" type="text" autocomplete="address-level2" required maxlength="80" class="input" placeholder="<?= tr('e.g. Jaipur, Rajasthan', 'जैसे अलीगढ़') ?>"></label>
    <?php if ($lfPartner): ?>
    <input type="hidden" name="category" value="other">
    <label class="block"><span class="label">I want to join as *</span>
      <select name="partner_type" class="input" required>
        <?php foreach (['Channel partner / dealer', 'Installer / EPC sub-contractor', 'Referral partner (architect, electrician, consultant)', 'Investor / RESCO finance partner', 'Supplier / manufacturer', 'Other'] as $o): ?><option><?= e($o) ?></option><?php endforeach; ?>
      </select></label>
    <label class="block"><span class="label">Firm / business name</span>
      <input name="company" type="text" autocomplete="organization" maxlength="120" class="input" placeholder="Optional"></label>
    <?php else: ?>
    <label class="block"><span class="label"><?= tr('I am enquiring for', 'सोलर किसके लिए') ?></span>
      <select name="category" class="input">
        <?php foreach ($lfCats as $v => $t): ?><option value="<?= $v ?>" <?= $lfCat === $v ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
      </select></label>
    <?php if (!empty($lf['business'])): ?>
    <label class="block"><span class="label"><?= tr('Organisation name', 'संस्था / कंपनी का नाम') ?></span>
      <input name="company" type="text" autocomplete="organization" maxlength="120" class="input" placeholder="<?= tr('Company, school, society…', 'कंपनी, स्कूल, सोसाइटी…') ?>"></label>
    <?php endif; ?>
    <?php endif; ?>
    <label class="block <?= ($lfPartner || !empty($lf['business'])) ? '' : 'sm:col-span-2' ?>"><span class="label"><?= e($lf['email_label'] ?? tr('Email (optional)', 'ईमेल (ज़रूरी नहीं)')) ?></span>
      <input name="email" type="email" autocomplete="email" maxlength="120" class="input" placeholder="you@example.com"></label>
    <?php if (!empty($lf['message']) || $lfPartner): ?>
    <label class="block sm:col-span-2"><span class="label"><?= $lfPartner ? 'Tell us about your experience (optional)' : tr('Your requirement (optional)', 'आपकी ज़रूरत (ज़रूरी नहीं)') ?></span>
      <textarea name="message" rows="3" maxlength="1500" class="input h-auto py-2" placeholder="<?= $lfPartner ? 'Years in business, area you cover, team size, projects done' : tr('Monthly bill, roof type, sanctioned load, anything we should know', 'महीने का बिल, छत कैसी है, स्वीकृत लोड, कोई और बात') ?>"></textarea></label>
    <?php endif; ?>
  </div>
  <?php if (!empty($lf['hide_type']) || $lfPartner): ?>
  <input type="hidden" name="enquiry_type" value="<?= $lfPartner ? 'partner' : e($lfType) ?>">
  <?php else: ?>
  <fieldset>
    <legend class="label"><?= tr('I would like', 'मुझे चाहिए') ?></legend>
    <div class="flex flex-wrap gap-2 mt-1">
      <?php foreach (['site-survey' => tr('Free site survey', 'फ़्री साइट सर्वे'), 'quotation' => tr('Solar quotation / proposal', 'सोलर कोटेशन'), 'callback' => tr('Call from a solar expert', 'एक्सपर्ट से कॉल')] as $v => $t): ?>
      <label class="chip"><input type="radio" name="enquiry_type" value="<?= $v ?>" <?= ($lfType === $v || ($lfType === 'calculator' && $v === 'quotation') || ($lfType === 'contact' && $v === 'callback')) ? 'checked' : '' ?>> <?= $t ?></label>
      <?php endforeach; ?>
    </div>
  </fieldset>
  <?php endif; ?>
  <?php if (!$lfPartner): ?>
  <div class="survey-when grid sm:grid-cols-2 gap-4 rounded-lg bg-green-50 border border-green-200 p-4 <?= ($lfType === 'site-survey' || $lfSurveyAlways) ? '' : 'hidden' ?>" <?= $lfSurveyAlways ? 'data-always="1"' : '' ?>>
    <p class="sm:col-span-2 text-sm font-semibold text-green-900"><?= tr('When should our engineer visit? (optional)', 'हमारे इंजीनियर कब आएँ? (ज़रूरी नहीं)') ?></p>
    <label class="block"><span class="label"><?= tr('Preferred date', 'तारीख़') ?></span>
      <input name="survey_date" type="date" class="input" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" max="<?= date('Y-m-d', strtotime('+60 days')) ?>"></label>
    <label class="block"><span class="label"><?= tr('Preferred time', 'समय') ?></span>
      <select name="survey_slot" class="input">
        <option value=""><?= tr('Any time', 'कभी भी') ?></option>
        <?php foreach ($lfSlots as $v => $t): ?><option value="<?= $v ?>"><?= e($t) ?></option><?php endforeach; ?>
      </select></label>
    <p class="sm:col-span-2 hint !mt-0"><?= tr('We will call to confirm the visit. Surveys are free, Monday to Saturday.', 'विज़िट पक्की करने के लिए हम कॉल करेंगे। सर्वे फ़्री है, सोमवार से शनिवार।') ?></p>
  </div>
  <?php endif; ?>
  <label class="flex items-start gap-2 text-sm text-slate-600">
    <input type="checkbox" name="consent" value="1" required class="mt-1 w-4 h-4 accent-green-700">
    <span><?= tr('I agree that Greenedge Infratech may call, WhatsApp or email me about my enquiry. See our <a href="/privacy_policy" class="underline">privacy policy</a>.', 'मैं सहमत हूँ कि Greenedge Infratech मेरी पूछताछ के बारे में मुझे कॉल, व्हाट्सऐप या ईमेल कर सकता है। <a href="/privacy_policy" class="underline">प्राइवेसी पॉलिसी</a> देखें।') ?></span>
  </label>
  <div class="hidden" aria-hidden="true"><label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
  <input type="hidden" name="calc_summary" value="">
  <input type="hidden" name="ts" value="">
  <input type="hidden" name="lang" value="<?= $lfHi ? 'hi' : 'en' ?>">
  <input type="hidden" name="source_type" value="<?= e($lfType) ?>">
  <button type="submit" class="btn-primary w-full text-base py-3"><?= e($lf['button'] ?? tr('Request My Free Consultation', 'फ़्री सलाह के लिए भेजें')) ?></button>
  <p class="form-status hidden text-sm rounded-md p-3" role="status" aria-live="polite"></p>
  <p class="text-xs text-slate-500"><?= tr('Prefer to talk now? Call', 'अभी बात करनी है? कॉल करें') ?> <a href="tel:<?= BIZ_PHONE ?>" class="underline" data-track="phone_click"><?= BIZ_PHONE_DISPLAY ?></a> <?= tr('or', 'या') ?> <a href="<?= e(wa_link(tr('Hello Greenedge, I have a solar enquiry.', 'नमस्ते Greenedge, मुझे सोलर के बारे में जानकारी चाहिए।'))) ?>" target="_blank" rel="noopener" class="underline" data-track="whatsapp_click"><?= tr('WhatsApp us', 'व्हाट्सऐप करें') ?></a>.</p>
</form>
