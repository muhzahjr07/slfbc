<?php

declare(strict_types=1);

/**
 * Migrate News Schema (source/video/gallery/press columns), Remove Mock Build Articles,
 * & Upsert Curated All-Time Verified SLFBC News Archive (Latest-First, Deduplicated)
 * Works on both SQLite (local/Render) and MySQL/MariaDB (cPanel production)
 *
 * Run via: php bin/update-news.php
 */

$config = require dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/app/Core/App.php';

$app = new \App\Core\App($config);
$pdo = \App\Core\Database::getConnection();
$driver = (string)$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);

echo "=== Updating SLFBC News Section (Driver: {$driver}) ===\n";

// 1. Ensure rich media & press columns exist on `news`
$requiredCols = [
    'source_name' => $driver === 'sqlite' ? 'TEXT NULL' : 'VARCHAR(150) NULL',
    'source_url' => $driver === 'sqlite' ? 'TEXT NULL' : 'VARCHAR(500) NULL',
    'video_url' => $driver === 'sqlite' ? 'TEXT NULL' : 'VARCHAR(500) NULL',
    'gallery_images' => 'TEXT NULL',
    'press_links' => 'TEXT NULL',
];

$existingCols = [];
if ($driver === 'sqlite') {
    foreach ($pdo->query("PRAGMA table_info(news)")->fetchAll() as $col) {
        $existingCols[$col['name']] = true;
    }
} else {
    foreach ($pdo->query("SHOW COLUMNS FROM news")->fetchAll() as $col) {
        $existingCols[$col['Field']] = true;
    }
}

foreach ($requiredCols as $colName => $colDef) {
    if (!isset($existingCols[$colName])) {
        $pdo->exec("ALTER TABLE news ADD COLUMN {$colName} {$colDef}");
        echo "  [+] Added column news.{$colName}\n";
    }
}

// 2. Ensure all 5 News Categories exist
$categories = [
    [1, 'Chamber Communiqués', 'chamber-communiques'],
    [2, 'Bilateral Delegations', 'bilateral-delegations'],
    [3, 'Trade Policy & Advisory', 'trade-policy-advisory'],
    [4, 'Member News', 'member-news'],
    [5, 'Press & Media Coverage', 'press-media-coverage'],
];
if ($driver === 'sqlite') {
    $catStmt = $pdo->prepare("INSERT OR IGNORE INTO news_categories (id, name, slug) VALUES (?, ?, ?)");
} else {
    $catStmt = $pdo->prepare("INSERT INTO news_categories (id, name, slug) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name)");
}
foreach ($categories as $cat) {
    $catStmt->execute($cat);
}
echo "  [+] Verified all 5 news categories\n";

// 3. Remove mock/placeholder articles created during initial development
$mockSlugs = [
    'french-business-delegation-concludes-logistics-tour',
    'franco-lankan-renewable-energy-green-hydrogen-briefing',
    '22nd-agm-elects-2026-27-executive-committee',
];
$delStmt = $pdo->prepare("DELETE FROM news WHERE slug = ?");
$removedCount = 0;
foreach ($mockSlugs as $mockSlug) {
    $delStmt->execute([$mockSlug]);
    $removedCount += $delStmt->rowCount();
}
echo "  [-] Removed {$removedCount} mock build article(s)\n";

// 4. Upsert all curated, deduplicated all-time articles cleanly by slug (latest-first)
$articles = require dirname(__DIR__) . '/database/news_curated.php';

