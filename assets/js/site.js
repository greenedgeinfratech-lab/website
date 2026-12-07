/* Greenedge Infratech - shared site behaviour */
(function () {
  'use strict';

  function track(name, params) {
    try {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push(Object.assign({ event: name }, params || {}));
      if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
      if (name === 'generate_lead' && typeof window.fbq === 'function') window.fbq('track', 'Lead', { content_category: (params || {}).category || '' });
      // Google Ads conversion (label set in /manage/ > Business details)
      if (name === 'generate_lead' && window.GE_ADS_CONVERSION && typeof window.gtag === 'function') window.gtag('event', 'conversion', { send_to: window.GE_ADS_CONVERSION });
    } catch (e) { /* ignore */ }
  }
  window.geTrack = window.geTrack || track;

  // Remember campaign parameters for the whole visit
  try {
    var qs = new URLSearchParams(location.search);
    ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid'].forEach(function (k) {
      if (qs.get(k)) sessionStorage.setItem('ge_' + k, qs.get(k).slice(0, 200));
    });
    if (!sessionStorage.getItem('ge_referrer') && document.referrer && document.referrer.indexOf(location.host) === -1) {
      sessionStorage.setItem('ge_referrer', document.referrer.slice(0, 300));
    }
  } catch (e) { /* storage may be blocked */ }

  var HI = (document.documentElement.lang || '').indexOf('hi') === 0;
  var MSG = HI ? {
    name: 'कृपया अपना नाम लिखें।', phone: 'कृपया 10 अंकों का सही मोबाइल नंबर लिखें।', city: 'कृपया अपना शहर या ज़िला लिखें।',
    consent: 'कृपया सहमति वाले बॉक्स पर टिक करें ताकि हम आपसे संपर्क कर सकें।', sending: 'भेजा जा रहा है…',
    fail: 'माफ़ कीजिए, यह नहीं भेजा जा सका। कृपया +91 98370 67681 पर कॉल करें।', network: 'नेटवर्क की समस्या। दोबारा कोशिश करें, या +91 98370 67681 पर कॉल / व्हाट्सऐप करें।'
  } : {
    name: 'Please enter your name.', phone: 'Please enter a valid 10-digit mobile number.', city: 'Please enter your city or locality.',
    consent: 'Please tick the consent box so we can contact you.', sending: 'Sending…',
    fail: 'Sorry, that did not go through. Please call us on +91 98370 67681.', network: 'Network problem. Please try again, or call / WhatsApp +91 98370 67681.'
  };

  // Show the preferred date / time fields only when a free site survey is chosen
  function syncSurvey(form) {
    var box = form.querySelector('.survey-when');
    if (!box || box.getAttribute('data-always')) return;
    var r = form.querySelector('input[name="enquiry_type"]:checked');
    var on = !!r && r.value === 'site-survey';
    box.classList.toggle('hidden', !on);
    if (!on) { if (form.elements.survey_date) form.elements.survey_date.value = ''; if (form.elements.survey_slot) form.elements.survey_slot.value = ''; }
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Mobile menu
    var t = document.getElementById('menu-toggle'), m = document.getElementById('mobile-menu');
    if (t && m) t.addEventListener('click', function () {
      var open = m.classList.toggle('hidden') === false;
      t.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    // Click tracking for calls, WhatsApp and CTAs
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('[data-track]');
      if (a) track(a.getAttribute('data-track'), { page: location.pathname });
    });

    // Pre-select enquiry type from ?type=
    try {
      var want = new URLSearchParams(location.search).get('type');
      if (want) {
        var r = document.querySelector('.lead-form input[name="enquiry_type"][value="' + want.replace(/[^a-z-]/g, '') + '"]');
        if (r) r.checked = true;
      }
    } catch (e) { /* ignore */ }
    Array.prototype.forEach.call(document.querySelectorAll('.lead-form'), function (form) {
      syncSurvey(form);
      form.addEventListener('change', function (e) { if (e.target && e.target.name === 'enquiry_type') syncSurvey(form); });
    });

    Array.prototype.forEach.call(document.querySelectorAll('.lead-form'), function (form) {
      var startedAt = 0;
      form.addEventListener('focusin', function () { if (!startedAt) { startedAt = Date.now(); form.elements.ts.value = String(startedAt); } });
      var status = form.querySelector('.form-status');
      function show(ok, msg) {
        status.textContent = msg;
        status.className = 'form-status text-sm rounded-md p-3 ' + (ok ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200');
      }
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var phone = (form.elements.phone.value || '').replace(/\D/g, '').replace(/^(91|0)(?=\d{10}$)/, '');
        if ((form.elements.name.value || '').trim().length < 2) return show(false, MSG.name);
        if (!/^[6-9]\d{9}$/.test(phone)) return show(false, MSG.phone);
        if ((form.elements.city.value || '').trim().length < 2) return show(false, MSG.city);
        if (!form.elements.consent.checked) return show(false, MSG.consent);

        var data = {};
        new FormData(form).forEach(function (v, k) { data[k] = v; });
        data.phone = phone;
        if (data.calc_summary) data.enquiry_type = data.enquiry_type || 'calculator';
        if (data.calc_summary && data.enquiry_type === 'callback') data.enquiry_type = 'calculator';
        data.source_page = location.pathname + location.search.replace(/([?&])(name|phone|email)=[^&]*/g, '');
        try {
          ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'referrer'].forEach(function (k) {
            var v = sessionStorage.getItem('ge_' + k); if (v) data[k] = v;
          });
        } catch (err) { /* ignore */ }

        var btn = form.querySelector('button[type="submit"]');
        var label = btn.textContent;
        btn.disabled = true; btn.textContent = MSG.sending;
        fetch('/api/lead.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(data),
          credentials: 'same-origin'
        }).then(function (r) {
          return r.json().catch(function () { return { ok: false, message: 'Unexpected response.' }; }).then(function (j) { j.status = r.status; return j; });
        }).then(function (j) {
          if (j.ok) {
            show(true, j.message);
            track('generate_lead', { enquiry_type: data.enquiry_type, category: data.category, page: location.pathname });
            form.dispatchEvent(new CustomEvent('ge:lead-success', { bubbles: true, detail: data }));
            form.reset();
            syncSurvey(form);
          } else {
            show(false, j.message || MSG.fail);
          }
        }).catch(function () {
          show(false, MSG.network);
        }).then(function () { btn.disabled = false; btn.textContent = label; });
      });
    });
  });
})();
