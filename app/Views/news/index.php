<?php
$videoCoverage = $videoCoverage ?? [];
$pressDirectory = $pressDirectory ?? [];
?>
<!-- SPLIT VISUAL HERO BANNER -->
<section class="w-full bg-gradient-to-r from-[#0b1e3b] via-[#002654] to-[#0b1e3b] text-white border-b border-slate-200 py-12 lg:py-16 relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-7">
        <ul class="breadcrumb mb-4">
          <li class="breadcrumb-item"><a href="<?= url('/') ?>" class="text-slate-300 hover:text-white">Home</a></li>
          <li class="breadcrumb-item text-amber-300 font-semibold">News &amp; Media Room</li>
        </ul>
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 border border-white/20 rounded mb-3">
          <span class="w-2 h-2 rounded-full bg-amber-400"></span>
          <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Official Dispatches &amp; Press Room</span>
        </div>
        <h1 class="font-serif-diplomatic text-3xl sm:text-4xl lg:text-5xl text-white font-bold tracking-tight">
          News, Press Coverage &amp; Broadcast Media
        </h1>
        <p class="font-sans text-base sm:text-lg text-slate-200 max-w-2xl mt-4 leading-relaxed m-0">
          Stay informed on bilateral trade announcements, diplomatic engagements, event photography, broadcast interviews, and national &amp; international press coverage of the Sri Lanka–France Business Council.
        </p>

        <!-- Quick Jump Navigation Pills -->
        <div class="flex flex-wrap items-center gap-2.5 mt-6">
          <a href="#articles-archive" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white text-[#002654] hover:bg-amber-300 hover:text-[#0b1e3b] rounded text-xs font-bold uppercase tracking-wider transition-all shadow-sm">
            <span class="material-symbols-outlined text-sm">newspaper</span>
            Articles (<?= (int)$totalArticles ?>)
          </a>
          <?php if (!empty($videoCoverage)): ?>
            <a href="#broadcast-videos" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/10 hover:bg-white/20 border border-white/25 text-white rounded text-xs font-bold uppercase tracking-wider transition-all">
              <span class="material-symbols-outlined text-sm text-amber-300">play_circle</span>
              Interviews &amp; Videos (<?= count($videoCoverage) ?>)
            </a>
          <?php endif; ?>
          <?php if (!empty($pressDirectory)): ?>
            <a href="#press-coverage" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/10 hover:bg-white/20 border border-white/25 text-white rounded text-xs font-bold uppercase tracking-wider transition-all">
              <span class="material-symbols-outlined text-sm text-amber-300">public</span>
              In The Press (<?= count($pressDirectory) ?>)
            </a>
          <?php endif; ?>
          <a href="<?= url('/events') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/10 hover:bg-white/20 border border-white/25 text-white rounded text-xs font-bold uppercase tracking-wider transition-all">
            <span class="material-symbols-outlined text-sm text-amber-300">event</span>
            Events &amp; Summits
          </a>
          <a href="<?= url('/gallery') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/10 hover:bg-white/20 border border-white/25 text-white rounded text-xs font-bold uppercase tracking-wider transition-all">
            <span class="material-symbols-outlined text-sm text-amber-300">photo_library</span>
            Photo Gallery
          </a>
        </div>
      </div>

      <div class="lg:col-span-5">
        <div class="bg-white/10 backdrop-blur-sm border border-white/20 p-2.5 rounded-lg shadow-xl">
          <div class="std-hero-img rounded">
            <img src="<?= asset('assets/images/news/wine-evening-2026-runway-finale.jpg') ?>" alt="SLFBC Annual Wine Evening and Fashion Show 2026 in Colombo" class="w-full h-full object-cover">
            <div class="absolute bottom-3 left-3 bg-[#0b1e3b]/90 px-3 py-1 rounded text-xs font-bold text-amber-300 uppercase">
              Wine Evening &amp; Fashion Show 2026 • Colombo
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 1. FEATURED ARTICLES & OFFICIAL DISPATCHES -->
<section id="articles-archive" class="w-full bg-white py-16 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">

    <!-- Filter & Search Card -->
    <div class="bg-slate-50 border border-slate-200 rounded-lg p-6 shadow-sm mb-12">
      <form method="GET" action="<?= url('/news') ?>" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-5">
          <label for="newsSearch" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Search Articles</label>
          <input type="text" id="newsSearch" name="search" class="w-full px-3.5 py-2.5 text-sm rounded border border-slate-300 focus:ring-2 focus:ring-[#002654] focus:border-[#002654]" placeholder="Search by title, topics, keywords..." value="<?= e($currentSearch ?? '') ?>">
        </div>

        <div class="md:col-span-4">
          <label for="newsCategory" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Category Classification</label>
          <select id="newsCategory" name="category" class="w-full px-3.5 py-2.5 text-sm rounded border border-slate-300 focus:ring-2 focus:ring-[#002654] focus:border-[#002654]" onchange="this.form.submit()">
            <option value="">All Communiqué Categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int)$cat['id'] ?>" <?= ($currentCategoryId === (int)$cat['id']) ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="md:col-span-3 flex items-center gap-2">
          <button type="submit" class="flex-1 py-2.5 px-4 bg-[#002654] hover:bg-[#001c3f] text-white font-bold rounded text-xs uppercase tracking-wider transition-all cursor-pointer">
            Filter Articles
          </button>
          <?php if (!empty($currentSearch) || !empty($currentCategoryId)): ?>
            <a href="<?= url('/news') ?>" class="py-2.5 px-3 bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold rounded text-xs uppercase tracking-wider transition-all">
              Reset
            </a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Article Listing Grid -->
    <?php if (empty($articles)): ?>
      <div class="bg-slate-50 border border-slate-200 rounded-lg p-12 text-center max-w-xl mx-auto shadow-sm">
        <span class="material-symbols-outlined text-5xl text-slate-400 mb-3">newspaper</span>
        <h3 class="font-serif-diplomatic text-xl font-bold text-[#002654] mb-2">No Articles Located</h3>
        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
          No verified communiqués match your search criteria. Please adjust your keywords or reset filters to view all dispatches.
        </p>
        <a href="<?= url('/news') ?>" class="inline-block px-5 py-2.5 bg-[#002654] text-white font-bold text-xs uppercase tracking-wider rounded">
          View All News
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($articles as $art):
          $hasVideo = !empty($art['video_url']);
          $galleryCount = 0;
          if (!empty($art['gallery_images'])) {
              $gDec = json_decode((string)$art['gallery_images'], true);
              $galleryCount = is_array($gDec) ? count($gDec) : 0;
          }
          $pressCount = 0;
          if (!empty($art['press_links'])) {
              $pDec = json_decode((string)$art['press_links'], true);
              $pressCount = is_array($pDec) ? count($pDec) : 0;
          }
        ?>
          <article class="bg-white border border-slate-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md hover:border-[#002654] flex flex-col justify-between transition-all group">
            <div>
              <!-- Cover Image -->
              <a href="<?= url('/news/' . e($art['slug'])) ?>" class="block std-card-img bg-slate-100 relative">
                <?php if (!empty($art['cover_image'])): ?>
                  <img src="<?= asset($art['cover_image']) ?>" alt="<?= e($art['title']) ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-400">
                    <span class="material-symbols-outlined text-4xl">article</span>
                  </div>
                <?php endif; ?>
                <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#002654] text-white text-[11px] font-bold uppercase rounded shadow">
                  <?= e($art['category_name'] ?? 'Chamber Dispatch') ?>
                </span>
                <div class="absolute bottom-3 right-3 flex items-center gap-1.5">
                  <?php if ($hasVideo): ?>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#b91c1c] text-white text-[10px] font-bold uppercase rounded shadow">
                      <span class="material-symbols-outlined text-xs">play_arrow</span> Video
                    </span>
                  <?php endif; ?>
                  <?php if ($galleryCount > 0): ?>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#0b1e3b]/90 text-amber-300 text-[10px] font-bold uppercase rounded shadow">
                      <span class="material-symbols-outlined text-xs">photo_library</span> <?= $galleryCount ?>
                    </span>
                  <?php endif; ?>
                </div>
              </a>

              <!-- Content Body -->
              <div class="p-6">
                <time class="text-xs font-semibold text-slate-400 block mb-2">
                  <?= date('F d, Y', strtotime($art['published_at'])) ?> &bull; <?= e($art['source_name'] ?: ($art['author'] ?? 'Colombo Secretariat')) ?>
                </time>
                <h3 class="font-serif-diplomatic text-xl font-bold text-[#0b1e3b] mb-3 leading-snug group-hover:text-[#002654]">
                  <a href="<?= url('/news/' . e($art['slug'])) ?>" class="hover:underline">
                    <?= e($art['title']) ?>
                  </a>
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                  <?= e($art['excerpt'] ?: substr(strip_tags((string)$art['content']), 0, 140) . '...') ?>
                </p>
              </div>
            </div>

            <div class="px-6 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
              <a href="<?= url('/news/' . e($art['slug'])) ?>" class="text-xs font-bold text-[#b91c1c] uppercase tracking-wider hover:underline">
                Read Full Story &rarr;
              </a>
              <?php if ($pressCount > 0): ?>
                <span class="text-[11px] font-semibold text-slate-500 flex items-center gap-1">
                  <span class="material-symbols-outlined text-sm text-[#002654]">link</span>
                  <?= $pressCount ?> <?= $pressCount === 1 ? 'source' : 'sources' ?>
                </span>
              <?php else: ?>
                <span class="text-slate-400 material-symbols-outlined text-sm">visibility</span>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
        <nav aria-label="News pagination" class="mt-12 flex items-center justify-center gap-2">
          <?php for ($p = 1; $p <= $totalPages; $p++):
            $q = array_filter([
              'page' => $p > 1 ? $p : null,
              'category' => $currentCategoryId,
              'search' => $currentSearch,
            ]);
            $pageUrl = url('/news') . (!empty($q) ? '?' . http_build_query($q) : '');
          ?>
            <a href="<?= e($pageUrl) ?>" class="px-3.5 py-2 rounded text-xs font-bold border transition-all <?= $p === $currentPage ? 'bg-[#002654] text-white border-[#002654]' : 'bg-white text-slate-700 border-slate-300 hover:border-[#002654]' ?>">
              <?= $p ?>
            </a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>

  </div>
