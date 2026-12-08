<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\News;

class NewsController
{
    public function index(Request $request, Response $response): string
    {
        $search = $request->query('search');
        $search = $search !== null ? trim($search) : null;
        if ($search === '') {
            $search = null;
        }

        $categoryId = null;
        $categoryParam = $request->query('category');
        if (!empty($categoryParam) && is_numeric($categoryParam)) {
            $categoryId = (int)$categoryParam;
        }

        $page = max(1, (int)($request->query('page') ?? 1));
        $perPage = 9;

        $articles = News::allPublished($categoryId, $search, $page, $perPage);
        $totalArticles = News::countPublished($categoryId, $search);
        $totalPages = (int)ceil($totalArticles / $perPage);

        $categories = News::getAllCategories();

        // Aggregate broadcast video coverage & external press links from published articles
        $videoCoverage = [];
        $pressDirectory = [];
        $seenVideoIds = [];
        $seenPressUrls = [];

        foreach (News::allPublishedForMedia() as $mediaArt) {
            if (!empty($mediaArt['video_url'])) {
                $vid = youtube_video_id($mediaArt['video_url']);
                if ($vid && !isset($seenVideoIds[$vid])) {
                    $seenVideoIds[$vid] = true;
                    $videoCoverage[] = [
                        'video_id' => $vid,
                        'url' => $mediaArt['video_url'],
                        'outlet' => $mediaArt['source_name'] ?: 'SLFBC Media',
                        'title' => $mediaArt['title'],
                        'date' => $mediaArt['published_at'] ? date('M d, Y', strtotime($mediaArt['published_at'])) : '',
                        'thumbnail' => $mediaArt['cover_image'] ?: null,
                        'article_slug' => $mediaArt['slug'],
                    ];
                }
            }

            if (!empty($mediaArt['press_links'])) {
                $decoded = json_decode((string)$mediaArt['press_links'], true);
                if (is_array($decoded)) {
                    foreach ($decoded as $link) {
                        if (!is_array($link)) {
                            continue;
                        }
                        $type = $link['type'] ?? 'article';
                        $linkUrl = (string)($link['url'] ?? '');

                        if ($type === 'video') {
                            $vid = youtube_video_id($linkUrl);
                            if ($vid && !isset($seenVideoIds[$vid])) {
                                $seenVideoIds[$vid] = true;
                                $videoCoverage[] = [
                                    'video_id' => $vid,
                                    'url' => $linkUrl,
                                    'outlet' => (string)($link['outlet'] ?? 'Broadcast Media'),
                                    'title' => (string)($link['title'] ?? $mediaArt['title']),
                                    'date' => (string)($link['date'] ?? ''),
                                    'thumbnail' => !empty($link['thumbnail']) ? (string)$link['thumbnail'] : null,
                                    'article_slug' => $mediaArt['slug'],
                                ];
                            }
                            continue;
                        }

                        $dedupKey = $linkUrl !== '' ? $linkUrl : (($link['outlet'] ?? '') . '|' . ($link['title'] ?? ''));
                        if ($dedupKey !== '' && !isset($seenPressUrls[$dedupKey])) {
                            $seenPressUrls[$dedupKey] = true;
                            $pressDirectory[] = [
                                'outlet' => (string)($link['outlet'] ?? 'Press'),
                                'title' => (string)($link['title'] ?? ''),
                                'url' => $linkUrl,
                                'date' => (string)($link['date'] ?? ''),
                                'type' => $type,
                                'group' => (string)($link['group'] ?? 'post_event'),
                                'lang' => (string)($link['lang'] ?? 'EN'),
                                'image' => !empty($link['image']) ? (string)$link['image'] : null,
                                'article_slug' => $mediaArt['slug'],
                            ];
                        }
                    }
                }
            }
        }

        return View::render('news.index', [
            'pageTitle' => 'News, Press Coverage & Bilateral Announcements | SLFBC',
            'metaDescription' => 'Latest news, press coverage, broadcast interviews, event photography, and bilateral trade dispatches from the Sri Lanka–France Business Council.',
            'articles' => $articles,
            'categories' => $categories,
            'currentCategoryId' => $categoryId,
            'currentSearch' => $search,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalArticles' => $totalArticles,
            'videoCoverage' => $videoCoverage,
            'pressDirectory' => $pressDirectory,
        ]);
    }

    public function detail(Request $request, Response $response): string
    {
        $slug = $request->param('slug');
        if (!$slug) {
            $response->setStatusCode(404);
            return View::render('errors.404', ['pageTitle' => 'Article Not Found']);
        }

        $article = News::findPublishedBySlug($slug);
        if (!$article) {
            $response->setStatusCode(404);
            return View::render('errors.404', ['pageTitle' => 'Article Not Found']);
        }

        $galleryImages = [];
        if (!empty($article['gallery_images'])) {
            $decoded = json_decode((string)$article['gallery_images'], true);
            if (is_array($decoded)) {
                $galleryImages = $decoded;
            }
        }

        $pressLinks = [];
        if (!empty($article['press_links'])) {
            $decoded = json_decode((string)$article['press_links'], true);
            if (is_array($decoded)) {
                $pressLinks = $decoded;
            }
        }

        $relatedArticles = News::getRelated((int)$article['id'], 3);

        return View::render('news.detail', [
            'pageTitle' => ($article['meta_title'] ?: $article['title']) . ' | SLFBC News',
            'metaDescription' => $article['meta_description'] ?: ($article['excerpt'] ?: 'Official announcement from the Sri Lanka–France Business Council.'),
            'article' => $article,
            'galleryImages' => $galleryImages,
            'pressLinks' => $pressLinks,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
