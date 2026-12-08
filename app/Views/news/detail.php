<?php
$galleryImages = $galleryImages ?? [];
$pressLinks = $pressLinks ?? [];
$relatedArticles = $relatedArticles ?? [];

$primaryVideoId = youtube_video_id($article['video_url'] ?? null);
$extraVideos = [];
$externalPressLinks = [];
foreach ($pressLinks as $pl) {
    if (($pl['type'] ?? 'article') === 'video') {
        $vid = youtube_video_id($pl['url'] ?? null);
        if ($vid && $vid !== $primaryVideoId) {
            $extraVideos[] = array_merge($pl, ['video_id' => $vid]);
        }
    } else {
        $externalPressLinks[] = $pl;
    }
}
?>
<!-- BREADCRUMBS & HERO -->
<section class="w-full bg-slate-50 border-b border-slate-200 py-10">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <ul class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= url('/news') ?>">News</a></li>
      <li class="breadcrumb-item text-slate-800 font-semibold truncate max-w-xs sm:max-w-md"><?= e($article['title']) ?></li>
    </ul>

    <div class="inline-flex items-center gap-2 mb-2">
      <span class="w-2.5 h-2.5 bg-[#b91c1c] inline-block"></span>
      <span class="text-xs font-bold uppercase tracking-widest text-[#b91c1c]"><?= e($article['category_name'] ?? 'Official Dispatch') ?></span>
    </div>
    <h1 class="font-serif-diplomatic text-3xl sm:text-4xl lg:text-5xl text-[#0b1e3b] font-bold tracking-tight leading-tight">
      <?= e($article['title']) ?>
    </h1>
    <div class="flex flex-wrap items-center gap-3 mt-4 text-xs font-semibold text-slate-500">
      <span>Published on <strong><?= date('F d, Y', strtotime($article['published_at'])) ?></strong></span>
      <span>&bull;</span>
      <span>Desk / Attribution: <strong><?= e($article['author'] ?? 'Colombo Secretariat') ?></strong></span>
      <?php if (!empty($article['source_name'])): ?>
        <span>&bull;</span>
        <?php if (!empty($article['source_url'])): ?>
          <a href="<?= e($article['source_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[#002654] hover:underline font-bold">
            Source: <?= e($article['source_name']) ?>
            <span class="material-symbols-outlined text-xs">open_in_new</span>
          </a>
        <?php else: ?>
          <span>Source: <strong class="text-[#002654]"><?= e($article['source_name']) ?></strong></span>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- MAIN ARTICLE BODY -->
