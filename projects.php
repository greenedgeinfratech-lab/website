<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/ui.php';
$page = [
    'title' => 'Our Solar Projects: Homes, Societies, Businesses & Factories | Greenedge Infratech',
    'description' => 'Rooftop and ground-mounted solar plants installed by Greenedge Infratech for homes, housing societies, shops, factories and institutions.',
    'path' => '/projects',
    'nav' => 'projects',
    'crumbs' => [['Projects', '/projects']],
];
include __DIR__ . '/inc/header.php';
ui_hero([
    'title' => 'Solar plants we have built',
    'sub' => BIZ_INSTALLS . ' installations for homes, housing societies, businesses, factories and institutions. Every plant is designed from the customer&rsquo;s own bills, roof and load.',
    'ctas' => [['/calculator', 'Calculate My Solar Savings', 'btn-accent', 'cta_calculator'], ['/contact?type=site-survey', 'Book a Free Site Survey', 'btn-outline-light', 'cta_site_survey']],
]);
ui_trust();
if (ge_projects()) {
    ui_projects(60, false);
} else { ?>
<section class="container mx-auto px-4 py-16 max-w-2xl text-center">
  <p class="text-slate-700">Photos of our latest installations are being added. Want to see a plant near you? <a class="underline font-semibold text-green-700" href="<?= e(wa_link('Hello Greenedge, I would like to see one of your solar installations near me.')) ?>" target="_blank" rel="noopener" data-track="whatsapp_click">Ask us on WhatsApp</a> and we will share photos and arrange a visit.</p>
</section>
<?php }
include __DIR__ . '/inc/footer.php';
