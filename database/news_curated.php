<?php

declare(strict_types=1);

/**
 * Curated, Deduplicated All-Time Official News Archive — Sri Lanka–France Business Council (SLFBC)
 * Strictly ordered latest-first (published_at DESC): December 2026 down to May 2019
 *
 * Verified Sources Scraped (All-Time):
 * - Official SLFBC Websites (https://www.slfbc.lk/index.php, events.php, gallery.php & https://slfbc.lk/en/news-events/, gallery/)
 * - Official SLFBC LinkedIn (all-time posts)
 * - Official SLFBC Facebook (all-time posts, Sep 2020 – Dec 2026)
 * - Official SLFBC Instagram @srilankafrance_bc (all 96 posts, Dec 2020 – Dec 2026)
 * - Official SLFBC TikTok @srilankafrance_bc (all 4 posts)
 * - National & International Press Coverage & Broadcast Media Dossier
 *
 * Categories:
 * 1 = Chamber Communiqués
 * 2 = Bilateral Delegations
 * 3 = Trade Policy & Advisory
 * 4 = Member News
 * 5 = Press & Media Coverage
 */

return [
    // 1. Dec 6, 2026 — Annual Wine Evening & Fashion Show 2026 (Flagship Recap)
    [
        'category_id' => 5,
        'title' => 'SLFBC & Modart International Host Annual Wine Evening and Fashion Show 2026 in Colombo',
        'slug' => 'slfbc-modart-international-annual-wine-evening-fashion-show-2026',
        'excerpt' => 'The Sri Lanka–France Business Council of The Ceylon Chamber of Commerce, in collaboration with Modart International Sri Lanka, convened diplomats, business leaders, and fashion creatives at Cinnamon Grand Colombo on November 26, 2026.',
        'content' => '<p>The Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce, in collaboration with Modart International Sri Lanka, hosted its flagship annual <strong>Wine Evening and Fashion Show</strong> on <strong>26 November 2026</strong> at Cinnamon Grand Colombo, bringing together diplomatic representatives, senior corporate leaders, sponsors, fashion enthusiasts, and industry professionals for an evening celebrating French-inspired craftsmanship, fine wines, and bilateral networking.</p>'
            . '<p>Graced by Chief Guest <strong>His Excellency Rémi Lambert</strong>, Ambassador of France to Sri Lanka and the Maldives, and led by SLFBC President <strong>Shaameel Mohideen</strong>, the evening underscored how cultural diplomacy and creative collaboration complement commercial agreements in building enduring ties between Sri Lanka and France.</p>'
            . '<h3>Runway Showcase: French Craftsmanship Meets Sri Lankan Talent</h3>'
            . '<p>A signature highlight of the evening was an exclusive haute couture runway presentation curated with Modart International Sri Lanka, featuring <strong>18 models showcasing original collections by 12 emerging designers</strong>. Drawing upon the design traditions of French fashion houses while infusing Sri Lankan colour, artistry, and handcrafted detailing, the showcase provided young designers with an international diplomatic and commercial stage.</p>'
            . '<h3>Partners, Sponsors &amp; Council Appreciation</h3>'
            . '<p>The Sri Lanka–France Business Council and Modart International Sri Lanka extended sincere gratitude to the corporate partners and sponsors whose support made the 2026 edition possible:</p>'
            . '<ul>'
            . '<li><strong>Platinum Sponsor:</strong> Teejay Lanka PLC</li>'
            . '<li><strong>Gold Sponsors:</strong> Air France–KLM (represented by Mack Air — John Keells Group), Havelock City Residences, and Mireka Seascape Dodanduwa</li>'
            . '<li><strong>Silver Sponsor:</strong> Hayleys Advantis</li>'
            . '<li><strong>Bronze Sponsors:</strong> Lion Royal, Michelin (Diesel &amp; Motor Engineering PLC — DIMO), Bogawantalawa Teas, and Peugeot by Carmart</li>'
            . '<li><strong>Official Partners:</strong> Pullman Colombo Downtown &amp; Pullman Resorts &amp; Spa / ALL Accor (Hotel Partners), TV Supreme (Media Partner), Emerging Media (Outdoor Media Partner), and Classic Travel — Expolanka Holdings (Travel Partner)</li>'
            . '</ul>',
        'cover_image' => 'assets/images/news/wine-evening-2026-runway-finale.jpg',
        'source_name' => 'Daily News, SLFBC LinkedIn & Modart International',
        'source_url' => 'https://dailynews.lk/2026/12/02/business/1054132/slfbc-ceylon-chamber-of-commerce-host-annual-wine-evening-and-fashion-show/',
        'video_url' => 'https://youtu.be/oxh3OM1JpKY',
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2026-runway-finale.jpg', 'caption' => 'Runway finale of the Modart International Sri Lanka & SLFBC Fashion Show 2026 at Cinnamon Grand Colombo.'],
            ['src' => 'assets/images/news/wine-evening-2026-stage-toast.jpg', 'caption' => 'Official Wine Evening toast on stage beneath the SLFBC and Modart International emblem.'],
            ['src' => 'assets/images/news/wine-evening-2026-couture-collage.jpg', 'caption' => 'Collections by 12 designers inspired by French fashion house craftsmanship and Sri Lankan artistry.'],
            ['src' => 'assets/images/news/wine-evening-2026-runway-crimson.jpg', 'caption' => 'Sculptural crimson evening ensemble presented on the Cinnamon Grand runway.'],
            ['src' => 'assets/images/news/wine-evening-2026-runway-shimmer.jpg', 'caption' => 'Contemporary couture look blending intricate surface work with classic French silhouettes.'],
            ['src' => 'assets/images/news/wine-evening-2026-event-poster.jpg', 'caption' => 'Official event visual for the 2026 Annual Wine Evening and Fashion Show.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Modart International',
                'title' => 'WINE EVENING & FASHION SHOW 2026 | An Evening of Fashion, Elegance & French Craftsmanship',
                'url' => 'https://youtu.be/oxh3OM1JpKY',
                'date' => 'Dec 6, 2026',
                'type' => 'video',
                'thumbnail' => 'assets/images/news/video-modart-highlights.jpg',
            ],
            [
                'outlet' => 'Daily News',
                'title' => 'SLFBC, Ceylon Chamber of Commerce host annual ‘Wine Evening and Fashion Show’',
                'url' => 'https://dailynews.lk/2026/12/02/business/1054132/slfbc-ceylon-chamber-of-commerce-host-annual-wine-evening-and-fashion-show/',
                'date' => 'Dec 2, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Colombo Times',
                'title' => 'Sri Lanka–France Business Council Hosts Fashion Show in Collaboration with Modart International Sri Lanka',
                'url' => 'https://colombotimes.net/sri-lanka-france-business-council-hosts-fashion-show-in-collaboration-with-modart-international-sri-lanka/',
                'date' => 'Nov 30, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Colombo Pulse',
                'title' => 'Sri Lanka–France Business Council Strengthens Cultural and Business Ties Through Fashion',
                'url' => 'https://colombopulse.com/2026/11/30/sri-lanka-france-business-council-strengthens-cultural-and-business-ties-through-fashion/',
                'date' => 'Nov 30, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'SLFBC Facebook',
                'title' => 'Official Mod’Art International & SLFBC Wine Evening 2026 Photo Album (+135 Photos)',
                'url' => 'https://www.facebook.com/SLFBC/posts/pfbid08P1HFh324RRjnozCKQc1PPdcw8G2id8kmCFevaTVrLRRRgR8jBjbt8VQCf8UDjyDl',
                'date' => 'Dec 1, 2026',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'SLFBC Instagram',
                'title' => 'Wine Evening & Fashion Show 2026 Official Instagram Highlight Reel',
                'url' => 'https://www.instagram.com/modart.srilanka/reel/Dgow5nuEc4m/',
                'date' => 'Dec 6, 2026',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Media Desk',
        'published_at' => '2026-12-06 18:00:00',
        'status' => 'published',
        'is_featured' => 1,
        'meta_title' => 'SLFBC & Modart International Host Annual Wine Evening & Fashion Show 2026 | SLFBC',
        'meta_description' => 'Official event recap, runway photo gallery, verified sponsor roster, highlight video, and press links from the SLFBC Annual Wine Evening & Fashion Show 2026 at Cinnamon Grand Colombo.',
    ],

    // 2. Dec 5, 2026 — Multi-Language Press & Society Spotlight
    [
        'category_id' => 5,
        'title' => 'Diplomatic & Society Spotlight: Extensive English, Sinhala and Tamil Media Coverage of Wine Evening 2026',
        'slug' => 'diplomatic-society-spotlight-multi-language-press-coverage-wine-evening-2026',
        'excerpt' => 'The Sun Society, Virakesari Tamil print edition, The Leader Sinhala business desk, Pulse (+314 photos), and Hi Online spotlighted the diplomatic and cultural resonance of SLFBC’s Annual Wine Evening & Fashion Show.',
        'content' => '<p>Following the successful staging of the Annual Wine Evening and Fashion Show at Cinnamon Grand Colombo on November 26, 2026, Sri Lanka’s leading English, Sinhala, and Tamil newsrooms as well as society and lifestyle platforms published extensive pictorial spreads and editorial reports celebrating Franco–Sri Lankan friendship.</p>'
            . '<p><strong>The Sun (Daily Mirror Society Edition)</strong> featured prominent guests, members of the diplomatic corps, and corporate executives gathered at the SLFBC and Modart International reception, highlighting the event’s role in celebrating French culture, fine wine, and high-value bilateral networking.</p>'
            . '<p>In the Tamil national press, <strong>Virakesari (Monday, November 30, 2026, Page B3)</strong> dedicated a full-page pictorial spread documenting SLFBC President Shaameel Mohideen welcoming French Ambassador H.E. Rémi Lambert, group portraits of the visiting French diplomatic delegation and Council office bearers, and runway highlights from the Modart International Sri Lanka showcase.</p>'
            . '<p>Meanwhile, <strong>The Leader</strong> published an in-depth Sinhala business report examining the economic significance of the evening, including growing Sri Lankan interest in French wines, Business France’s expanded engagement with 13 participating French companies, and corporate partner contributions. Lifestyle outlets <strong>Pulse</strong> (with a +314-photo event album) and <strong>Hi Online</strong> also shared dedicated social features.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2026-leadership-group.jpg',
        'source_name' => 'The Sun, Virakesari, The Leader & Pulse',
        'source_url' => 'https://www.thesun.lk/the_sun_society/Sri-Lanka-France-Business-Council-Hosts-Annual-Wine-Evening-and-Fashion-Show/563-306284',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2026-leadership-group.jpg', 'caption' => 'SLFBC President Shaameel Mohideen, H.E. Rémi Lambert, Ambassador of France, and diplomatic & council dignitaries.'],
            ['src' => 'assets/images/news/wine-evening-2026-virakesari-print.jpg', 'caption' => 'Virakesari full-page Tamil print pictorial feature published on Monday, November 30, 2026 (Page B3).'],
            ['src' => 'assets/images/news/wine-evening-2026-guests-backdrop.jpg', 'caption' => 'Distinguished guests and corporate partners at the SLFBC Wine Evening & Fashion Show media wall (via The Sun).'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'The Sun (Daily Mirror)',
                'title' => 'Sri Lanka-France Business Council Hosts Annual Wine Evening and Fashion Show',
                'url' => 'https://www.thesun.lk/the_sun_society/Sri-Lanka-France-Business-Council-Hosts-Annual-Wine-Evening-and-Fashion-Show/563-306284',
                'date' => 'Dec 5, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Virakesari',
                'title' => 'Full-Page Print Feature: SLFBC & Modart International Wine Evening and Fashion Show (Page B3)',
                'url' => '',
                'date' => 'Nov 30, 2026',
                'type' => 'print',
                'group' => 'print_social',
                'lang' => 'TA',
                'image' => 'assets/images/news/wine-evening-2026-virakesari-print.jpg',
            ],
            [
                'outlet' => 'The Leader',
                'title' => 'ශ්‍රී ලංකා - ප්‍රංශ වයින් හැන්දෑවෙන් දෙරටේ ආර්ථික සබඳතා ශක්තිමත් වෙයි (Wine Evening Strengthens Bilateral Economic Ties)',
                'url' => 'https://theleader.lk/business-news/sri-lanka-france-wine-evening-highlights-growing-bilateral-trade-and-business-tie',
                'date' => 'Nov 29, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'SI',
            ],
            [
                'outlet' => 'Pulse (Facebook Album)',
                'title' => 'Wine, Fashion & French Culture — Official Pulse Photo Album (+314 Photos)',
                'url' => 'https://www.facebook.com/SLFBC/posts/pfbid02vmwa6CofeqWSik9zDjfJ8bhBgUvvFpQX9gevXqsSDEvtmzgqjVKVScQMUQZEzunkl',
                'date' => 'Dec 3, 2026',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Hi Online',
                'title' => 'Hi Online Social Coverage — SLFBC Annual Wine Evening & Fashion Show 2026',
                'url' => 'https://lnkd.in/gFTqkg6g',
                'date' => 'Dec 4, 2026',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'Press Monitoring Desk',
        'published_at' => '2026-12-05 11:00:00',
        'status' => 'published',
        'is_featured' => 1,
        'meta_title' => 'Multi-Language Press & Society Coverage of SLFBC Wine Evening 2026 | SLFBC',
        'meta_description' => 'Pictorial and print press highlights from The Sun, Virakesari, The Leader, Pulse, and Hi Online covering the SLFBC Annual Wine Evening & Fashion Show 2026.',
    ],

    // 3. Dec 1, 2026 — SLFBC President Keynote on Trade, Investment & Creative Ties
    [
        'category_id' => 1,
        'title' => 'SLFBC Seeks Stronger Trade, Investment and Creative Industry Ties Between Sri Lanka and France',
        'slug' => 'slfbc-seeks-stronger-trade-investment-and-creative-industry-ties',
        'excerpt' => 'Addressing the Annual Wine Evening and Fashion Show, SLFBC President Shaameel Mohideen outlined the Council’s vision to expand Sri Lankan business access in Europe while positioning Sri Lanka for French investment, tourism, and creative partnerships.',
        'content' => '<p>The Sri Lanka–France Business Council is actively working to strengthen bilateral trade and investment while positioning Sri Lanka as an attractive destination for French investment and tourism, SLFBC President <strong>Shaameel Mohideen</strong> stated in his keynote address at the Council’s Annual Wine Evening and Fashion Show.</p>'
            . '<p>Organised in collaboration with Modart International Sri Lanka at Cinnamon Grand Colombo and attended by French Ambassador <strong>H.E. Rémi Lambert</strong> as Chief Guest, the event highlighted how cultural and creative collaboration accelerates commercial dialogue between the two nations.</p>'
            . '<blockquote>“Events such as these provide an opportunity to celebrate the cultural and creative dimensions of the relationship between Sri Lanka and France, while creating space for people from different sectors to connect. Successful business relationships are built not only through commercial agreements and formal meetings, but also through personal connections, mutual understanding and trust.” — Shaameel Mohideen, President, SLFBC</blockquote>'
            . '<h3>Combining French Design Heritage with Sri Lankan Manufacturing &amp; Talent</h3>'
            . '<p>Mohideen noted that France is internationally recognised for its leadership in fashion, design, craftsmanship, and cultural heritage, while Sri Lanka brings established strengths in hospitality, ethical apparel manufacturing, and emerging creative talent. Bridging these complementary capabilities creates tangible opportunities across fashion, design education, skills development, and the wider creative economy.</p>'
            . '<p>He congratulated Modart International Sri Lanka for nurturing young designers and preparing the next generation of fashion professionals, reiterating that SLFBC will continue serving as an active institutional conduit for bilateral investment, trade promotion, and cross-sector partnerships in France and the wider European market.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2026-stage-toast.jpg',
        'source_name' => 'Daily News',
        'source_url' => 'https://dailynews.lk/2026/12/01/business/1053924/sri-lanka-france-business-council-seeks-stronger-trade-investment-and-creative-industry-ties/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2026-president-address.jpg', 'caption' => 'SLFBC President Shaameel Mohideen delivering the presidential address at Cinnamon Grand Colombo.'],
            ['src' => 'assets/images/news/wine-evening-2026-stage-toast.jpg', 'caption' => 'Diplomatic and corporate leadership raising a toast to bilateral commercial partnerships.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Daily News',
                'title' => 'Sri Lanka–France Business Council seeks stronger trade, investment and creative industry ties',
                'url' => 'https://dailynews.lk/2026/12/01/business/1053924/sri-lanka-france-business-council-seeks-stronger-trade-investment-and-creative-industry-ties/',
                'date' => 'Dec 1, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'Daily News Business Desk',
        'published_at' => '2026-12-01 09:30:00',
        'status' => 'published',
        'is_featured' => 1,
        'meta_title' => 'SLFBC Seeks Stronger Trade, Investment & Creative Industry Ties | SLFBC',
        'meta_description' => 'SLFBC President Shaameel Mohideen outlines the Council’s bilateral trade, investment, tourism, and creative industry roadmap with France.',
    ],

    // 4. Nov 30, 2026 — French Ambassador Keynote
    [
        'category_id' => 2,
        'title' => 'French Ambassador Rémi Lambert Highlights Potential to Expand Sri Lanka–France Economic Ties',
        'slug' => 'french-ambassador-highlights-potential-expand-sri-lanka-france-economic-ties',
        'excerpt' => 'Speaking as Chief Guest at the SLFBC Annual Wine Evening, French Ambassador H.E. Rémi Lambert called for expanded multi-sector partnerships and future joint business missions with Business France International.',
        'content' => '<p>French Ambassador to Sri Lanka and the Maldives <strong>H.E. Rémi Lambert</strong> has underscored the strong potential to further deepen economic relations between Sri Lanka and France, calling for expanded corporate engagement and new bilateral partnerships across diverse high-growth sectors.</p>'
            . '<p>Addressing the Annual Wine Evening and Fashion Show organised by the Sri Lanka–France Business Council of The Ceylon Chamber of Commerce in collaboration with Modart International, the Ambassador affirmed that SLFBC plays a vital institutional role in advancing bilateral economic cooperation. Congratulating the newly elected President and 2026/27 Executive Committee, he expressed strong confidence in the Council’s momentum.</p>'
            . '<h3>French Art de Vivre &amp; Growing Wine Sector Engagement</h3>'
            . '<p>Commending the organisers and Modart International for bringing together French culture, creativity, and fashion, Ambassador Lambert observed that fashion and wine embody the French <em>art de vivre</em> — representing not only cultural heritage but major economic sectors rooted in craftsmanship, innovation, and excellence.</p>'
            . '<p>He highlighted rising interest in French wines in Sri Lanka, pointing to a recent Business France trade initiative that attracted <strong>13 French wine companies</strong> — a notable increase over prior years reflecting growing confidence among French producers in the Sri Lankan market.</p>'
            . '<h3>Upcoming Joint Business Missions with Business France</h3>'
            . '<p>Looking beyond lifestyle and creative industries, the Ambassador stressed substantial scope for bilateral cooperation across broader commercial sectors. He voiced hope for new joint business missions to Sri Lanka bringing together French enterprises based in both France and India in coordination with <strong>Business France International</strong>, assuring full support from the Embassy of France to transform emerging opportunities into lasting commercial partnerships.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2026-ambassador-keynote.jpg',
        'source_name' => 'Daily News',
        'source_url' => 'https://dailynews.lk/2026/11/30/business/1053647/french-ambassador-highlights-potential-to-expand-sri-lanka-france-economic-ties/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2026-ambassador-keynote.jpg', 'caption' => 'H.E. Rémi Lambert, Ambassador of France to Sri Lanka and the Maldives, delivering his keynote address.'],
            ['src' => 'assets/images/news/wine-evening-2026-vip-front-row.jpg', 'caption' => 'Ambassador Rémi Lambert seated alongside SLFBC President Shaameel Mohideen and senior council leaders.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Daily News',
                'title' => 'French Ambassador highlights potential to expand Sri Lanka-France economic ties',
                'url' => 'https://dailynews.lk/2026/11/30/business/1053647/french-ambassador-highlights-potential-to-expand-sri-lanka-france-economic-ties/',
                'date' => 'Nov 30, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'Diplomatic Correspondence Desk',
        'published_at' => '2026-11-30 10:00:00',
        'status' => 'published',
        'is_featured' => 1,
        'meta_title' => 'French Ambassador Highlights Potential to Expand Sri Lanka–France Economic Ties | SLFBC',
        'meta_description' => 'H.E. Rémi Lambert highlights growing Business France engagement and calls for new bilateral economic missions between France and Sri Lanka.',
    ],

    // 5. Nov 27, 2026 — Broadcast Television Coverage
    [
        'category_id' => 5,
        'title' => 'Newsfirst & Supreme TV Broadcast Interviews Spotlight Franco–Sri Lankan Business and Cultural Ties',
        'slug' => 'newsfirst-supreme-tv-broadcast-interviews-wine-evening-2026',
        'excerpt' => 'National television networks Newsfirst English and Supreme TV aired exclusive pre-event and post-event broadcast reports highlighting fashion diplomacy, executive networking, and SLFBC’s bilateral mission.',
        'content' => '<p>Leading Sri Lankan television networks <strong>Newsfirst English</strong> and <strong>Supreme TV</strong> provided comprehensive broadcast coverage of the Sri Lanka–France Business Council’s Annual Wine Evening and Fashion Show 2026, capturing both pre-event executive interviews and on-the-ground highlights from Cinnamon Grand Colombo.</p>'
            . '<p>In its post-event broadcast report, <em>“Sri Lanka And France Unite Through Fashion: Colombo Event Celebrates Culture And Business Ties”</em> (aired November 27, 2026), Newsfirst English profiled the diplomatic gathering, runway creations by Modart International Sri Lanka designers, and commentary from business leaders on how cultural showcases open new channels for commercial collaboration.</p>'
            . '<p>Ahead of the November 26 showcase, both <strong>Newsfirst English</strong> (<em>“News 1st Exclusive: Fashion, Networking and Franco-Sri Lankan Ties Take Centre Stage”</em>, November 21) and <strong>Supreme TV</strong> (<em>“Wine Evening &amp; Fashion Show 2026”</em>, November 16) hosted dedicated interview features introducing audiences to the collaboration between SLFBC and Modart International.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2026-vip-front-row.jpg',
        'source_name' => 'Newsfirst English & Supreme TV',
        'source_url' => 'https://youtu.be/GyD3LdnhmUU?si=TTl4bl0o3QhSvgGW',
        'video_url' => 'https://youtu.be/GyD3LdnhmUU?si=TTl4bl0o3QhSvgGW',
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2026-vip-front-row.jpg', 'caption' => 'Diplomatic and executive guests attending the November 26 evening covered by national broadcast networks.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Newsfirst English',
                'title' => 'Sri Lanka And France Unite Through Fashion: Colombo Event Celebrates Culture And Business Ties',
                'url' => 'https://youtu.be/GyD3LdnhmUU?si=TTl4bl0o3QhSvgGW',
                'date' => 'Nov 27, 2026',
                'type' => 'video',
                'thumbnail' => 'assets/images/news/video-newsfirst-fashion.jpg',
            ],
            [
                'outlet' => 'Newsfirst English',
                'title' => 'News 1st Exclusive: Fashion, Networking and Franco-Sri Lankan Ties Take Centre Stage',
                'url' => 'https://youtu.be/04MIPZPaZ-s',
                'date' => 'Nov 21, 2026',
                'type' => 'video',
                'thumbnail' => 'assets/images/news/video-newsfirst-exclusive.jpg',
            ],
            [
                'outlet' => 'Supreme TV',
                'title' => 'Wine Evening & Fashion Show 2026 — Television Feature',
                'url' => 'https://www.youtube.com/live/WGOLAuEBhWc?si=DLUcJWxOwZqtjqgZ',
                'date' => 'Nov 16, 2026',
                'type' => 'video',
                'thumbnail' => 'assets/images/news/video-supremetv-feature.jpg',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'Broadcast Media Archive',
        'published_at' => '2026-11-27 16:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Newsfirst & Supreme TV Interviews: SLFBC Wine Evening & Fashion Show 2026 | SLFBC',
        'meta_description' => 'Watch Newsfirst English and Supreme TV broadcast reports and interviews covering the SLFBC Annual Wine Evening & Fashion Show 2026.',
    ],

    // 6. Nov 23, 2026 — Pre-Event Press Conference & International Preview
    [
        'category_id' => 5,
        'title' => 'Paris Telegraph & Sri Lankan Business Press Preview Colombo’s French-Inspired Fashion and Fine Wine Evening',
        'slug' => 'paris-telegraph-sri-lankan-press-preview-wine-evening-2026',
        'excerpt' => 'Following the Ceylon Chamber media briefing led by SLFBC President Shaameel Mohideen and French Economic Counsellor Philippe Fouet, Paris Telegraph, Global CEO Magazine, and 11 Sri Lankan publications previewed the November 26 showcase.',
        'content' => '<p>Ahead of the 26 November 2026 showcase at Cinnamon Grand Colombo, the Sri Lanka–France Business Council convened an official media briefing at The Ceylon Chamber of Commerce with SLFBC President <strong>Shaameel Mohideen</strong>, French Economic Counsellor <strong>Philippe Fouet</strong> (Embassy of France in Sri Lanka), and representatives of <strong>Modart International Sri Lanka</strong>.</p>'
            . '<p>The announcement attracted wide national and international press attention, including coverage from France-based digital platform <strong>Paris Telegraph</strong> and <strong>Global CEO Magazine</strong> alongside eleven leading Sri Lankan business and news publications.</p>'
            . '<p>Across Sri Lanka, business and national newsrooms — including <strong>Ada Derana Biz</strong>, <strong>Lanka Business Online (LBO)</strong>, <strong>Daily Mirror</strong>, <strong>Sunday Times</strong>, <strong>The Island</strong>, <strong>LMD</strong>, <strong>Hiru News / Gold FM</strong>, <strong>Colombo Times</strong>, <strong>Colombo Pulse</strong>, and <strong>LankaTalks</strong> — previewed the collaboration as a signature fixture on Colombo’s business and cultural calendar.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2026-paris-telegraph.jpg',
        'source_name' => 'Paris Telegraph & National Press',
        'source_url' => 'https://paristelegraph.fr/colombo-fashion-wine-evening-november-26/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2026-press-briefing.jpg', 'caption' => 'Official pre-event media briefing with SLFBC President Shaameel Mohideen and Philippe Fouet, Economic Counsellor of the Embassy of France.'],
            ['src' => 'assets/images/news/wine-evening-2026-paris-telegraph.jpg', 'caption' => 'Paris Telegraph international feature artwork previewing the Colombo Wine Evening & Fashion Show.'],
            ['src' => 'assets/images/news/wine-evening-2026-event-poster.jpg', 'caption' => 'Official event invitation & programme poster issued by the SLFBC Secretariat.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Paris Telegraph',
                'title' => 'Colombo Fashion and Wine Evening Set for November 26',
                'url' => 'https://paristelegraph.fr/colombo-fashion-wine-evening-november-26/',
                'date' => 'Nov 23, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'FR/EN',
            ],
            [
                'outlet' => 'Colombo Pulse',
                'title' => 'Sri Lanka–France Business Council Announces Wine Evening and Fashion Show in Colombo',
                'url' => 'https://colombopulse.com/2026/11/24/sri-lanka-france-business-council-announces-wine-evening-and-fashion-show-in-colombo/',
                'date' => 'Nov 24, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Daily Mirror',
                'title' => 'Wine Evening and Fashion Show on November 26',
                'url' => 'https://www.dailymirror.lk/print/business/Wine-Evening-and-Fashion-Show-on-November-26/215-355442',
                'date' => 'Nov 21, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Ada Derana Biz',
                'title' => 'Colombo Prepares for an Evening of French-Inspired Fashion, Fine Wine This November',
                'url' => 'https://bizenglish.adaderana.lk/news/250427',
                'date' => 'Nov 19, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Lanka Business Online',
                'title' => 'Colombo Prepares for an Evening of French-Inspired Fashion, Fine Wine This November',
                'url' => 'https://www.lankabusinessonline.com/2026/11/19/colombo-prepares-for-an-evening-of-french-inspired-fashion-fine-wine-this-november/',
                'date' => 'Nov 19, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'LankaTalks',
                'title' => 'Colombo Prepares for an Evening of French-Inspired Fashion, Fine Wine This November',
                'url' => 'https://www.lankatalks.com/tag/modartinternational',
                'date' => 'Nov 19, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Colombo Pulse',
                'title' => 'Sri Lanka–France Business Council Announces November Wine Evening and Fashion Show',
                'url' => 'https://colombopulse.com/2026/11/17/sri-lanka-france-business-council-announces-november-wine-evening-and-fashion-show/',
                'date' => 'Nov 17, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Colombo Times',
                'title' => 'Colombo Prepares for an Evening of French-Inspired Fashion and Fine Wine',
                'url' => 'https://colombotimes.net/colombo-prepares-for-an-evening-of-french-inspired-fashion-and-fine-wine/',
                'date' => 'Nov 16, 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'The Island',
                'title' => 'Colombo Prepares for an Evening of French-Inspired Fashion, Fine Wine This November',
                'url' => 'https://island.lk/colombo-prepares-for-an-evening-of-french-inspired-fashion-fine-wine-this-november/',
                'date' => 'Nov 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Hiru News',
                'title' => 'French-inspired fashion and fine wine evening set for 26 Nov.',
                'url' => 'https://hirunews.lk/goldfmnews/502497/french-inspired-fashion-and-fine-wine-evening-set-for-26-nov',
                'date' => 'Nov 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'Sunday Times',
                'title' => 'Colombo Prepares for an Evening of French-Inspired Fashion, Fine Wine This November – SLFBC',
                'url' => 'https://sundaytimes.lk/online/business/Colombo-Prepares-for-an-Evening-of-French-Inspired-Fashion-Fine-Wine-This-November-Sri-Lanka-France-Business-Council/10-1152585',
                'date' => 'Nov 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'LMD',
                'title' => 'Evening of French-Inspired Fashion and Fine Wine',
                'url' => 'https://lmd.lk/evening-of-french-inspired-fashion/',
                'date' => 'Nov 2026',
                'type' => 'article',
                'group' => 'pre_event',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'International & National Press Desk',
        'published_at' => '2026-11-23 14:30:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Paris Telegraph & Sri Lankan Business Press Preview SLFBC Wine Evening 2026 | SLFBC',
        'meta_description' => 'Archive of 12 international and Sri Lankan pre-event press announcements and Ceylon Chamber briefing photos for the SLFBC Annual Wine Evening & Fashion Show 2026.',
    ],

    // 7. Nov 21, 2026 — Embassy of Sri Lanka in Paris Mobile Consular Service in Nice
    [
        'category_id' => 2,
        'title' => 'Sri Lanka Embassy in Paris Conducts Mobile Consular Outreach in Nice & Meets Mayor of Beausoleil',
        'slug' => 'sri-lanka-embassy-paris-mobile-consular-service-nice-beausoleil-2026',
        'excerpt' => 'Highlighting bilateral outreach in Southern France, Ambassador Sugeeshwara Gunaratna and Minister Himali Rathnaweera conducted a mobile consular service in Nice and met Beausoleil Mayor Gérard Spinelli.',
        'content' => '<p>On <strong>21 November 2026</strong>, the <strong>Embassy of Sri Lanka in Paris</strong> conducted a mobile consular service in <strong>Nice, France</strong>, serving the Sri Lankan diaspora and business community across Southern France and Monaco.</p>'
            . '<p>During the outreach, <strong>Gérard Spinelli</strong>, Mayor of Beausoleil, attended the session and held cordial discussions with <strong>H.E. Sugeeshwara Gunaratna</strong>, Ambassador of Sri Lanka to France, and <strong>Ms. Himali Rathnaweera</strong>, Minister (Consular), reinforcing local institutional goodwill between Southern France and Sri Lanka.</p>',
        'cover_image' => 'assets/images/news/nice-mobile-consular-2026.jpg',
        'source_name' => 'Embassy of Sri Lanka in France (via SLFBC LinkedIn)',
        'source_url' => 'https://www.linkedin.com/company/sri-lanka-france-business-council-slfbc/posts/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/nice-mobile-consular-2026.jpg', 'caption' => 'Embassy of Sri Lanka in Paris mobile consular outreach in Nice, Southern France (21 November 2026).'],
            ['src' => 'assets/images/news/nice-mobile-consular-2026-2.jpg', 'caption' => 'Mayor of Beausoleil Gérard Spinelli with Ambassador Sugeeshwara Gunaratna and Minister Himali Rathnaweera.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'Diplomatic Liaison Desk',
        'published_at' => '2026-11-21 15:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Sri Lanka Embassy in Paris Mobile Consular Service in Nice | SLFBC',
        'meta_description' => 'Embassy of Sri Lanka in Paris conducted a mobile consular service in Nice and engaged the Mayor of Beausoleil in November 2026.',
    ],

    // 8. Nov 5, 2026 — Virtual Meeting with Indo-French Chamber of Commerce & Industry (IFCCI)
    [
        'category_id' => 2,
        'title' => 'SLFBC Hosts Virtual Strategic Dialogue with Indo-French Chamber of Commerce & Industry (IFCCI)',
        'slug' => 'slfbc-virtual-trade-dialogue-indo-french-chamber-ifcci-2026',
        'excerpt' => 'On 5 November 2026, SLFBC President Shaameel Mohideen and Council leaders met virtually with Alexandre Paquot and Ashish Shukla of CCI France Inde (IFCCI) to advance regional Sri Lanka–France business relations.',
        'content' => '<p>On <strong>5 November 2026</strong>, the <strong>Sri Lanka–France Business Council (SLFBC)</strong> of The Ceylon Chamber of Commerce hosted a key virtual bilateral dialogue with leadership from <strong>CCI France Inde — the Indo-French Chamber of Commerce &amp; Industry (IFCCI)</strong> to strengthen the future of Sri Lanka–France economic relations across South Asia.</p>'
            . '<p>Led by SLFBC President <strong>Shaameel Mohideen</strong> alongside Executive Committee members and the Ceylon Chamber Secretariat, the session engaged <strong>Alexandre Paquot</strong> (Head of Business Support Services, IFCCI) and <strong>Ashish Shukla</strong> (Senior Trade Advisor, IFCCI).</p>'
            . '<h3>Advancing Regional French Corporate Engagement</h3>'
            . '<p>Discussions focused on creating structured pathways for French enterprises based across India and France to evaluate commercial expansion, joint ventures, and trade delegations to Sri Lanka in coordination with French regional business networks.</p>',
        'cover_image' => 'assets/images/news/ifcci-virtual-dialogue-2026.jpg',
        'source_name' => 'SLFBC LinkedIn, Facebook & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/Dfg2EfNIL-9/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/ifcci-virtual-dialogue-2026.jpg', 'caption' => 'Virtual strategic meeting on 5 November 2026 between SLFBC President Shaameel Mohideen, Council members, and IFCCI representatives Alexandre Paquot and Ashish Shukla.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'SLFBC Instagram',
                'title' => 'SLFBC Virtual Dialogue with CCI France Inde (IFCCI) — Official Post',
                'url' => 'https://www.instagram.com/srilankafrance_bc/p/Dfg2EfNIL-9/',
                'date' => 'Nov 8, 2026',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-11-05 15:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Holds Virtual Trade Dialogue with IFCCI (CCI France Inde) | SLFBC',
        'meta_description' => 'On 5 November 2026, SLFBC President Shaameel Mohideen and Council leaders held virtual talks with CCI France Inde (IFCCI) on regional French-Sri Lankan trade.',
    ],

    // 9. Oct 27, 2026 — SLFBC Monthly Executive Committee Meeting
    [
        'category_id' => 1,
        'title' => 'SLFBC Holds Monthly Executive Committee Meeting at The Ceylon Chamber of Commerce',
        'slug' => 'slfbc-monthly-executive-committee-meeting-october-2026',
        'excerpt' => 'The SLFBC Executive Committee convened on Tuesday, 27 October 2026 at The Ceylon Chamber of Commerce in Colombo alongside Embassy of France representatives to coordinate Q4 bilateral initiatives.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> held its monthly <strong>Executive Committee Meeting</strong> on <strong>Tuesday, 27 October 2026</strong> at The Ceylon Chamber of Commerce in Colombo, joined both in person and virtually by Committee members and representatives of the Embassy of France in Sri Lanka and the Maldives.</p>'
            . '<p>Chaired by President <strong>Shaameel Mohideen</strong>, the session reviewed final preparations for the Annual Wine Evening &amp; Fashion Show 2026, follow-up actions from the Council’s engagements with MEDEF International and the Embassy of Sri Lanka in Paris, and ongoing member trade facilitation priorities.</p>',
        'cover_image' => 'assets/images/news/exco-meeting-oct-2026.jpg',
        'source_name' => 'SLFBC LinkedIn, Facebook & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/DfCoUPED_yc/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/exco-meeting-oct-2026.jpg', 'caption' => 'SLFBC Monthly Executive Committee Meeting held on 27 October 2026 at The Ceylon Chamber of Commerce.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-10-27 16:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Monthly Executive Committee Meeting (October 2026) | SLFBC',
        'meta_description' => 'The SLFBC Executive Committee convened on 27 October 2026 at The Ceylon Chamber of Commerce to coordinate bilateral programmes.',
    ],

    // 10. Oct 22, 2026 — SLFBC Executive Committee Meets French Ambassador H.E. Rémi Lambert
    [
        'category_id' => 1,
        'title' => 'SLFBC Executive Committee Meets H.E. Rémi Lambert, Ambassador of France, & Senior Embassy Officials',
        'slug' => 'slfbc-committee-meets-french-ambassador-remi-lambert-2026',
        'excerpt' => 'The 2026/27 SLFBC Executive Committee met with Patron H.E. Rémi Lambert alongside Senior Embassy Officials Philippe Fouet, Imali Akarawita, and Mahmoud Gaballah at the French Residence in Colombo.',
        'content' => '<p>The 2026/27 Executive Committee of the <strong>Sri Lanka–France Business Council (SLFBC)</strong> met with <strong>H.E. Rémi Lambert</strong>, Ambassador of France to Sri Lanka and the Maldives and Patron of the Council, alongside Senior Embassy Officials <strong>Mr. Philippe Fouet</strong>, <strong>Ms. Imali Akarawita</strong>, and <strong>Mr. Mahmoud Gaballah</strong> at the official residence of the French Ambassador in Colombo.</p>'
            . '<p>Led by SLFBC President <strong>Shaameel Mohideen</strong> with Office Bearers, Executive Committee delegates, and the Ceylon Chamber Secretariat, the dialogue explored new avenues for bilateral trade, economic prospects, and deeper collaboration between French and Sri Lankan enterprises.</p>'
            . '<p>Ambassador Lambert welcomed the newly elected committee and reiterated the Embassy’s full institutional backing for SLFBC’s 2026/27 trade promotion, investor facilitation, and cultural showcase calendar.</p>',
        'cover_image' => 'assets/images/news/ambassador-remi-lambert-committee-2026.jpg',
        'source_name' => 'SLFBC Official Portal, LinkedIn & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/Deyb1icoHut/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/ambassador-remi-lambert-committee-2026.jpg', 'caption' => 'SLFBC 2026/27 Executive Committee with H.E. Rémi Lambert and Senior Embassy Officials at the French Residence in Colombo.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'SLFBC Instagram',
                'title' => 'SLFBC 2026/27 Committee Courtesy Call on H.E. Rémi Lambert',
                'url' => 'https://www.instagram.com/srilankafrance_bc/p/Deyb1icoHut/',
                'date' => 'Oct 22, 2026',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-10-22 10:30:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Committee Meets French Ambassador H.E. Rémi Lambert | SLFBC',
        'meta_description' => 'The 2026/27 SLFBC Executive Committee met with H.E. Rémi Lambert and Senior Embassy Officials at the French Residence in Colombo.',
    ],

    // 11. Oct 15, 2026 — Sri Lankan Ambassador to France Presents Letters of Credence to President Macron
    [
        'category_id' => 2,
        'title' => 'Ambassador of Sri Lanka to France H.E. Sugeeshwara Gunaratna Presents Letters of Credence in Paris',
        'slug' => 'ambassador-sugeeshwara-gunaratna-presents-letters-of-credence-france-2026',
        'excerpt' => 'Sri Lanka’s Ambassador to France H.E. Sugeeshwara Gunaratna formally presented his Letters of Credence to French President Emmanuel Macron at the Élysée Palace in Paris.',
        'content' => '<p><strong>H.E. Sugeeshwara Gunaratna</strong>, Ambassador of Sri Lanka to the French Republic and Permanent Delegate to UNESCO, formally presented his <strong>Letters of Credence</strong> to President of France <strong>Emmanuel Macron</strong> in Paris.</p>'
            . '<p>The Sri Lanka–France Business Council congratulated Ambassador Gunaratna on his formal accreditation, reaffirming close partnership between SLFBC and the Embassy of Sri Lanka in Paris to expand bilateral trade, investment promotion, tourism outreach, and cultural exchange.</p>',
        'cover_image' => 'assets/images/news/ambassador-credentials-paris-oct-2026.jpg',
        'source_name' => 'Embassy of France in Colombo (via SLFBC LinkedIn & Facebook)',
        'source_url' => 'https://www.linkedin.com/company/sri-lanka-france-business-council-slfbc/posts/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/ambassador-credentials-paris-oct-2026.jpg', 'caption' => 'H.E. Sugeeshwara Gunaratna presenting his Letters of Credence as Ambassador of Sri Lanka to France in Paris.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'Diplomatic Correspondence Desk',
        'published_at' => '2026-10-15 12:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Ambassador Sugeeshwara Gunaratna Presents Letters of Credence in Paris | SLFBC',
        'meta_description' => 'Sri Lanka’s Ambassador to France H.E. Sugeeshwara Gunaratna presented his Letters of Credence to the French President in October 2026.',
    ],

    // 12. Oct 2, 2026 — Virtual Meeting with H.E. Sugeeshwara Gunaratna & Prasadi Boomawalage
    [
        'category_id' => 2,
        'title' => 'SLFBC Virtual Meeting with H.E. Sugeeshwara Gunaratna, Ambassador of Sri Lanka to France',
        'slug' => 'slfbc-virtual-meeting-he-sugeeshwara-gunaratna-ambassador-sri-lanka-france',
        'excerpt' => 'SLFBC President Shaameel Mohideen and the Executive Committee met virtually with Ambassador H.E. Sugeeshwara Gunaratna and First Secretary (Commercial) Prasadi Boomawalage in Paris.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> of The Ceylon Chamber of Commerce convened a productive virtual meeting on <strong>2 October 2026</strong> with <strong>H.E. Sugeeshwara Gunaratna</strong>, Ambassador of Sri Lanka to France, and <strong>Ms. Prasadi Boomawalage</strong>, First Secretary (Commercial) at the Embassy of Sri Lanka in Paris.</p>'
            . '<p>Representing the Council were President <strong>Shaameel Mohideen</strong>, Vice President <strong>Husni Salieh</strong>, Honorary Treasurer <strong>Manura Wickramasinghe</strong>, Executive Committee delegates, and The Ceylon Chamber of Commerce Secretariat.</p>'
            . '<h3>Coordinating Commercial Diplomacy in Paris</h3>'
            . '<p>Both sides aligned on bilateral priorities across French outbound tourism promotion, Sri Lankan export diversification into the European Union, participation at major French trade fairs, and institutional support for SLFBC delegations visiting France.</p>',
        'cover_image' => 'assets/images/news/ambassador-sugeeshwara-virtual-2026.jpg',
        'source_name' => 'SLFBC Official Portal, LinkedIn & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/Dd_XKR1vLjL/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/ambassador-sugeeshwara-virtual-2026.jpg', 'caption' => 'Virtual meeting between the SLFBC Executive Committee, H.E. Sugeeshwara Gunaratna, and Ms. Prasadi Boomawalage (Embassy of Sri Lanka in Paris).'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-10-02 11:20:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Virtual Meeting with H.E. Sugeeshwara Gunaratna | SLFBC',
        'meta_description' => 'SLFBC President Shaameel Mohideen and Executive Committee engaged H.E. Sugeeshwara Gunaratna and First Secretary Prasadi Boomawalage on bilateral trade.',
    ],

    // 13. Sep 24, 2026 — Inaugural Virtual Engagement with MEDEF International
    [
        'category_id' => 3,
        'title' => 'SLFBC Holds Inaugural Virtual Engagement with MEDEF International',
        'slug' => 'slfbc-virtual-engagement-medef-mouvement-des-entreprises-de-france',
        'excerpt' => 'On 24 September 2026, SLFBC leadership convened at The Ceylon Chamber of Commerce boardroom for an inaugural virtual engagement with MEDEF International (Mouvement des Entreprises de France).',
        'content' => '<p>On <strong>24 September 2026</strong>, the <strong>Sri Lanka–France Business Council (SLFBC)</strong> held its inaugural virtual engagement with <strong>MEDEF International (Mouvement des Entreprises de France)</strong>, marking an important milestone in strengthening institutional links between the business communities of Sri Lanka and France.</p>'
            . '<p>Convening from The Ceylon Chamber of Commerce boardroom in Colombo alongside virtual participants in Colombo and Paris, SLFBC Executive Committee leaders discussed Sri Lanka’s improving investment environment, priority infrastructure and renewable energy pipelines, and structured B2B matchmaking with French enterprises.</p>'
            . '<p>The dialogue established a practical roadmap for ongoing institutional coordination, targeted sector briefings, and future high-level French corporate missions to Sri Lanka.</p>',
        'cover_image' => 'assets/images/news/medef-virtual-engagement-2026.jpg',
        'source_name' => 'SLFBC Official Portal, LinkedIn & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/Dd6Bxo9oOjf/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/medef-virtual-engagement-2026.jpg', 'caption' => 'SLFBC Executive Committee members at The Ceylon Chamber of Commerce during the inaugural virtual engagement with MEDEF International (24 September 2026).'],
            ['src' => 'assets/images/news/medef-virtual-engagement-2026-2.jpg', 'caption' => 'Virtual plenary session connecting Colombo and Paris business leaders across SLFBC and MEDEF International.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-09-24 14:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Inaugural Virtual Engagement with MEDEF International | SLFBC',
        'meta_description' => 'On 24 September 2026, SLFBC held its inaugural virtual engagement with MEDEF International to advance French-Sri Lankan investment and business matchmaking.',
    ],

    // 14. Aug 31, 2026 — First Post-AGM Committee Meeting with EDB & Department of Commerce
    [
        'category_id' => 3,
        'title' => 'SLFBC Convenes First Post-AGM Committee Meeting with EDB & Department of Commerce',
        'slug' => 'slfbc-first-post-agm-committee-meeting-edb-department-of-commerce-2026',
        'excerpt' => 'Following the 22nd AGM, SLFBC conducted its first 2026/27 Executive Committee meeting on 31 August 2026 at The Ceylon Chamber of Commerce with representatives from the Export Development Board (EDB) and Department of Commerce.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> successfully conducted its first Executive Committee Meeting following the 22nd Annual General Meeting on <strong>31 August 2026</strong> at <strong>The Ceylon Chamber of Commerce</strong> in Colombo.</p>'
            . '<p>The inaugural 2026/27 working session welcomed institutional representatives from the <strong>Sri Lanka Export Development Board (EDB)</strong> and the <strong>Department of Commerce</strong>, reinforcing public–private alignment on bilateral export promotion, EU market access, and trade policy advocacy.</p>'
            . '<p>Committee members mapped out the Council’s annual action plan covering diplomatic outreach, institutional partnerships with MEDEF and IFCCI, member engagement surveys, and flagship bilateral events.</p>',
        'cover_image' => 'assets/images/news/exco-edb-doc-aug-2026.jpg',
        'source_name' => 'SLFBC LinkedIn & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/Dd6A2wTIGEl/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/exco-edb-doc-aug-2026.jpg', 'caption' => 'SLFBC first Committee Meeting following the 22nd AGM on 31 August 2026 at The Ceylon Chamber of Commerce with EDB and Department of Commerce representatives.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-08-31 15:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC First Post-AGM Committee Meeting with EDB & Department of Commerce | SLFBC',
        'meta_description' => 'SLFBC convened its first 2026/27 Committee Meeting on 31 August 2026 with Export Development Board (EDB) and Department of Commerce participation.',
    ],

    // 15. Jul 23, 2026 — 22nd Annual General Meeting at Galle Face Hotel
    [
        'category_id' => 1,
        'title' => '22nd Annual General Meeting of the Sri Lanka–France Business Council Held at Galle Face Hotel',
        'slug' => '22nd-annual-general-meeting-slfbc-galle-face-hotel-2026',
        'excerpt' => 'The 22nd AGM of SLFBC convened on 23 July 2026 at Galle Face Hotel, Colombo with H.E. Rémi Lambert as Chief Guest, electing Shaameel Mohideen (Spillburg Holdings) as President alongside the 2026/27 Executive Committee.',
        'content' => '<p>The <strong>22nd Annual General Meeting (AGM)</strong> of the Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce was held on <strong>23 July 2026</strong> at the historic <strong>Galle Face Hotel, Colombo</strong>, graced by <strong>H.E. Rémi Lambert</strong>, Ambassador of France to Sri Lanka and the Maldives and Patron of the Council, as Chief Guest.</p>'
            . '<h3>Elected Office Bearers &amp; Executive Committee (2026/27)</h3>'
            . '<ul>'
            . '<li><strong>President:</strong> Shaameel Mohideen (Spillburg Holdings (Pvt) Ltd)</li>'
            . '<li><strong>Senior Vice President:</strong> Zafir Hashim (John Keells Holdings PLC)</li>'
            . '<li><strong>Vice President:</strong> Husni Salieh (Noyon Lanka (Pvt) Ltd)</li>'
            . '<li><strong>Honorary Treasurer:</strong> Manura Wickramasinghe (Puritas (Pvt) Ltd — Hayleys Group)</li>'
            . '<li><strong>Immediate Past President:</strong> Andre Fernando (MAC Holdings (Pvt) Ltd)</li>'
            . '<li><strong>Executive Committee:</strong> A. Baur &amp; Co. (Pvt) Ltd, Aitken Spence Travels (Pvt) Ltd, CEVA Logistics Lanka (Pvt) Ltd, Diesel &amp; Motor Engineering PLC (DIMO), and Universal Travel Bureau (Pvt) Ltd</li>'
            . '<li><strong>Honorary Members (Past Presidents):</strong> Senake Amerasinghe, Dilipan Tyagarajah, and Asanka Ratnayake</li>'
            . '<li><strong>Sub-Committee:</strong> International Distillers Ltd, Jayantha Premachandra Foundation, Maliban Healthcare (Pvt) Ltd, Marlbo Trading Company, Propylon One (Pvt) Ltd, and Web Lankan.Com (Pvt) Ltd</li>'
            . '</ul>'
            . '<p>The assembly reviewed bilateral achievements across trade facilitation, diplomatic engagement, tourism promotion, and cultural outreach, setting an ambitious agenda to expand French investor participation and Sri Lankan market access across Europe.</p>',
        'cover_image' => 'assets/images/news/agm-22nd-2026-cover.jpg',
        'source_name' => 'SLFBC Official Portal, Colombo Pulse & Global CEO Magazine',
        'source_url' => 'https://www.slfbc.lk/news3.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-22nd-2026-cover.jpg', 'caption' => 'Office bearers, diplomats, and corporate leaders at the 22nd Annual General Meeting of SLFBC at Galle Face Hotel, Colombo.'],
            ['src' => 'assets/images/news/agm-22nd-2026-1.jpg', 'caption' => 'Delegates and SLFBC members gathered at Galle Face Hotel for the 22nd Annual General Meeting.'],
            ['src' => 'assets/images/news/agm-22nd-2026-2.jpg', 'caption' => 'Formal proceedings of the 22nd AGM under the auspices of The Ceylon Chamber of Commerce.'],
            ['src' => 'assets/images/news/agm-22nd-2026-3.jpg', 'caption' => 'Executive leadership and Chief Guest H.E. Rémi Lambert during the AGM programme.'],
            ['src' => 'assets/images/news/agm-22nd-2026-4.jpg', 'caption' => 'Bilateral networking session following the election of the 2026/27 Executive Committee.'],
            ['src' => 'assets/images/news/agm-22nd-2026-5.jpg', 'caption' => 'SLFBC members and invited guests at the 22nd AGM reception in Colombo.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Colombo Pulse',
                'title' => 'Sri Lanka–France Business Council Elects Shaameel Mohideen as President',
                'url' => 'https://colombopulse.com/2026/07/27/sri-lanka-france-business-council-elects-shaameel-mohideen-as-president/',
                'date' => 'Jul 27, 2026',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-07-23 18:00:00',
        'status' => 'published',
        'is_featured' => 1,
        'meta_title' => '22nd Annual General Meeting of SLFBC at Galle Face Hotel (2026) | SLFBC',
        'meta_description' => 'Photo highlights and complete 2026/27 leadership roster from the 22nd Annual General Meeting of the Sri Lanka–France Business Council at Galle Face Hotel, Colombo.',
    ],

    // 16. Apr 9, 2026 — SLFBC Annual Members' Day 2026
    [
        'category_id' => 4,
        'title' => 'Sri Lanka–France Business Council Annual Members’ Day 2026 Hosted at the French Residence',
        'slug' => 'slfbc-annual-members-day-2026-french-ambassador-residence',
        'excerpt' => 'For the second consecutive year, French Ambassador H.E. Rémi Lambert graciously hosted SLFBC member companies and President Andre Fernando at his official residence on 9 April 2026.',
        'content' => '<p>For the second consecutive year, <strong>H.E. Rémi Lambert</strong>, Ambassador of France to Sri Lanka and the Maldives, graciously hosted the membership of the <strong>Sri Lanka–France Business Council (SLFBC)</strong> at his official residence in Colombo on <strong>9 April 2026</strong> for the Council’s Annual Members’ Day.</p>'
            . '<p>Joined by then-SLFBC President <strong>Andre Fernando</strong>, Executive Committee members, corporate leaders, and the French Economic and Press Sections of the Embassy of France in Colombo, the evening celebrated another productive year of Franco–Sri Lankan business collaboration.</p>'
            . '<p>Members’ Day serves as a signature annual forum for SLFBC corporate members to exchange market insights, welcome new enterprises into the Council network, and deepen direct partnerships across Sri Lanka–France trade, tourism, and investment corridors.</p>',
        'cover_image' => 'assets/images/news/members-day-2026-cover.jpg',
        'source_name' => 'SLFBC Official Portal & LinkedIn',
        'source_url' => 'https://www.slfbc.lk/news2.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/members-day-2026-cover.jpg', 'caption' => 'SLFBC Annual Members’ Day 2026 hosted by H.E. Rémi Lambert at the official residence of the Ambassador of France (9 April 2026).'],
            ['src' => 'assets/images/news/members-day-2026-2.jpg', 'caption' => 'Council members and diplomatic representatives networking during Members’ Day 2026.'],
            ['src' => 'assets/images/news/members-day-2026-3.jpg', 'caption' => 'Corporate leaders and SLFBC office bearers at the French Ambassador’s Residence.'],
            ['src' => 'assets/images/news/members-day-2026-4.jpg', 'caption' => 'Fellowship and bilateral business conversations at SLFBC Members’ Day 2026.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2026-04-09 18:30:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Annual Members’ Day 2026 at the French Residence | SLFBC',
        'meta_description' => 'Photo highlights from SLFBC Annual Members’ Day 2026 hosted by H.E. Rémi Lambert at the official residence of the Ambassador of France on 9 April 2026.',
    ],

    // 17. Feb 18, 2026 — Pathfinder Indian Ocean Security Conference (Maritime & EU Connectivity)
    [
        'category_id' => 3,
        'title' => 'French Ambassador H.E. Rémi Lambert Highlights Sri Lanka–France Maritime & EU Global Gateway Connectivity',
        'slug' => 'french-ambassador-remi-lambert-pathfinder-indian-ocean-connectivity-2026',
        'excerpt' => 'Addressing the Pathfinder Indian Ocean Security Conference, H.E. Rémi Lambert spotlighted French and EU maritime partnerships in Sri Lanka including CMA CGM, Orange Marine cableships with Colombo Dockyard, RCMS, and Expertise France.',
        'content' => '<p>Speaking at the <strong>Pathfinder Indian Ocean Security Conference</strong> in Colombo in February 2026, French Ambassador to Sri Lanka and the Maldives <strong>H.E. Rémi Lambert</strong> shared French and European Union perspectives on strategic connectivity and maritime resilience in the Indian Ocean.</p>'
            . '<h3>Key Bilateral Maritime &amp; Infrastructure Pillars Highlighted</h3>'
            . '<ul>'
            . '<li><strong>Maritime Training &amp; Security:</strong> French cooperation supporting the <strong>Regional Centre for Maritime Studies (RCMS)</strong>.</li>'
            . '<li><strong>Commercial Shipping &amp; Subsea Connectivity:</strong> Strategic industrial collaboration involving French leaders <strong>CMA CGM</strong> and <strong>Orange Marine</strong> alongside <strong>Colombo Dockyard PLC</strong> on specialized cableship engineering.</li>'
            . '<li><strong>EU Global Gateway:</strong> Sustainable infrastructure and green transition programmes implemented by <strong>Expertise France</strong> across Sri Lanka.</li>'
            . '</ul>',
        'cover_image' => 'assets/images/news/pathfinder-maritime-feb-2026.jpg',
        'source_name' => 'Embassy of France in Colombo (via SLFBC LinkedIn)',
        'source_url' => 'https://www.linkedin.com/company/sri-lanka-france-business-council-slfbc/posts/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/pathfinder-maritime-feb-2026.jpg', 'caption' => 'H.E. Rémi Lambert addressing the Pathfinder Indian Ocean Security Conference on Sri Lanka–France maritime and EU Global Gateway connectivity.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'Trade & Policy Desk',
        'published_at' => '2026-02-18 11:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'H.E. Rémi Lambert on Sri Lanka–France Maritime & EU Connectivity | SLFBC',
        'meta_description' => 'Ambassador Rémi Lambert highlights CMA CGM, Orange Marine, Colombo Dockyard, RCMS, and Expertise France Global Gateway projects at the Pathfinder Conference.',
    ],

    // 18. Dec 18, 2025 — France & EU Humanitarian Aid for Cyclone Ditwah Relief
    [
        'category_id' => 2,
        'title' => 'France & European Union Mobilize Humanitarian Aid for Cyclone Ditwah Relief in Sri Lanka',
        'slug' => 'france-eu-humanitarian-aid-cyclone-ditwah-sri-lanka-2025',
        'excerpt' => 'Demonstrating solidarity between France, the European Union, and Sri Lanka, French humanitarian relief supplies arrived in Sri Lanka as part of the EU’s coordinated mobilization for communities affected by Cyclone Ditwah.',
        'content' => '<p>In December 2025, <strong>French humanitarian aid</strong> arrived in Sri Lanka as part of the <strong>European Union’s</strong> coordinated emergency mobilization supporting communities impacted by <strong>Cyclone Ditwah</strong>.</p>'
            . '<p>The Sri Lanka–France Business Council commended the swift diplomatic and humanitarian solidarity extended by the Government of France, the Embassy of France in Colombo, and European Union partners in standing with Sri Lanka during recovery efforts.</p>',
        'cover_image' => 'assets/images/news/france-eu-ditwah-aid-dec-2025.jpg',
        'source_name' => 'Embassy of France in Colombo (via SLFBC LinkedIn)',
        'source_url' => 'https://www.linkedin.com/company/sri-lanka-france-business-council-slfbc/posts/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/france-eu-ditwah-aid-dec-2025.jpg', 'caption' => 'French and European Union humanitarian aid arriving in Sri Lanka for Cyclone Ditwah relief mobilization.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2025-12-18 10:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'France & EU Humanitarian Aid for Cyclone Ditwah Relief in Sri Lanka | SLFBC',
        'meta_description' => 'French humanitarian aid reached Sri Lanka as part of the European Union’s ongoing mobilization supporting communities affected by Cyclone Ditwah.',
    ],

    // 19. Nov 20, 2025 — Serge Betsen in Sri Lanka & Wine Evening 2025 (All-in-one deduplicated tour & gala recap)
    [
        'category_id' => 2,
        'title' => 'French Rugby Legend Serge Betsen Visits Sri Lanka & Highlights Annual Wine Evening & Fashion Show 2025',
        'slug' => 'serge-betsen-in-sri-lanka-slfbc-tourism-sport-fashion-culture-2025',
        'excerpt' => 'Endorsed by Sri Lanka Tourism and co-hosted with Mod’Art International, SLFBC welcomed French rugby icon Serge Betsen in November 2025 for coaching camps in Kandy and Colombo, heritage tours, and the Wine Evening & Fashion Show 2025 at Cinnamon Grand Colombo.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> of The Ceylon Chamber of Commerce spearheaded a landmark multi-day initiative in <strong>November 2025</strong> promoting Sri Lankan tourism and Franco–Sri Lankan cultural exchange through French rugby, haute fashion, fine wine, and heritage — officially endorsed by the <strong>Sri Lanka Tourism Promotion Bureau (SLTPB)</strong>.</p>'
            . '<p>Renowned French former international rugby star <strong>Serge Betsen</strong> — former Captain of <em>L’Équipe de France</em>, Biarritz Olympique, and London Wasps, celebrated as <em>“La Faucheuse”</em> — toured Sri Lanka from <strong>18 to 20 November 2025</strong>.</p>'
            . '<h3>Tour &amp; Gala Highlights (18–20 November 2025)</h3>'
            . '<ul>'
            . '<li><strong>Arrival &amp; Heritage Showcase (18 Nov):</strong> Welcome at Bandaranaike International Airport, Clove Beach Wadduwa, and a cultural tour of the historic <strong>Dutch Galle Fort</strong>.</li>'
            . '<li><strong>Kandy Heritage &amp; Day 1 Rugby Clinic (19 Nov):</strong> Visit to the Sacred Temple of the Tooth Relic followed by Day 1 rugby coaching clinics at <strong>Kandy Sports Club</strong>.</li>'
            . '<li><strong>Colombo Rugby Clinic &amp; French Community Brunch (20 Nov):</strong> Day 2 world-class rugby training at <strong>Havelock Sports Club</strong> (covered by ThePapare Rugby) and a special brunch hosted by <strong>La Maison de Colombo</strong> for the French community.</li>'
            . '<li><strong>Annual Wine Evening &amp; Fashion Show 2025 (20 Nov, Cinnamon Grand Colombo):</strong> Culminating evening featuring Serge Betsen as keynote speaker alongside a vibrant haute couture runway presentation by <strong>Mod’Art International Sri Lanka</strong>.</li>'
            . '</ul>'
            . '<h3>Media Launch &amp; Sponsors</h3>'
            . '<p>Launched at a press conference on <strong>24 October 2025</strong> with then-SLFBC President <strong>Andre Fernando</strong>, French Economic Counsellor <strong>Philippe Fouet</strong>, and Mod’Art MD <strong>Niroshani Leanage</strong>, the programme was supported by Platinum Sponsor <strong>MAC Holdings</strong>, Gold Sponsors <strong>Teejay, Mastercard, La Maison Colombo, See Lanka, Dialog, Lion Royal, and Michelin</strong>, Venue Partner <strong>Cinnamon Grand Colombo</strong>, Accommodation Partner <strong>Clove Beach Wadduwa</strong>, Ground Partners <strong>Antiquity Sri Lanka</strong> &amp; <strong>Legends &amp; Paradise</strong>, and media/event partners including <strong>Swarnavahini, EFM 88.3, Shree FM, Emerging Media, American Water, and Prishan Studios</strong>.</p>',
        'cover_image' => 'assets/images/news/serge-betsen-wine-evening-2025.jpg',
        'source_name' => 'SLFBC Official Portal, LinkedIn, Facebook, Instagram & TikTok',
        'source_url' => 'https://www.slfbc.lk/news1.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/serge-betsen-wine-evening-2025.jpg', 'caption' => 'French rugby icon Serge Betsen during his November 2025 Sri Lanka tour and Annual Wine Evening & Fashion Show 2025.'],
            ['src' => 'assets/images/news/serge-betsen-2025-cover.jpg', 'caption' => 'Media Launch Press Conference (24 October 2025): Niroshani Leanage (MD, Mod’Art International Sri Lanka), Andre Fernando (President, SLFBC), and Philippe Fouet (Economic Counsellor, Embassy of France).'],
            ['src' => 'assets/images/news/serge-betsen-2025-poster.jpg', 'caption' => 'Official event visual for the Serge Betsen in Sri Lanka tourism, sport, and cultural programme.'],
            ['src' => 'assets/images/news/serge-betsen-2025-arrival.jpg', 'caption' => 'Arrival of Serge Betsen at Clove Beach Wadduwa on 18 November 2025.'],
            ['src' => 'assets/images/news/serge-betsen-2025-1.jpg', 'caption' => 'Tour highlights from the SLFBC Serge Betsen Sri Lanka programme.'],
            ['src' => 'assets/images/news/serge-betsen-2025-2.jpg', 'caption' => 'Youth and club rugby coaching clinics in Kandy and Colombo.'],
            ['src' => 'assets/images/news/serge-betsen-2025-3.jpg', 'caption' => 'Tourism, sport, and fashion showcase highlights organised by SLFBC and Mod’Art International.'],
            ['src' => 'assets/images/news/serge-betsen-2025-4.jpg', 'caption' => 'Diplomats, sponsors, and guests celebrating Franco–Sri Lankan ties with Serge Betsen.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'SLFBC Instagram Reel',
                'title' => 'French Wine Evening 2025 Rewind — Serge Betsen & Mod’Art International',
                'url' => 'https://www.instagram.com/modart.srilanka/reel/DRgUr60ij16/',
                'date' => 'Nov 26, 2025',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'SLFBC TikTok',
                'title' => 'An Evening with Serge Betsen — Wine & High Fashion Fusion Showcase',
                'url' => 'https://www.tiktok.com/@srilankafrance_bc/video/7565738730091269397',
                'date' => 'Oct 27, 2025',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'SLFBC TikTok',
                'title' => 'Serge Betsen Youth & Club Rugby Training Camps in Sri Lanka',
                'url' => 'https://www.tiktok.com/@srilankafrance_bc/video/7564443748583705863',
                'date' => 'Nov 2025',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
            [
                'outlet' => 'SLFBC TikTok',
                'title' => 'Meet Serge Betsen — The Legend Behind the Name (“La Faucheuse”)',
                'url' => 'https://www.tiktok.com/@srilankafrance_bc/video/7562901441849920776',
                'date' => 'Nov 2025',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Secretariat',
        'published_at' => '2025-11-20 19:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Serge Betsen Visits Sri Lanka & Wine Evening 2025 — SLFBC | SLFBC',
        'meta_description' => 'Full highlights, Kandy & Colombo rugby clinics, press conference, photos, and social links from SLFBC’s November 2025 Serge Betsen & Wine Evening initiative.',
    ],

    // 20. Jul 8, 2025 — 21st Annual General Meeting
    [
        'category_id' => 1,
        'title' => '21st Annual General Meeting of the Sri Lanka–France Business Council',
        'slug' => '21st-annual-general-meeting-slfbc-2025',
        'excerpt' => 'Held on 8 July 2025 at The Ceylon Chamber of Commerce with H.E. Rémi Lambert, Ambassador of France, as Chief Guest, reviewing bilateral trade expansion and electing the 2025/26 Executive Committee.',
        'content' => '<p>The <strong>21st Annual General Meeting</strong> of the Sri Lanka–France Business Council (SLFBC) was held on <strong>8 July 2025</strong> at <strong>The Ceylon Chamber of Commerce</strong> in Colombo.</p>'
            . '<p><strong>H.E. Rémi Lambert</strong>, Ambassador of France to Sri Lanka and the Maldives, graced the occasion as Chief Guest, commending the Council’s active role in promoting French–Sri Lankan trade, tourism, and investment ties.</p>'
            . '<p>For the 2025/26 term, <strong>Andre Fernando</strong> (MAC Group / MAC Supply Chain Solutions) served as President, supported by Senior Vice President <strong>Jonathan Suppiah</strong> (Inter Air Sea and Logistics (Pvt) Ltd) and Vice President <strong>Shaameel Mohideen</strong> (Spillburg Holdings (Pvt) Ltd), alongside Executive Committee representatives from leading bilateral corporates.</p>',
        'cover_image' => 'assets/images/news/agm-21st-2025-cover.jpg',
        'source_name' => 'SLFBC Official Portal, Facebook & Instagram',
        'source_url' => 'https://www.slfbc.lk/events.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-21st-2025-cover.jpg', 'caption' => '21st Annual General Meeting of the Sri Lanka–France Business Council at The Ceylon Chamber of Commerce (8 July 2025).'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2025-07-08 17:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => '21st Annual General Meeting of SLFBC (July 2025) | SLFBC',
        'meta_description' => 'The 21st Annual General Meeting of the Sri Lanka–France Business Council was held on 8 July 2025 at The Ceylon Chamber of Commerce with H.E. Rémi Lambert as Chief Guest.',
    ],

    // 21. May 20, 2025 — Interactive Session with Estelle David (Director, Business France) & Expertise France
    [
        'category_id' => 3,
        'title' => 'Interactive Session with Estelle David, Director of Business France, and Expertise France',
        'slug' => 'interactive-session-estelle-david-business-france-expertise-france-2025',
        'excerpt' => 'SLFBC hosted Estelle David, Director of Business France, for an interactive business dialogue featuring an Expertise France briefing on its Green Recovery Facility and CIRCULAR programmes in Sri Lanka.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> was honoured to host <strong>Estelle David</strong>, Director of <strong>Business France</strong>, for an interactive session with Sri Lankan and French corporate members in Colombo.</p>'
            . '<p>The programme featured an in-depth presentation by <strong>Expertise France</strong> outlining its active technical cooperation and sustainability projects in Sri Lanka, specifically the <strong>Green Recovery Facility</strong> and the <strong>CIRCULAR</strong> programme.</p>'
            . '<p>Participating SLFBC member enterprises engaged directly with French trade and development officials on green transition financing, circular economy opportunities, and commercial matchmaking supported by Business France across South Asia.</p>',
        'cover_image' => 'assets/images/news/estelle-david-business-france-2025.jpg',
        'source_name' => 'SLFBC Official Portal',
        'source_url' => 'https://www.slfbc.lk/events.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/estelle-david-business-france-2025.jpg', 'caption' => 'Interactive session hosted by SLFBC with Estelle David, Director of Business France, and Expertise France officials.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2025-05-20 15:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Interactive Session with Estelle David (Business France) & Expertise France | SLFBC',
        'meta_description' => 'SLFBC hosted Business France Director Estelle David alongside Expertise France for a briefing on Green Recovery Facility and CIRCULAR projects.',
    ],

    // 22. Apr 20, 2025 — SLFBC Members' Day 2025 Hosted by H.E. Rémi Lambert
    [
        'category_id' => 4,
        'title' => 'SLFBC Annual Members’ Day 2025 Hosted by French Ambassador H.E. Rémi Lambert',
        'slug' => 'slfbc-members-day-2025-hosted-by-french-ambassador-remi-lambert',
        'excerpt' => 'In April 2025, newly appointed Ambassador of France to Sri Lanka H.E. Rémi Lambert graciously hosted SLFBC’s annual Members’ Day at his official residence in Colombo.',
        'content' => '<p>In <strong>April 2025</strong>, the Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce held its annual <strong>Members’ Day</strong>, graciously hosted by the newly appointed Ambassador of France to Sri Lanka and the Maldives, <strong>H.E. Rémi Lambert</strong>, at his official residence in Colombo.</p>'
            . '<p>The evening marked Ambassador Lambert’s first Members’ Day reception with the Council, offering Sri Lankan and French business leaders an opportunity to welcome the new Patron, strengthen member-to-member connections, and explore fresh avenues for bilateral commercial growth.</p>',
        'cover_image' => 'assets/images/news/members-day-2025-cover.jpg',
        'source_name' => 'SLFBC Official Portal',
        'source_url' => 'https://www.slfbc.lk/events.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/members-day-2025-cover.jpg', 'caption' => 'SLFBC Annual Members’ Day (April 2025) hosted by H.E. Rémi Lambert at the French Ambassador’s official residence in Colombo.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2025-04-20 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Annual Members’ Day 2025 Hosted by H.E. Rémi Lambert | SLFBC',
        'meta_description' => 'Newly appointed French Ambassador H.E. Rémi Lambert hosted the April 2025 SLFBC Annual Members’ Day at his official residence in Colombo.',
    ],

    // 23. Sep 3, 2024 — SLFBC & ECCSL Wine Evening 2024 at Galle Face Hotel
    [
        'category_id' => 4,
        'title' => 'SLFBC & ECCSL Host Annual Wine Evening 2024 at Galle Face Hotel',
        'slug' => 'slfbc-eccsl-annual-wine-evening-2024-galle-face-hotel',
        'excerpt' => 'Organised jointly by the European Chamber of Commerce of Sri Lanka (ECCSL) and SLFBC in collaboration with the French Embassy, Wine Evening 2024 brought French wine tasting, fashion, and live music to the Galle Face Hotel Grand Ballroom.',
        'content' => '<p>On <strong>3 September 2024</strong>, the <strong>Sri Lanka–France Business Council (SLFBC)</strong> and the <strong>European Chamber of Commerce of Sri Lanka (ECCSL)</strong>, in collaboration with the <strong>Embassy of France in Sri Lanka and the Maldives</strong>, hosted <strong>Wine Evening 2024</strong> at the Grand Ballroom of the <strong>Galle Face Hotel, Colombo</strong>.</p>'
            . '<p>An elegant soirée celebrating French culture, fine wines, and bilateral camaraderie, the evening featured curated French wine tastings, a runway fashion showcase, culinary delights, live music, and raffle draws, supported by Platinum Sponsor <strong>Teejay</strong> and Gold Sponsor <strong>Noyon</strong>.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2024-poster.jpg',
        'source_name' => 'SLFBC Facebook',
        'source_url' => 'https://www.facebook.com/SLFBC/posts/pfbid02WVEvjE7rTJuBoCJKdu153vegyorYatnqGpxsrSnQdwhJ6iLqeP1fdF1WvHWUq2asl',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2024-poster.jpg', 'caption' => 'Official invitation poster for Wine Evening 2024 at the Galle Face Hotel Grand Ballroom (3 September 2024).'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2024-09-03 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC & ECCSL Annual Wine Evening 2024 at Galle Face Hotel | SLFBC',
        'meta_description' => 'Wine Evening 2024 was held on 3 September 2024 at the Galle Face Hotel Grand Ballroom by ECCSL, SLFBC, and the Embassy of France.',
    ],

    // 24. Jul 25, 2024 — 20th Annual General Meeting
    [
        'category_id' => 1,
        'title' => '20th Annual General Meeting of the Sri Lanka–France Business Council',
        'slug' => '20th-annual-general-meeting-slfbc-2024',
        'excerpt' => 'The 20th AGM of SLFBC was held on 25 July 2024 at Hilton Colombo Residences, graced by Mrs. Marie-Noëlle Duris, Chargé d’Affaires a.i. of the Embassy of France, as Chief Guest.',
        'content' => '<p>The <strong>20th Annual General Meeting</strong> of the Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce was held on <strong>25 July 2024</strong> at <strong>Hilton Colombo Residences, Colombo 02</strong>.</p>'
            . '<p><strong>Mrs. Marie-Noëlle Duris</strong>, Chargé d’Affaires a.i. of the Embassy of France in Sri Lanka and the Maldives, graced the milestone 20th AGM as Chief Guest, addressing corporate members on two decades of institutional Franco–Sri Lankan business partnership and ongoing bilateral economic cooperation.</p>'
            . '<p>Member enterprises elected the 2024/25 Executive Committee to guide Council initiatives across trade facilitation, investor engagement, and diplomatic collaboration.</p>',
        'cover_image' => 'assets/images/news/agm-20th-2024-cover.jpg',
        'source_name' => 'SLFBC Official Portal',
        'source_url' => 'https://www.slfbc.lk/events.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-20th-2024-cover.jpg', 'caption' => '2024/25 Executive Committee and Mrs. Marie-Noëlle Duris, Chargé d’Affaires a.i. of the Embassy of France, at the 20th Annual General Meeting at Hilton Colombo Residences.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2024-07-25 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => '20th Annual General Meeting of SLFBC (July 2024) | SLFBC',
        'meta_description' => 'The 20th Annual General Meeting of SLFBC was held on 25 July 2024 at Hilton Colombo Residences with Mrs. Marie-Noëlle Duris as Chief Guest.',
    ],

    // 25. May 26, 2024 — In Memoriam: H.E. Jean-François Pactet
    [
        'category_id' => 1,
        'title' => 'In Memoriam: SLFBC Pays Tribute to H.E. Jean-François Pactet, Ambassador of France to Sri Lanka',
        'slug' => 'in-memoriam-he-jean-francois-pactet-ambassador-france-sri-lanka-2024',
        'excerpt' => 'The Sri Lanka–France Business Council expressed profound sorrow on the passing of Patron H.E. Jean-François Pactet, honouring his enduring contributions to Franco–Sri Lankan relations.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> expressed its deepest sorrow upon learning of the passing of <strong>His Excellency Jean-François Pactet</strong>, Ambassador of France to Sri Lanka and the Maldives and Patron of the Council, in May 2024.</p>'
            . '<blockquote>“We at the Sri Lanka–France Business Council are deeply saddened to learn of the passing of His Excellency, Jean-François Pactet, Ambassador of France to Sri Lanka and the Maldives. We extend our heartfelt condolences to his family, friends and colleagues during this difficult time. His contributions to strengthening the relationship between Sri Lanka and France will always be remembered.” — Sri Lanka–France Business Council</blockquote>'
            . '<p>Throughout his tenure in Colombo from November 2022, Ambassador Pactet was a warm, steadfast advocate for bilateral economic cooperation, cultural diplomacy, and Sri Lanka’s economic recovery.</p>',
        'cover_image' => 'assets/images/news/gala-fashion-night-2023-pactet.jpg',
        'source_name' => 'SLFBC Facebook',
        'source_url' => 'https://www.facebook.com/SLFBC/posts/pfbid0fB8wto1FDvjAadMVmERk7StJU1LjiPR1LcKY9xjgAkA12mem73ZM8fVJMWbVbGhRl',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/gala-fashion-night-2023-pactet.jpg', 'caption' => 'The late H.E. Jean-François Pactet, Ambassador of France to Sri Lanka and the Maldives, addressing an SLFBC & Modart International gathering in Colombo.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2024-05-26 12:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'In Memoriam: H.E. Jean-François Pactet | SLFBC',
        'meta_description' => 'Official SLFBC condolence statement honouring the late H.E. Jean-François Pactet, Ambassador of France to Sri Lanka and the Maldives.',
    ],

    // 26. Mar 3, 2024 — SLASSCOM & SLFBC Sign Strategic MOU
    [
        'category_id' => 3,
        'title' => 'SLASSCOM & SLFBC Sign Memorandum of Understanding to Boost Sri Lanka–France Tech & Innovation Ties',
        'slug' => 'slasscom-slfbc-sign-mou-enhance-bilateral-tech-innovation-cooperation-2024',
        'excerpt' => 'SLASSCOM and the Sri Lanka–France Business Council signed a landmark MOU focused on advancing bilateral trade, market access, startup collaboration, and investments in knowledge and innovation solutions.',
        'content' => '<p>The <strong>Sri Lanka Association for Software and Services Companies (SLASSCOM)</strong> and the <strong>Sri Lanka–France Business Council (SLFBC)</strong> signed a strategic <strong>Memorandum of Understanding (MOU)</strong> in March 2024 with a central focus on advancing trade, facilitating market access, and encouraging investments in knowledge and innovation solutions between Sri Lanka and France.</p>'
            . '<h3>Key Areas of Cooperation</h3>'
            . '<p>Signed under the leadership of SLASSCOM Chairman <strong>Jehan Perinpanayagam</strong> and SLFBC President <strong>Ashiq Lafir</strong>, the partnership establishes frameworks for promoting joint ventures, facilitating academic and talent exchanges, and connecting Sri Lanka’s technology ecosystem with French enterprises and European innovation hubs.</p>',
        'cover_image' => 'assets/images/news/agm-19th-2023-exco.jpg',
        'source_name' => 'Ada Derana Biz, Daily FT & SLFBC Facebook',
        'source_url' => 'https://www.facebook.com/SLFBC/posts/pfbid02rS6xn62Ug3VFMaFASME4MTJ8rest6Q6PdubtrVJQ9WcvWhmuCJVd3S47j53DhCnkl',
        'video_url' => null,
        'gallery_images' => null,
        'press_links' => json_encode([
            [
                'outlet' => 'SLFBC Facebook',
                'title' => 'SLASSCOM and Sri Lanka–France Business Council Join Forces to Enhance Bilateral Cooperation',
                'url' => 'https://www.facebook.com/SLFBC/posts/pfbid02rS6xn62Ug3VFMaFASME4MTJ8rest6Q6PdubtrVJQ9WcvWhmuCJVd3S47j53DhCnkl',
                'date' => 'Mar 3, 2024',
                'type' => 'social',
                'group' => 'print_social',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'Trade & Innovation Desk',
        'published_at' => '2024-03-03 08:10:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLASSCOM & SLFBC Sign MOU for Tech & Innovation Cooperation | SLFBC',
        'meta_description' => 'SLASSCOM and SLFBC signed an MOU in March 2024 to advance bilateral trade, startup collaboration, and knowledge & innovation investments between Sri Lanka and France.',
    ],

    // 27. Oct 6, 2023 — Gala Fashion Night & French Residence Cocktail Reception (75th Diplomatic Anniversary)
    [
        'category_id' => 4,
        'title' => '‘The Gala Fashion Night’ & French Residence Reception Celebrate 75 Years of Sri Lanka–France Diplomatic Ties',
        'slug' => 'gala-fashion-night-french-residence-reception-75th-anniversary-2023',
        'excerpt' => 'Organised by Modart International and SLFBC at Hilton Colombo, ‘The Gala Fashion Night’ celebrated 75 years of Sri Lanka–France diplomatic relations, followed by an exclusive cocktail reception hosted by H.E. Jean-François Pactet on 6 October 2023.',
        'content' => '<p>In October 2023, the <strong>International Academy of Fashion — Modart International Sri Lanka</strong> together with the <strong>Sri Lanka–France Business Council (SLFBC)</strong> presented <strong>“The Gala Fashion Night”</strong> at <strong>Hilton Colombo</strong> in celebration of the <strong>75th anniversary of diplomatic relations between Sri Lanka and France</strong>.</p>'
            . '<p>Following the runway showcase, <strong>H.E. Monsieur Jean-François Pactet</strong>, Ambassador of France to Sri Lanka and the Maldives, hosted an exclusive cocktail reception at the <strong>French Ambassador’s Residence on 6 October 2023</strong> to celebrate the designers, organisers, SLFBC leadership including Vice President <strong>Geeshan Wijenayake</strong>, and Modart Managing Director <strong>Niroshani Leanage</strong>.</p>',
        'cover_image' => 'assets/images/news/gala-fashion-night-2023-pactet.jpg',
        'source_name' => 'SLFBC Facebook',
        'source_url' => 'https://www.facebook.com/SLFBC/posts/pfbid0E9QaqVg2ZgXvHAxsAL5dXfq5vLriHfvkTcuB5sKWr9GSGiTWt1Asx38BFWLaX3G9l',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/gala-fashion-night-2023-pactet.jpg', 'caption' => 'H.E. Jean-François Pactet speaking at ‘The Gala Fashion Night’ co-hosted by Modart International and SLFBC celebrating 75 years of Sri Lanka–France diplomatic relations.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2023-10-06 19:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Gala Fashion Night & French Residence Reception — 75th Anniversary | SLFBC',
        'meta_description' => 'Modart International and SLFBC hosted The Gala Fashion Night at Hilton Colombo and a French Residence reception celebrating 75 years of Sri Lanka–France ties.',
    ],

    // 28. Jul 28, 2023 — 19th Annual General Meeting & 2023/24 Executive Committee
    [
        'category_id' => 1,
        'title' => '19th Annual General Meeting Elects Ashiq Lafir as President & 2023/24 Executive Committee',
        'slug' => '19th-annual-general-meeting-networking-session-slfbc-2023',
        'excerpt' => 'At the 19th AGM graced by Chief Guest H.E. Jean-François Pactet, Ashiq Lafir (CEO, MAS Noyon Lanka) was elected President alongside Vice Presidents Andre Fernando and Geeshan Wijenayake.',
        'content' => '<p>The Executive Committee for the <strong>2023/24</strong> term of the <strong>Sri Lanka–France Business Council (SLFBC)</strong> of The Ceylon Chamber of Commerce was elected at the Council’s <strong>19th Annual General Meeting &amp; Networking Session</strong> in July 2023.</p>'
            . '<p><strong>H.E. Jean-François Pactet</strong>, Ambassador of France to Sri Lanka and the Maldives, graced the occasion as Chief Guest, addressing corporate leaders on bilateral economic resilience and French technical cooperation.</p>'
            . '<h3>2023/24 Office Bearers</h3>'
            . '<ul>'
            . '<li><strong>President:</strong> Ashiq Lafir (CEO, MAS Noyon Lanka)</li>'
            . '<li><strong>Vice Presidents:</strong> Andre Fernando and Geeshan Wijenayake</li>'
            . '<li><strong>Secretary:</strong> Niroshini Sivagananathan (The Ceylon Chamber of Commerce)</li>'
            . '</ul>',
        'cover_image' => 'assets/images/news/agm-19th-2023-exco.jpg',
        'source_name' => 'SLFBC Official Portal & Facebook',
        'source_url' => 'https://www.slfbc.lk/events.php',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-19th-2023-exco.jpg', 'caption' => '2023/24 Executive Committee elected at the 19th AGM of SLFBC with President Ashiq Lafir, Chief Guest H.E. Jean-François Pactet, and Vice Presidents Andre Fernando and Geeshan Wijenayake.'],
            ['src' => 'assets/images/news/agm-19th-2023-cover.jpg', 'caption' => '19th Annual General Meeting & Networking Session highlights.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2023-07-28 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => '19th Annual General Meeting of SLFBC (2023/24) | SLFBC',
        'meta_description' => 'Highlights from the 19th Annual General Meeting of SLFBC electing Ashiq Lafir as President with H.E. Jean-François Pactet as Chief Guest.',
    ],

    // 29. Feb 16, 2023 — Wine Evening 2023 at Galle Face Hotel
    [
        'category_id' => 4,
        'title' => 'SLFBC, Ceylon Chamber & ECCSL Host Wine Evening 2023 at The Galle Face Hotel',
        'slug' => 'slfbc-wine-evening-2023-fine-tasting-celebration',
        'excerpt' => 'Held on 16 February 2023 at The Galle Face Hotel, Colombo, Wine Evening 2023 invited diplomats and corporate members to savour fine French wines, Modart fashion, and bilateral networking.',
        'content' => '<p>On <strong>16 February 2023</strong>, the <strong>Sri Lanka–France Business Council (SLFBC)</strong> in association with <strong>The Ceylon Chamber of Commerce</strong>, the <strong>European Chamber of Commerce of Sri Lanka (ECCSL)</strong>, the <strong>Embassy of France</strong>, and <strong>Modart International</strong> hosted <strong>Wine Evening 2023</strong> at <strong>The Galle Face Hotel, Colombo</strong>.</p>'
            . '<p>Inviting guests to <em>“Savor the Flavors of Wine &amp; Fashion — Join us for a Night of Fine Tasting and Celebration,”</em> the evening blended fine French wines with fashion and executive networking, supported by Platinum Sponsors <strong>HSBC, GAIA, Future Fibres, and Teejay</strong> and Gold Sponsors <strong>CMA CGM, CEVA Logistics, Saint-Gobain, and Sail Lanka</strong>.</p>',
        'cover_image' => 'assets/images/news/wine-evening-2023-cover.jpg',
        'source_name' => 'SLFBC Official Archive & Facebook',
        'source_url' => 'https://slfbc.lk/en/within-the-construction-industry-as-their-overdraft/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/wine-evening-2023-cover.jpg', 'caption' => 'Official poster for Wine Evening 2023 at The Galle Face Hotel, Colombo (16 February 2023).'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2023-02-16 18:30:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Wine Evening 2023 at The Galle Face Hotel | SLFBC',
        'meta_description' => 'SLFBC, Ceylon Chamber, and ECCSL hosted Wine Evening 2023 on 16 February 2023 at The Galle Face Hotel, Colombo.',
    ],

    // 30. Jan 6, 2023 — Meeting with French Ambassador H.E. Jean-François Pactet
    [
        'category_id' => 2,
        'title' => 'SLFBC Executive Committee Meets French Ambassador H.E. Jean-François Pactet at His Residence',
        'slug' => 'slfbc-meeting-ambassador-france-jean-francois-pactet-2023',
        'excerpt' => 'SLFBC President Ashiq Lafir, Shaameel Mohideen, and Executive Committee members met with Ambassador of France H.E. Jean-François Pactet at the French Residence in Colombo on 6 January 2023.',
        'content' => '<p>On <strong>6 January 2023</strong>, the Executive Committee of the <strong>Sri Lanka–France Business Council (SLFBC)</strong> met with the Ambassador of France to Sri Lanka and the Maldives, <strong>H.E. Jean-François Pactet</strong>, at his official residence in Colombo.</p>'
            . '<p>SLFBC President <strong>Ashiq Lafir</strong>, Vice President <strong>Shaameel Mohideen</strong>, and fellow Executive Committee members held constructive discussions with Ambassador Pactet on bilateral trade facilitation, Sri Lanka’s economic recovery priorities, and joint initiatives to attract French corporate engagement and tourism.</p>',
        'cover_image' => 'assets/images/news/ambassador-pactet-2023-cover.jpg',
        'source_name' => 'SLFBC Official Archive & Facebook',
        'source_url' => 'https://slfbc.lk/en/meeting-with-the-ambassador-of-france-to-sri-lanka/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/ambassador-pactet-2023-cover.jpg', 'caption' => 'SLFBC Executive Committee with French Ambassador H.E. Jean-François Pactet at the French Residence in Colombo (January 2023).'],
            ['src' => 'assets/images/news/ambassador-pactet-2023-1.jpg', 'caption' => 'Bilateral discussions between Ambassador Pactet and SLFBC leadership.'],
            ['src' => 'assets/images/news/ambassador-pactet-2023-2.jpg', 'caption' => 'President Ashiq Lafir, Shaameel Mohideen, and ExCo members during the diplomatic meeting.'],
            ['src' => 'assets/images/news/ambassador-pactet-2023-3.jpg', 'caption' => 'SLFBC delegation at the French Ambassador’s official residence.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2023-01-06 15:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Meeting with French Ambassador H.E. Jean-François Pactet | SLFBC',
        'meta_description' => 'SLFBC President Ashiq Lafir, Shaameel Mohideen, and Executive Committee members met with French Ambassador H.E. Jean-François Pactet at his official residence.',
    ],

    // 31. Jun 30, 2022 — 18th Annual General Meeting & Networking Session at JAIC Hilton
    [
        'category_id' => 1,
        'title' => '18th Annual General Meeting & Networking Session Held at JAIC Hilton, Colombo',
        'slug' => '18th-annual-general-meeting-networking-session-jaic-hilton-2022',
        'excerpt' => 'SLFBC convened its 18th Annual General Meeting and Networking Session on 30 June 2022 at JAIC Hilton (Hilton Colombo Residences), attended by Ambassador H.E. Eric Lavertu and member executives.',
        'content' => '<p>The <strong>18th Annual General Meeting &amp; Networking Session</strong> of the Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce was held on <strong>30 June 2022</strong> at <strong>JAIC Hilton (Hilton Colombo Residences), Colombo</strong>.</p>'
            . '<p>Convened under Council President <strong>Ikram Ghazali</strong> with French Ambassador to Sri Lanka and the Maldives <strong>H.E. Eric Lavertu</strong> gracing the occasion as Chief Guest, the AGM elected the 2022/23 Executive Committee and brought together Sri Lankan and French corporate members to strengthen bilateral commercial ties.</p>',
        'cover_image' => 'assets/images/news/agm-18th-2022-cover.jpg',
        'source_name' => 'SLFBC Official Archive, Top News Asia & Colombo Times',
        'source_url' => 'https://slfbc.lk/en/18th-annual-general-meeting-networking-session/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-18th-2022-cover.jpg', 'caption' => '18th Annual General Meeting & Networking Session of SLFBC at JAIC Hilton, Colombo (30 June 2022).'],
            ['src' => 'assets/images/news/agm-18th-2022-1.jpg', 'caption' => 'Office bearers and Chief Guest H.E. Eric Lavertu at the 18th AGM proceedings.'],
            ['src' => 'assets/images/news/agm-18th-2022-2.jpg', 'caption' => 'SLFBC members participating in the 18th Annual General Meeting in Colombo.'],
            ['src' => 'assets/images/news/agm-18th-2022-3.jpg', 'caption' => 'Networking reception following the 18th AGM at JAIC Hilton.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Top News Asia',
                'title' => 'Sri Lanka–France Business Council 18th Annual General Meeting',
                'url' => 'https://topnewsasia.lk/english/2022/07/08/sri-lanka-france-business-council-18th-annual-general-meeting/',
                'date' => 'Jul 8, 2022',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Secretariat',
        'published_at' => '2022-06-30 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => '18th Annual General Meeting & Networking Session at JAIC Hilton | SLFBC',
        'meta_description' => 'Photo highlights from the 18th Annual General Meeting and Networking Session of SLFBC at JAIC Hilton, Colombo on 30 June 2022.',
    ],

    // 32. Oct 14, 2021 — Meeting with French Ambassador H.E. Eric Lavertu & Jean-Alexandre Egea
    [
        'category_id' => 2,
        'title' => 'SLFBC Executive Committee Meeting with French Ambassador H.E. Eric Lavertu and Jean-Alexandre Egea',
        'slug' => 'slfbc-meeting-french-ambassador-eric-lavertu-jean-alexandre-egea',
        'excerpt' => 'On 14 October 2021, the Executive Committee of SLFBC met with French Ambassador H.E. Eric Lavertu and Economic Counsellor Jean-Alexandre Egea to advance bilateral commercial priorities.',
        'content' => '<p>On <strong>14 October 2021</strong>, the Executive Committee of the <strong>Sri Lanka–France Business Council (SLFBC)</strong> of The Ceylon Chamber of Commerce held a bilateral consultation with French Ambassador to Sri Lanka and the Maldives <strong>H.E. Eric Lavertu</strong> and Economic &amp; Commercial Counsellor <strong>Jean-Alexandre Egea</strong>.</p>'
            . '<p>Following the election of the 2021/2022 Executive Committee under President <strong>Ikram Ghazali</strong> (CMA CGM Lanka), the meeting reviewed bilateral trade promotion programmes, post-pandemic export recovery opportunities in France, and collaborative initiatives supported by the Embassy of France.</p>',
        'cover_image' => 'assets/images/news/ambassador-lavertu-2021-cover.jpg',
        'source_name' => 'SLFBC Official Archive, Facebook & Instagram',
        'source_url' => 'https://slfbc.lk/en/meeting-with-the-french-ambassador-he-eric-lavertu-jean-alexandre-egea-and-the-ex/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/ambassador-lavertu-2021-cover.jpg', 'caption' => 'SLFBC Executive Committee meeting with French Ambassador H.E. Eric Lavertu and Economic Counsellor Jean-Alexandre Egea (14 October 2021).'],
            ['src' => 'assets/images/news/ambassador-lavertu-2021-1.jpg', 'caption' => 'Bilateral dialogue between SLFBC leadership and Embassy of France representatives.'],
            ['src' => 'assets/images/news/ambassador-lavertu-2021-2.jpg', 'caption' => 'Executive Committee members exchanging strategic updates during the consultation.'],
            ['src' => 'assets/images/news/ambassador-lavertu-2021-3.jpg', 'caption' => 'Group portrait of H.E. Eric Lavertu, Jean-Alexandre Egea, and the SLFBC Executive Committee.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2021-10-14 15:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Meeting with French Ambassador H.E. Eric Lavertu | SLFBC',
        'meta_description' => 'SLFBC Executive Committee held bilateral discussions with French Ambassador H.E. Eric Lavertu and Economic Counsellor Jean-Alexandre Egea on 14 October 2021.',
    ],

    // 33. Dec 10, 2020 — SLFBC Welcomes Mr. Jean-Alexandre Egea
    [
        'category_id' => 2,
        'title' => 'SLFBC Welcomes Mr. Jean-Alexandre Egea, Economic and Commercial Counsellor of the Embassy of France',
        'slug' => 'slfbc-welcomes-jean-alexandre-egea-economic-counsellor',
        'excerpt' => 'In December 2020, the Sri Lanka–France Business Council hosted a welcome engagement for Mr. Jean-Alexandre Egea, Economic and Commercial Counsellor of the Embassy of France to Sri Lanka.',
        'content' => '<p>On <strong>10 December 2020</strong>, the <strong>Sri Lanka–France Business Council (SLFBC)</strong> warmly welcomed <strong>Mr. Jean-Alexandre Egea</strong>, Economic and Commercial Counsellor of the Embassy of France to Sri Lanka and the Maldives.</p>'
            . '<p>Council office bearers and members engaged with Mr. Egea to strengthen day-to-day commercial coordination between the Economic Service of the Embassy of France and Sri Lankan and French enterprises represented within the Council.</p>',
        'cover_image' => 'assets/images/news/welcome-jean-alexandre-egea-2022.jpg',
        'source_name' => 'SLFBC Official Archive, Facebook & Instagram',
        'source_url' => 'https://slfbc.lk/en/slfbc-welcomes-mr-jean-alexandre-egea/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/welcome-jean-alexandre-egea-2022.jpg', 'caption' => 'SLFBC welcomes Mr. Jean-Alexandre Egea, Economic and Commercial Counsellor of the Embassy of France to Sri Lanka (December 2020).'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2020-12-10 12:40:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Welcomes Mr. Jean-Alexandre Egea | SLFBC',
        'meta_description' => 'The Sri Lanka–France Business Council welcomed Mr. Jean-Alexandre Egea, Economic and Commercial Counsellor of the Embassy of France to Sri Lanka.',
    ],

    // 34. Sep 3, 2020 — 16th Annual General Meeting (Deduplicated)
    [
        'category_id' => 1,
        'title' => '16th Annual General Meeting of the Sri Lanka–France Business Council at the French Ambassador’s Residence',
        'slug' => '16th-annual-general-meeting-slfbc-french-ambassador-residence-2020',
        'excerpt' => 'Held at the French Ambassador’s Residence in Colombo with H.E. Eric Lavertu, the 16th AGM elected Ikram Ghazali as President alongside Vice Presidents Shaameel Mohideen and Ashiq Lafir for 2020/21.',
        'content' => '<p>The <strong>16th Annual General Meeting</strong> of the Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce was held at the <strong>French Ambassador’s Residence in Colombo</strong> in September 2020, graced by <strong>H.E. Eric Lavertu</strong>, Ambassador of France to Sri Lanka and the Maldives.</p>'
            . '<h3>Office Bearers Elected for 2020/2021</h3>'
            . '<ul>'
            . '<li><strong>President:</strong> Ikram Ghazali</li>'
            . '<li><strong>Immediate Past President:</strong> Senake Amerasinghe</li>'
            . '<li><strong>Vice Presidents:</strong> Shaameel Mohideen and Ashiq Lafir</li>'
            . '<li><strong>Secretary:</strong> Niroshini Sivagananathan</li>'
            . '</ul>'
            . '<p>Members gathered in the diplomatic setting of the French Residence to reaffirm bilateral trade and investment continuity during a pivotal global period.</p>',
        'cover_image' => 'assets/images/news/agm-16th-2020-cover.jpg',
        'source_name' => 'SLFBC Official Archive, Daily News & Facebook',
        'source_url' => 'https://slfbc.lk/en/the-16th-annual-general-meeting-of-the-sri-lanka/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-16th-2020-cover.jpg', 'caption' => '2020/2021 SLFBC Office Bearers with Ambassador H.E. Eric Lavertu at the 16th AGM: Vice President Shaameel Mohideen, Immediate Past President Senake Amerasinghe, President Ikram Ghazali, H.E. Eric Lavertu, Secretary Niroshini Sivagananathan, and Vice President Ashiq Lafir.'],
            ['src' => 'assets/images/news/agm-16th-2020-1.jpg', 'caption' => '16th Annual General Meeting proceedings at the French Ambassador’s Residence in Colombo.'],
            ['src' => 'assets/images/news/agm-16th-2020-2.jpg', 'caption' => 'SLFBC members and diplomatic guests gathered for the 16th AGM reception.'],
            ['src' => 'assets/images/news/agm-16th-2020-3.jpg', 'caption' => 'Fellowship and bilateral networking at the 16th Annual General Meeting.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => json_encode([
            [
                'outlet' => 'Daily News',
                'title' => 'Ikram Ghazali Heads Sri Lanka–France Business Council',
                'url' => 'https://www.dailynews.lk/2020/09/03/finance/227658/ikram-ghazali-heads-sri-lanka-france-business-council',
                'date' => 'Sep 3, 2020',
                'type' => 'article',
                'group' => 'post_event',
                'lang' => 'EN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'author' => 'SLFBC Secretariat',
        'published_at' => '2020-09-03 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => '16th Annual General Meeting of SLFBC (2020/21) | SLFBC',
        'meta_description' => 'The 16th Annual General Meeting of SLFBC was held at the French Ambassador’s Residence in Colombo, electing Ikram Ghazali as President and the 2020/21 office bearers.',
    ],

    // 35. Nov 21, 2019 — Beaujolais Nouveau 2019
    [
        'category_id' => 4,
        'title' => 'Beaujolais Nouveau 2019 — SLFBC Wine Tasting & Cultural Celebration',
        'slug' => 'beaujolais-nouveau-2019-slfbc-wine-tasting-evening',
        'excerpt' => 'SLFBC celebrated the classic French Beaujolais Nouveau harvest tradition in Colombo with an evening of fine wine tasting, gastronomy, and member networking.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> celebrated France’s iconic <strong>Beaujolais Nouveau</strong> tradition in November 2019 with a dedicated wine tasting and fellowship evening for Council members, diplomats, and guests in Colombo.</p>'
            . '<p>Bringing the spirit of French viticulture and hospitality to Sri Lanka’s business community, the event fostered warm cultural exchange and informal corporate networking across SLFBC’s bilateral membership.</p>',
        'cover_image' => 'assets/images/news/beaujolais-nouveau-2019-cover.jpg',
        'source_name' => 'SLFBC Official Archive',
        'source_url' => 'https://slfbc.lk/en/beaujolais-bouveau-slfbc/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/beaujolais-nouveau-2019-cover.jpg', 'caption' => 'Beaujolais Nouveau 2019 wine tasting and networking celebration hosted by SLFBC.'],
            ['src' => 'assets/images/news/beaujolais-nouveau-2019-1.jpg', 'caption' => 'SLFBC members and guests sampling French wines at Beaujolais Nouveau 2019.'],
            ['src' => 'assets/images/news/beaujolais-nouveau-2019-2.jpg', 'caption' => 'Evening fellowship among Franco–Sri Lankan business leaders.'],
            ['src' => 'assets/images/news/beaujolais-nouveau-2019-3.jpg', 'caption' => 'Highlights from the 2019 Beaujolais Nouveau celebration in Colombo.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2019-11-21 19:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'Beaujolais Nouveau 2019 — SLFBC Wine Tasting Evening | SLFBC',
        'meta_description' => 'Photo archive from the SLFBC Beaujolais Nouveau 2019 wine tasting and networking event in Colombo.',
    ],

    // 36. Sep 18, 2019 — Networking & Meet-and-Greet Cocktail Evening 2019
    [
        'category_id' => 4,
        'title' => 'SLFBC Networking & Meet-and-Greet Cocktail Evening 2019',
        'slug' => 'slfbc-networking-greet-cocktail-evening-2019',
        'excerpt' => 'Members of the Sri Lanka–France Business Council gathered in Colombo for the 2019 Networking & Meet-and-Greet Cocktail Evening to build new corporate relationships.',
        'content' => '<p>The <strong>Sri Lanka–France Business Council (SLFBC)</strong> hosted its <strong>Networking &amp; Meet-and-Greet Cocktail Evening 2019</strong> in Colombo, welcoming member company executives, diplomatic representatives, and invited guests.</p>'
            . '<p>Designed to encourage direct introductions among Sri Lankan and French enterprises, the evening strengthened cross-sector collaboration across logistics, manufacturing, hospitality, and professional services.</p>',
        'cover_image' => 'assets/images/news/networking-cocktail-2019-cover.jpg',
        'source_name' => 'SLFBC Official Archive',
        'source_url' => 'https://slfbc.lk/en/slfbc-networking-greet-cocktail-evening-2019/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/networking-cocktail-2019-cover.jpg', 'caption' => 'SLFBC Networking & Meet-and-Greet Cocktail Evening 2019 in Colombo.'],
            ['src' => 'assets/images/news/networking-cocktail-2019-1.jpg', 'caption' => 'Corporate members connecting during the 2019 SLFBC cocktail evening.'],
            ['src' => 'assets/images/news/networking-cocktail-2019-2.jpg', 'caption' => 'Executive networking among Sri Lankan and French business leaders.'],
            ['src' => 'assets/images/news/networking-cocktail-2019-3.jpg', 'caption' => 'Moments from the SLFBC Meet-and-Greet Cocktail Evening 2019.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2019-09-18 18:30:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Networking & Meet-and-Greet Cocktail Evening 2019 | SLFBC',
        'meta_description' => 'Photo highlights from the 2019 SLFBC Networking & Meet-and-Greet Cocktail Evening in Colombo.',
    ],

    // 37. Jul 15, 2019 — 15th Annual General Meeting (SLFBC AGM 2019)
    [
        'category_id' => 1,
        'title' => '15th Annual General Meeting of the Sri Lanka–France Business Council (2019)',
        'slug' => '15th-annual-general-meeting-slfbc-2019',
        'excerpt' => 'The 2019 Annual General Meeting of SLFBC presented the 2018/19 Annual Report under President Senake Amerasinghe and Chief Guest H.E. Eric Lavertu, Ambassador of France.',
        'content' => '<p>The <strong>2019 Annual General Meeting (15th AGM)</strong> of the Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce was convened in Colombo with <strong>H.E. Eric Lavertu</strong>, Ambassador of France to Sri Lanka and the Maldives, as Chief Guest.</p>'
            . '<p>Council President <strong>Senake Amerasinghe</strong> presented the 2018/2019 Annual Report and reviewed the Council’s bilateral commercial achievements, trade missions, and networking initiatives connecting French and Sri Lankan enterprises.</p>',
        'cover_image' => 'assets/images/news/agm-15th-2019-cover.jpg',
        'source_name' => 'SLFBC Official Archive, Facebook & Instagram',
        'source_url' => 'https://www.instagram.com/srilankafrance_bc/p/CInfkCXj0ih/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/agm-15th-2019-cover.jpg', 'caption' => 'SLFBC President Senake Amerasinghe and French Ambassador H.E. Eric Lavertu with the 2018/2019 Annual Report at the SLFBC AGM 2019.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2019-07-15 18:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => '15th Annual General Meeting of SLFBC (2019) | SLFBC',
        'meta_description' => 'Highlights from the 2019 Annual General Meeting of the Sri Lanka–France Business Council with President Senake Amerasinghe and Ambassador H.E. Eric Lavertu.',
    ],

    // 38. May 15, 2019 — SLFBC Event 2019: Brexit & the European Union
    [
        'category_id' => 3,
        'title' => 'SLFBC Trade Policy Seminar 2019: Impact of Brexit on the European Union',
        'slug' => 'slfbc-trade-policy-seminar-2019-brexit-european-union',
        'excerpt' => 'SLFBC convened a policy seminar examining the implications of Brexit on the European Union, EU market access frameworks, and Sri Lanka–France bilateral trade.',
        'content' => '<p>In 2019, the <strong>Sri Lanka–France Business Council (SLFBC)</strong> organised an expert trade policy seminar titled <strong>“Brexit on the European Union”</strong> for member enterprises and industry leaders in Colombo.</p>'
            . '<p>Speakers and panelists analysed the shifting European trade architecture following the United Kingdom’s exit from the European Union, examining regulatory implications, supply chain adjustments, and strategic opportunities for Sri Lankan exporters positioning France as a premier commercial gateway into the EU Single Market.</p>',
        'cover_image' => 'assets/images/news/brexit-seminar-2019-cover.jpg',
        'source_name' => 'SLFBC Official Archive',
        'source_url' => 'https://slfbc.lk/en/slfbc-event-2019-brexit/',
        'video_url' => null,
        'gallery_images' => json_encode([
            ['src' => 'assets/images/news/brexit-seminar-2019-cover.jpg', 'caption' => 'SLFBC Trade Policy Seminar 2019 examining Brexit and the European Union.'],
            ['src' => 'assets/images/news/brexit-seminar-2019-1.jpg', 'caption' => 'Panelists addressing SLFBC corporate members on EU trade dynamics.'],
            ['src' => 'assets/images/news/brexit-seminar-2019-2.jpg', 'caption' => 'Interactive Q&A and policy discussion with bilateral business leaders.'],
            ['src' => 'assets/images/news/brexit-seminar-2019-3.jpg', 'caption' => 'Attendees at the SLFBC 2019 Brexit & European Union briefing.'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        'press_links' => null,
        'author' => 'SLFBC Secretariat',
        'published_at' => '2019-05-15 16:00:00',
        'status' => 'published',
        'is_featured' => 0,
        'meta_title' => 'SLFBC Event 2019: Impact of Brexit on the European Union | SLFBC',
        'meta_description' => 'Highlights and photo gallery from the 2019 SLFBC trade policy seminar examining Brexit and its impact on the European Union.',
    ],
];