<article class="w-full bg-white py-14 border-b border-slate-200">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Cover Image -->
    <?php if (!empty($article['cover_image'])): ?>
      <div class="rounded-lg overflow-hidden mb-8 shadow-sm border border-slate-200 bg-slate-100 std-hero-img cursor-pointer"
           data-lightbox-src="<?= asset($article['cover_image']) ?>"
           data-lightbox-title="<?= e($article['title']) ?>">
        <img src="<?= asset($article['cover_image']) ?>" alt="<?= e($article['title']) ?>" class="w-full h-full object-cover object-top">
      </div>
    <?php endif; ?>

    <!-- Editorial Lead Paragraph -->
    <?php if (!empty($article['excerpt'])): ?>
      <div class="p-6 bg-slate-50 border-l-4 border-l-[#c59b27] border border-slate-200 rounded-lg mb-8 font-serif-diplomatic text-lg sm:text-xl text-[#002654] font-medium leading-relaxed">
        <?= e($article['excerpt']) ?>
      </div>
    <?php endif; ?>

    <!-- Article Content -->
    <div class="prose max-w-none text-slate-700 text-base leading-relaxed space-y-5 [&_h3]:font-serif-diplomatic [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-[#0b1e3b] [&_h3]:pt-3 [&_blockquote]:border-l-4 [&_blockquote]:border-[#b91c1c] [&_blockquote]:pl-5 [&_blockquote]:italic [&_blockquote]:text-slate-700 [&_blockquote]:bg-slate-50 [&_blockquote]:py-3 [&_blockquote]:pr-4 [&_blockquote]:rounded-r [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-1.5 [&_a]:text-[#002654] [&_a]:font-semibold [&_a]:underline">
      <?= render_article_content($article['content']) ?>
    </div>

    <!-- Primary Video Embed -->
    <?php if ($primaryVideoId): ?>
      <div class="mt-10 pt-8 border-t border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
          <div class="inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[#b91c1c]">play_circle</span>
            <h2 class="font-serif-diplomatic text-xl font-bold text-[#0b1e3b] m-0">Featured Video Coverage</h2>
          </div>
          <a href="<?= e($article['video_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#b91c1c] hover:underline inline-flex items-center gap-1">
            Open on YouTube <span class="material-symbols-outlined text-sm">open_in_new</span>
          </a>
        </div>
        <div class="relative aspect-video rounded-lg overflow-hidden border border-slate-200 shadow-md bg-slate-950">
          <iframe
            src="https://www.youtube-nocookie.com/embed/<?= e($primaryVideoId) ?>?rel=0"
            title="<?= e($article['title']) ?>"
            class="w-full h-full absolute inset-0 border-0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
            loading="lazy"></iframe>
        </div>
      </div>
    <?php endif; ?>

    <!-- Additional Broadcast Video Clips -->
    <?php if (!empty($extraVideos)): ?>
      <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
        <?php foreach ($extraVideos as $ev): ?>
          <div class="bg-slate-50 border border-slate-200 rounded-lg overflow-hidden shadow-sm">
            <div class="relative aspect-video bg-slate-900 overflow-hidden cursor-pointer group"
                 data-yt-play="<?= e($ev['video_id']) ?>"
                 data-yt-title="<?= e($ev['title'] ?? 'Broadcast Interview') ?>">
              <img src="<?= !empty($ev['thumbnail']) ? asset($ev['thumbnail']) : ('https://i.ytimg.com/vi/' . e($ev['video_id']) . '/hqdefault.jpg') ?>"
                   alt="<?= e($ev['title'] ?? 'Broadcast Interview') ?>"
                   class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-300">
              <div class="absolute inset-0 bg-[#0b1e3b]/40 flex items-center justify-center">
                <span class="w-12 h-12 rounded-full bg-[#b91c1c] text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-3xl ml-0.5">play_arrow</span>
                </span>
              </div>
              <span class="absolute top-2.5 left-2.5 px-2 py-0.5 bg-[#0b1e3b]/90 text-amber-300 text-[10px] font-bold uppercase rounded">
                <?= e($ev['outlet'] ?? 'Broadcast') ?>
              </span>
            </div>
            <div class="p-4">
              <p class="font-serif-diplomatic text-sm font-bold text-[#0b1e3b] mb-2 leading-snug"><?= e($ev['title'] ?? '') ?></p>
              <a href="<?= e($ev['url']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#b91c1c] hover:underline inline-flex items-center gap-1">
                Watch on YouTube <span class="material-symbols-outlined text-xs">open_in_new</span>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Event Photo Gallery -->
    <?php if (!empty($galleryImages)): ?>
      <div class="mt-10 pt-8 border-t border-slate-200">
        <div class="flex items-center justify-between mb-4">
          <div class="inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[#002654]">photo_library</span>
            <h2 class="font-serif-diplomatic text-xl font-bold text-[#0b1e3b] m-0">Photographic Highlights</h2>
          </div>
          <span class="text-xs font-semibold text-slate-400">Click any photograph to enlarge</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
          <?php foreach ($galleryImages as $img):
            $src = is_array($img) ? ($img['src'] ?? '') : (string)$img;
            $caption = is_array($img) ? ($img['caption'] ?? $article['title']) : $article['title'];
            if (!$src) continue;
          ?>
            <figure class="bg-slate-50 border border-slate-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all group m-0">
              <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative cursor-pointer"
                   data-lightbox-src="<?= asset($src) ?>"
                   data-lightbox-title="<?= e($caption) ?>">
                <img src="<?= asset($src) ?>" alt="<?= e($caption) ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-white/90 text-[#002654] flex items-center justify-center shadow">
                  <span class="material-symbols-outlined text-sm">zoom_in</span>
                </span>
              </div>
              <?php if (!empty($caption)): ?>
                <figcaption class="p-3 text-xs text-slate-600 leading-snug"><?= e($caption) ?></figcaption>
              <?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- External Press & Media References -->
    <?php if (!empty($externalPressLinks)): ?>
      <div class="mt-10 pt-8 border-t border-slate-200">
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-6">
          <div class="flex items-center gap-2 mb-4">
            <span class="material-symbols-outlined text-[#002654]">public</span>
            <h2 class="font-serif-diplomatic text-lg font-bold text-[#0b1e3b] m-0">Press &amp; Media Coverage Links</h2>
          </div>
          <ul class="divide-y divide-slate-200 list-none p-0 m-0">
            <?php foreach ($externalPressLinks as $pl): ?>
              <li class="py-3 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="min-w-0">
                  <div class="flex items-center gap-2 mb-0.5">
                    <span class="px-2 py-0.5 bg-[#002654] text-white text-[10px] font-bold uppercase rounded shrink-0">
                      <?= e($pl['outlet'] ?? 'Press') ?>
                    </span>
                    <?php if (!empty($pl['lang']) && $pl['lang'] !== 'EN'): ?>
                      <span class="px-1.5 py-0.5 bg-amber-100 text-[#8d4004] text-[10px] font-bold uppercase rounded"><?= e($pl['lang']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($pl['date'])): ?>
                      <span class="text-[11px] font-semibold text-slate-400"><?= e($pl['date']) ?></span>
                    <?php endif; ?>
                  </div>
                  <p class="text-sm font-semibold text-slate-800 m-0 leading-snug"><?= e($pl['title'] ?? '') ?></p>
                </div>
                <div class="shrink-0">
                  <?php if (!empty($pl['image'])): ?>
                    <button type="button"
                            data-lightbox-src="<?= asset($pl['image']) ?>"
                            data-lightbox-title="<?= e(($pl['outlet'] ?? 'Press') . ' — ' . ($pl['title'] ?? '')) ?>"
                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-slate-300 hover:border-[#002654] text-xs font-bold text-[#b91c1c] rounded transition-all cursor-pointer">
                      <span class="material-symbols-outlined text-sm">zoom_in</span> View Print Clipping
                    </button>
                  <?php elseif (!empty($pl['url'])): ?>
                    <a href="<?= e($pl['url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-slate-300 hover:border-[#002654] text-xs font-bold text-[#002654] rounded transition-all">
                      Read Article <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </a>
                  <?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endif; ?>

    <!-- Article Footer / Meta & Return Link -->
    <div class="mt-12 pt-8 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="text-xs text-slate-500">
        Categorized under: <strong class="text-[#002654]"><?= e($article['category_name'] ?? 'General') ?></strong>
      </div>
      <div class="flex items-center gap-3">
        <a href="<?= url('/news') ?>" class="px-4 py-2 border border-slate-300 rounded text-xs font-bold uppercase tracking-wider text-slate-700 hover:bg-slate-50 transition-all flex items-center gap-1">
          <span class="material-symbols-outlined text-sm">arrow_back</span> Return to News
        </a>
        <a href="<?= url('/contact') ?>?subject=<?= urlencode('Press Inquiry regarding: ' . $article['title']) ?>" class="px-4 py-2 bg-[#002654] text-white rounded text-xs font-bold uppercase tracking-wider hover:bg-[#001c3f] transition-all">
          Media Inquiries
        </a>
      </div>
    </div>

  </div>
</article>

<!-- RELATED DISPATCHES -->
<?php if (!empty($relatedArticles)): ?>
<section class="w-full bg-slate-50 py-14 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
    <div class="flex items-center justify-between mb-8">
      <h2 class="font-serif-diplomatic text-2xl font-bold text-[#0b1e3b] m-0">More News &amp; Dispatches</h2>
      <a href="<?= url('/news') ?>" class="text-xs font-bold text-[#002654] uppercase tracking-wider hover:underline">View All News &rarr;</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($relatedArticles as $rel): ?>
        <article class="bg-white border border-slate-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
          <div>
            <a href="<?= url('/news/' . e($rel['slug'])) ?>" class="block std-card-img bg-slate-100">
              <img src="<?= asset($rel['cover_image'] ?: 'assets/images/news-logistics.jpg') ?>" alt="<?= e($rel['title']) ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
              <span class="absolute top-3 left-3 px-2 py-0.5 bg-[#002654] text-white text-[10px] font-bold uppercase rounded">
                <?= e($rel['category_name'] ?? 'News') ?>
              </span>
            </a>
            <div class="p-5">
              <time class="text-[11px] font-semibold text-slate-400 block mb-1"><?= date('M d, Y', strtotime($rel['published_at'])) ?></time>
              <h3 class="font-serif-diplomatic text-base font-bold text-[#0b1e3b] leading-snug group-hover:text-[#002654]">
                <a href="<?= url('/news/' . e($rel['slug'])) ?>" class="hover:underline"><?= e($rel['title']) ?></a>
              </h3>
            </div>
          </div>
          <div class="px-5 pb-4 pt-2 border-t border-slate-100">
            <a href="<?= url('/news/' . e($rel['slug'])) ?>" class="text-xs font-bold text-[#b91c1c] uppercase tracking-wider hover:underline">Read Story &rarr;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FULLSCREEN LIGHTBOX MODAL -->
<div id="slfbc-lightbox" class="fixed inset-0 z-50 bg-slate-900/90 backdrop-blur-sm hidden items-center justify-center p-4">
  <div class="relative max-w-4xl w-full bg-white rounded-lg overflow-hidden shadow-2xl">
    <div class="flex items-center justify-between px-5 py-3 bg-[#0b1e3b] text-white">
      <p id="slfbc-lightbox-caption" class="font-serif-diplomatic text-sm sm:text-base font-bold m-0 truncate"></p>
      <button type="button" id="slfbc-lightbox-close" class="p-1 text-slate-300 hover:text-white cursor-pointer" aria-label="Close preview">
        <span class="material-symbols-outlined text-2xl">close</span>
      </button>
    </div>
    <div class="bg-slate-950 flex items-center justify-center max-h-[80vh] overflow-auto p-2">
      <img id="slfbc-lightbox-img" src="" alt="Enlarged event media" class="max-h-[78vh] w-auto object-contain">
    </div>
  </div>
</div>