$findStmt = $pdo->prepare("SELECT id FROM news WHERE slug = ? LIMIT 1");
$updateStmt = $pdo->prepare(
    "UPDATE news SET
        category_id = ?, title = ?, excerpt = ?, content = ?, cover_image = ?,
        source_name = ?, source_url = ?, video_url = ?, gallery_images = ?, press_links = ?,
        author = ?, published_at = ?, status = ?, is_featured = ?, meta_title = ?, meta_description = ?
     WHERE id = ?"
);
$insertStmt = $pdo->prepare(
    "INSERT INTO news
        (category_id, title, slug, excerpt, content, cover_image, source_name, source_url, video_url, gallery_images, press_links, author, published_at, status, is_featured, meta_title, meta_description)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$inserted = 0;
$updated = 0;

foreach ($articles as $art) {
    $findStmt->execute([$art['slug']]);
    $existingId = $findStmt->fetchColumn();

    if ($existingId !== false) {
        $updateStmt->execute([
            $art['category_id'],
            $art['title'],
            $art['excerpt'],
            $art['content'],
            $art['cover_image'],
            $art['source_name'],
            $art['source_url'],
            $art['video_url'],
            $art['gallery_images'],
            $art['press_links'],
            $art['author'],
            $art['published_at'],
            $art['status'],
            $art['is_featured'],
            $art['meta_title'],
            $art['meta_description'],
            (int)$existingId,
        ]);
        $updated++;
        echo "  [UPD] {$art['published_at']} | {$art['title']}\n";
    } else {
        $insertStmt->execute([
            $art['category_id'],
            $art['title'],
            $art['slug'],
            $art['excerpt'],
            $art['content'],
            $art['cover_image'],
            $art['source_name'],
            $art['source_url'],
            $art['video_url'],
            $art['gallery_images'],
            $art['press_links'],
            $art['author'],
            $art['published_at'],
            $art['status'],
            $art['is_featured'],
            $art['meta_title'],
            $art['meta_description'],
        ]);
        $inserted++;
        echo "  [ADD] {$art['published_at']} | {$art['title']}\n";
    }
}

$total = (int)$pdo->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn();
echo "=== News Updated! Inserted: {$inserted}, Updated: {$updated}, Total published articles: {$total} ===\n";

// 5. Upsert curated, deduplicated all-time Photo Gallery items (latest-first)
$galleryFile = dirname(__DIR__) . '/database/gallery_curated.php';
if (file_exists($galleryFile)) {
    echo "=== Updating SLFBC Photo Gallery ===\n";
    $galleryItems = require $galleryFile;

    // Remove any old mock gallery images if present
    $mockGalleryPaths = [
        'assets/images/bilateral-summit.jpg',
        'assets/images/agm-governance.jpg',
        'assets/images/hero-bilateral.jpg',
        'assets/images/gallery-embassy.jpg',
        'assets/images/chamber-building.jpg',
        'assets/images/gallery-b2b.jpg',
    ];
    $delGalStmt = $pdo->prepare("DELETE FROM gallery_items WHERE image_path = ?");
    foreach ($mockGalleryPaths as $mgp) {
        $delGalStmt->execute([$mgp]);
    }

    $findGal = $pdo->prepare("SELECT id FROM gallery_items WHERE image_path = ? LIMIT 1");
    $updGal = $pdo->prepare("UPDATE gallery_items SET title = ?, category = ?, caption = ?, event_date = ?, display_order = ? WHERE id = ?");
    $insGal = $pdo->prepare("INSERT INTO gallery_items (title, category, image_path, caption, event_date, display_order) VALUES (?, ?, ?, ?, ?, ?)");

    $gIns = 0;
    $gUpd = 0;
    foreach ($galleryItems as $gi) {
        $findGal->execute([$gi['image_path']]);
        $gid = $findGal->fetchColumn();
        if ($gid !== false) {
            $updGal->execute([$gi['title'], $gi['category'], $gi['caption'], $gi['event_date'], $gi['display_order'], (int)$gid]);
            $gUpd++;
        } else {
            $insGal->execute([$gi['title'], $gi['category'], $gi['image_path'], $gi['caption'], $gi['event_date'], $gi['display_order']]);
            $gIns++;
        }
    }
    $gTotal = (int)$pdo->query("SELECT COUNT(*) FROM gallery_items")->fetchColumn();
    echo "=== Gallery Updated! Inserted: {$gIns}, Updated: {$gUpd}, Total gallery items: {$gTotal} ===\n";
}
