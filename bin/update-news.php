<?php

declare(strict_types=1);

/**
 * Migrate News Schema (source/video/gallery/press columns) & Seed Wine Evening 2026 Press Coverage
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

// 2. Ensure Press & Media Coverage category exists
if ($driver === 'sqlite') {
    $pdo->exec("INSERT OR IGNORE INTO news_categories (id, name, slug) VALUES (5, 'Press & Media Coverage', 'press-media-coverage')");
} else {
    $pdo->exec("INSERT INTO news_categories (id, name, slug) VALUES (5, 'Press & Media Coverage', 'press-media-coverage') ON DUPLICATE KEY UPDATE name = VALUES(name)");
}
echo "  [+] Ensured category 'Press & Media Coverage' (id=5)\n";

// 3. Upsert Wine Evening & Fashion Show 2026 articles
$articles = require dirname(__DIR__) . '/database/news_wine_evening_2026.php';

if ($driver === 'sqlite') {
    $sql = "INSERT OR REPLACE INTO news
            (id, category_id, title, slug, excerpt, content, cover_image, source_name, source_url, video_url, gallery_images, press_links, author, published_at, status, is_featured, meta_title, meta_description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
} else {
    $sql = "INSERT INTO news
            (id, category_id, title, slug, excerpt, content, cover_image, source_name, source_url, video_url, gallery_images, press_links, author, published_at, status, is_featured, meta_title, meta_description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            category_id = VALUES(category_id), title = VALUES(title), slug = VALUES(slug),
            excerpt = VALUES(excerpt), content = VALUES(content), cover_image = VALUES(cover_image),
            source_name = VALUES(source_name), source_url = VALUES(source_url), video_url = VALUES(video_url),
            gallery_images = VALUES(gallery_images), press_links = VALUES(press_links),
            author = VALUES(author), published_at = VALUES(published_at), status = VALUES(status),
            is_featured = VALUES(is_featured), meta_title = VALUES(meta_title), meta_description = VALUES(meta_description)";
}

$stmt = $pdo->prepare($sql);
foreach ($articles as $art) {
    $stmt->execute([
        $art['id'],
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
    echo "  [OK] Upserted article #{$art['id']}: {$art['title']}\n";
}

$total = (int)$pdo->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn();
echo "=== Done! Total published articles in news table: {$total} ===\n";