</section>

<!-- 2. BROADCAST INTERVIEWS & EVENT VIDEOS -->
<?php if (!empty($videoCoverage)): ?>
<section id="broadcast-videos" class="w-full bg-slate-50 py-16 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
      <div>
        <div class="inline-flex items-center gap-2 mb-2">
          <span class="w-2.5 h-2.5 bg-[#b91c1c] inline-block"></span>
          <span class="text-xs font-bold uppercase tracking-widest text-[#b91c1c]">Television &amp; Video Archive</span>
        </div>
        <h2 class="font-serif-diplomatic text-2xl sm:text-3xl text-[#0b1e3b] font-bold m-0">
          Broadcast Interviews &amp; Event Highlights
        </h2>
        <p class="text-sm text-slate-600 mt-2 mb-0 max-w-2xl">
          Watch television features, diplomatic interviews, and official runway highlight films from the SLFBC Annual Wine Evening &amp; Fashion Show 2026.
        </p>
      </div>
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
        Click any video to play inline
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <?php foreach ($videoCoverage as $vid):
        $thumbSrc = !empty($vid['thumbnail'])
          ? asset($vid['thumbnail'])
          : 'https://i.ytimg.com/vi/' . e($vid['video_id']) . '/hqdefault.jpg';
      ?>
        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
          <!-- Click-to-play 16:9 YouTube Player -->
          <div class="relative aspect-video bg-slate-900 overflow-hidden cursor-pointer group"
               data-yt-play="<?= e($vid['video_id']) ?>"
               data-yt-title="<?= e($vid['title']) ?>"
               role="button"
               tabindex="0"
               aria-label="Play video: <?= e($vid['title']) ?>">
            <img src="<?= $thumbSrc ?>" alt="<?= e($vid['title']) ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-300">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0b1e3b]/80 via-[#0b1e3b]/20 to-transparent flex items-center justify-center">
              <span class="w-16 h-16 rounded-full bg-[#b91c1c] group-hover:bg-[#002654] text-white flex items-center justify-center shadow-xl transition-all group-hover:scale-110">
                <span class="material-symbols-outlined text-4xl ml-0.5">play_arrow</span>
              </span>
            </div>
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#0b1e3b]/90 text-amber-300 text-[11px] font-bold uppercase rounded shadow">
              <?= e($vid['outlet']) ?>
            </span>
          </div>

          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <?php if (!empty($vid['date'])): ?>
                <time class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1.5"><?= e($vid['date']) ?></time>
              <?php endif; ?>
              <h3 class="font-serif-diplomatic text-lg font-bold text-[#0b1e3b] leading-snug mb-3">
                <?= e($vid['title']) ?>
              </h3>
            </div>
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
              <a href="<?= e($vid['url']) ?>" target="_blank" rel="noopener noreferrer" class="font-bold text-[#b91c1c] hover:underline inline-flex items-center gap-1">
                Watch on YouTube <span class="material-symbols-outlined text-sm">open_in_new</span>
              </a>
              <?php if (!empty($vid['article_slug'])): ?>
                <a href="<?= url('/news/' . e($vid['article_slug'])) ?>" class="font-bold text-[#002654] hover:underline">
                  Related Dispatch &rarr;
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 3. IN THE PRESS — EXTERNAL MEDIA COVERAGE ARCHIVE -->
<?php if (!empty($pressDirectory)): ?>
<section id="press-coverage" class="w-full bg-white py-16 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
      <div>
        <div class="inline-flex items-center gap-2 mb-2">
          <span class="w-2.5 h-2.5 bg-[#c59b27] inline-block"></span>
          <span class="text-xs font-bold uppercase tracking-widest text-[#8d4004]">National &amp; International Media</span>
        </div>
        <h2 class="font-serif-diplomatic text-2xl sm:text-3xl text-[#0b1e3b] font-bold m-0">
          In The Press &amp; Official Social Coverage
        </h2>
        <p class="text-sm text-slate-600 mt-2 mb-0 max-w-2xl">
          Verified press coverage across Sri Lankan English, Sinhala, and Tamil newsrooms, French digital press, and official SLFBC social media channels.
        </p>
      </div>

      <!-- Filter Pills -->
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" data-press-filter="all" class="px-3.5 py-2 rounded text-xs font-bold uppercase tracking-wider border bg-[#002654] text-white border-[#002654] transition-all cursor-pointer">
          All (<?= count($pressDirectory) ?>)
        </button>
        <button type="button" data-press-filter="post_event" class="px-3.5 py-2 rounded text-xs font-bold uppercase tracking-wider border bg-white text-slate-700 border-slate-300 hover:border-[#002654] transition-all cursor-pointer">
          Post-Event Reports
        </button>
        <button type="button" data-press-filter="pre_event" class="px-3.5 py-2 rounded text-xs font-bold uppercase tracking-wider border bg-white text-slate-700 border-slate-300 hover:border-[#002654] transition-all cursor-pointer">
          Pre-Event &amp; International
        </button>
        <button type="button" data-press-filter="print_social" class="px-3.5 py-2 rounded text-xs font-bold uppercase tracking-wider border bg-white text-slate-700 border-slate-300 hover:border-[#002654] transition-all cursor-pointer">
          Print &amp; Social
        </button>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($pressDirectory as $press): ?>
        <div data-press-group="<?= e($press['group']) ?>" class="bg-slate-50 border border-slate-200 rounded-lg p-5 hover:bg-white hover:border-[#002654] hover:shadow-sm transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-2 mb-2.5">
              <span class="px-2.5 py-0.5 bg-[#002654] text-white text-[11px] font-bold uppercase tracking-wider rounded">
                <?= e($press['outlet']) ?>
              </span>
              <div class="flex items-center gap-1.5">
                <?php if (!empty($press['lang']) && $press['lang'] !== 'EN'): ?>
                  <span class="px-2 py-0.5 bg-amber-100 text-[#8d4004] text-[10px] font-bold uppercase rounded">
                    <?= e($press['lang']) ?>
                  </span>
                <?php endif; ?>
                <?php if (!empty($press['date'])): ?>
                  <span class="text-[11px] font-semibold text-slate-400"><?= e($press['date']) ?></span>
                <?php endif; ?>
              </div>
            </div>
            <h3 class="font-serif-diplomatic text-sm sm:text-base font-bold text-[#0b1e3b] leading-snug mb-3">
              <?= e($press['title']) ?>
            </h3>
          </div>

          <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between gap-2">
            <?php if (!empty($press['image'])): ?>
              <button type="button"
                      data-lightbox-src="<?= asset($press['image']) ?>"
                      data-lightbox-title="<?= e($press['outlet'] . ' — ' . $press['title']) ?>"
                      class="text-xs font-bold text-[#b91c1c] hover:underline inline-flex items-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-sm">zoom_in</span> View Print Feature
              </button>
            <?php elseif (!empty($press['url'])): ?>
              <a href="<?= e($press['url']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#b91c1c] hover:underline inline-flex items-center gap-1">
                Read Original Article <span class="material-symbols-outlined text-sm">open_in_new</span>
              </a>
            <?php endif; ?>

            <a href="<?= url('/news/' . e($press['article_slug'])) ?>" class="text-[11px] font-bold text-[#002654] hover:underline">
              Council Summary
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FULLSCREEN LIGHTBOX MODAL (for Print Clippings & Press Photos) -->
<div id="slfbc-lightbox" class="fixed inset-0 z-50 bg-slate-900/90 backdrop-blur-sm hidden items-center justify-center p-4">
  <div class="relative max-w-4xl w-full bg-white rounded-lg overflow-hidden shadow-2xl">
    <div class="flex items-center justify-between px-5 py-3 bg-[#0b1e3b] text-white">
      <p id="slfbc-lightbox-caption" class="font-serif-diplomatic text-sm sm:text-base font-bold m-0 truncate"></p>
      <button type="button" id="slfbc-lightbox-close" class="p-1 text-slate-300 hover:text-white cursor-pointer" aria-label="Close preview">
        <span class="material-symbols-outlined text-2xl">close</span>
      </button>
    </div>
    <div class="bg-slate-950 flex items-center justify-center max-h-[80vh] overflow-auto p-2">
      <img id="slfbc-lightbox-img" src="" alt="Enlarged press media" class="max-h-[78vh] w-auto object-contain">
    </div>
  </div>
</div>
