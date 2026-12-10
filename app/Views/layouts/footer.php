<?php
/**
 * Global Footer Component
 * Sri Lanka–France Business Council (SLFBC)
 */
$address = \App\Models\SiteSetting::get('secretariat_address', '50, Nawam Mawatha, Colombo 02, Sri Lanka');
$phoneColombo = \App\Models\SiteSetting::get('secretariat_phone', '+94 11 558 8800');
$phoneParis = \App\Models\SiteSetting::get('paris_phone', '+33 1 45 61 00');
$publicEmail = \App\Models\SiteSetting::get('secretariat_email', 'info@slfbc.lk');
?>
<footer class="w-full bg-[#0b1e3b] text-slate-300 border-t border-[#001c3f] mt-auto">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[1.35fr_1fr_1fr_1.15fr_0.85fr] gap-8">
      <!-- 1. Brand & Mission with White Container -->
      <div class="flex flex-col gap-4">
        <div class="bg-white p-2 rounded max-w-fit shadow-sm">
          <img src="<?= asset('assets/images/slfbc-logo.png') ?>" alt="Sri Lanka–France Business Council Official Emblem" class="h-10 w-auto object-contain">
        </div>
        <p class="text-sm leading-relaxed text-slate-300">
          The Sri Lanka–France Business Council (SLFBC) was inaugurated under the aegis of the Ceylon Chamber of Commerce to foster, promote, and expand bilateral trade, investment, joint ventures, and economic cooperation between Sri Lanka and the Republic of France.
        </p>
        <div class="p-3 bg-white/5 border border-white/10 rounded">
          <p class="text-xs uppercase font-bold text-amber-400">Accredited Bilateral Chamber</p>
          <p class="text-xs text-slate-300 mt-1">Affiliated with The Ceylon Chamber of Commerce &amp; The Embassy of France in Colombo.</p>
        </div>
      </div>

      <!-- 2. Governance & Institution -->
      <div class="flex flex-col gap-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400 border-b border-white/15 pb-2">Council &amp; Governance</h3>
        <ul class="flex flex-col gap-2.5 text-sm text-slate-300 list-none p-0 m-0">
          <li><a class="hover:text-white transition-colors" href="<?= url('/about') ?>">About SLFBC</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/leadership') ?>">Executive Committee &amp; Governance</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/ambassador-message') ?>">Ambassador’s Message</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/members') ?>">Member Directory</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/membership') ?>">Membership Information &amp; Fees</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/about#constitution') ?>">Constitution &amp; By-Laws</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/sitemap') ?>">Visual Sitemap</a></li>
        </ul>
      </div>

      <!-- 3. Opportunities & Corridors -->
      <div class="flex flex-col gap-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400 border-b border-white/15 pb-2">Trade Corridors</h3>
        <ul class="flex flex-col gap-2.5 text-sm text-slate-300 list-none p-0 m-0">
          <li><a class="hover:text-white transition-colors" href="<?= url('/opportunities') ?>">Priority Business Opportunities</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/france-business') ?>">Doing Business with France (EU)</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/srilanka-business') ?>">Doing Business in Sri Lanka</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/events') ?>">Bilateral Summits &amp; Delegations</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/news') ?>">Latest Communiqués &amp; Reports</a></li>
          <li><a class="hover:text-white transition-colors" href="<?= url('/gallery') ?>">Event Photo Gallery</a></li>
        </ul>
      </div>

      <!-- 4. Secretariats & Contact -->
      <div class="flex flex-col gap-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400 border-b border-white/15 pb-2">Secretariats</h3>
        <div class="space-y-4 text-sm text-slate-300">
          <div>
            <p class="font-bold text-white">Colombo Secretariat:</p>
            <p class="mt-0.5 text-slate-300"><?= e($address) ?></p>
            <p class="mt-1 text-amber-300 font-medium">
              Tel: <a href="tel:<?= e(str_replace(' ', '', $phoneColombo)) ?>" class="text-amber-300 hover:underline"><?= e($phoneColombo) ?></a>
            </p>
            <p class="text-amber-300 font-medium">
              Email: <a href="mailto:<?= e($publicEmail) ?>" class="text-amber-300 hover:underline"><?= e($publicEmail) ?></a>
            </p>
          </div>
          <div class="pt-3 border-t border-white/10">
            <p class="font-bold text-white">Paris Liaison Office:</p>
            <p class="mt-0.5 text-slate-300">27 Rue de Berri, 75008 Paris, France</p>
            <p class="mt-1 text-amber-300 font-medium">
              Tel: <a href="tel:<?= e(str_replace(' ', '', $phoneParis)) ?>" class="text-amber-300 hover:underline"><?= e($phoneParis) ?></a>
            </p>
          </div>
        </div>
      </div>

      <!-- 5. Socials -->
      <div class="flex flex-col gap-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400 border-b border-white/15 pb-2">Socials</h3>
        <p class="text-xs text-slate-400 leading-relaxed m-0">Follow official Council dispatches and event highlights.</p>
        <ul class="flex flex-col gap-2.5 text-sm text-slate-300 list-none p-0 m-0 mt-1">
          <li>
            <a href="https://www.linkedin.com/company/sri-lanka-france-business-council-slfbc/" target="_blank" rel="noopener noreferrer" aria-label="SLFBC on LinkedIn" class="inline-flex items-center gap-2.5 hover:text-white transition-colors group">
              <span class="w-8 h-8 rounded bg-white/10 border border-white/15 group-hover:bg-[#0A66C2] group-hover:border-[#0A66C2] flex items-center justify-center text-white transition-colors shrink-0">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
              </span>
              <span>LinkedIn</span>
            </a>
          </li>
          <li>
            <a href="https://www.facebook.com/SLFBC" target="_blank" rel="noopener noreferrer" aria-label="SLFBC on Facebook" class="inline-flex items-center gap-2.5 hover:text-white transition-colors group">
              <span class="w-8 h-8 rounded bg-white/10 border border-white/15 group-hover:bg-[#1877F2] group-hover:border-[#1877F2] flex items-center justify-center text-white transition-colors shrink-0">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
              </span>
              <span>Facebook</span>
            </a>
          </li>
          <li>
            <a href="https://www.tiktok.com/@srilankafrance_bc" target="_blank" rel="noopener noreferrer" aria-label="SLFBC on TikTok" class="inline-flex items-center gap-2.5 hover:text-white transition-colors group">
              <span class="w-8 h-8 rounded bg-white/10 border border-white/15 group-hover:bg-[#000000] group-hover:border-white/40 flex items-center justify-center text-white transition-colors shrink-0">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
              </span>
              <span>TikTok</span>
            </a>
          </li>
          <li>
            <a href="https://www.instagram.com/srilankafrance_bc" target="_blank" rel="noopener noreferrer" aria-label="SLFBC on Instagram" class="inline-flex items-center gap-2.5 hover:text-white transition-colors group">
              <span class="w-8 h-8 rounded bg-white/10 border border-white/15 group-hover:bg-[#E1306C] group-hover:border-[#E1306C] flex items-center justify-center text-white transition-colors shrink-0">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
              </span>
              <span>Instagram</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Bottom Legal Strip -->
  <div class="w-full border-t border-white/10 bg-[#071326] py-5 px-4 sm:px-6 lg:px-12 text-xs text-slate-400">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 font-medium">
      <p>© <?= date('Y') ?> Sri Lanka–France Business Council. Affiliated with The Ceylon Chamber of Commerce. All rights reserved.</p>
      <div class="flex flex-wrap items-center gap-4">
        <a class="hover:text-white transition-colors" href="<?= url('/terms') ?>">Terms &amp; Conditions</a>
        <span class="text-slate-600">|</span>
        <a class="hover:text-white transition-colors" href="<?= url('/privacy') ?>">Privacy Policy</a>
        <span class="text-slate-600">|</span>
        <a class="hover:text-white transition-colors" href="<?= url('/sitemap') ?>">Sitemap</a>
        <span class="text-slate-600">|</span>
        <a class="hover:text-white transition-colors" href="<?= url('/contact') ?>">Secretariat Inquiries</a>
      </div>
    </div>
  </div>
</footer>
