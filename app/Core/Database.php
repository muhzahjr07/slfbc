<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Database Connection Manager (PDO)
 * Supports MySQL 8+ (production) and SQLite (testing)
 */
class Database
{
    private static ?PDO $pdo = null;
    private static array $config = [];

    public static function init(array $config): void
    {
        self::$config = $config;
    }

    public static function getConnection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        if (empty(self::$config)) {
            $configPath = dirname(__DIR__, 2) . '/config/database.php';
            if (file_exists($configPath)) {
                self::$config = require $configPath;
            }
        }

        $default = self::$config['default'] ?? 'mysql';
        $connectionConfig = self::$config['connections'][$default] ?? null;

        if (!$connectionConfig) {
            throw new RuntimeException("Database connection [{$default}] is not configured.");
        }

        try {
            if ($default === 'sqlite') {
                $dbFile = $connectionConfig['database'];
                $dir = dirname($dbFile);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

                $isNew = !file_exists($dbFile) || filesize($dbFile) === 0;

                self::$pdo = new PDO("sqlite:{$dbFile}", null, null, $connectionConfig['options'] ?? [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);

                // Enable foreign keys in SQLite
                self::$pdo->exec('PRAGMA foreign_keys = ON;');

                // Auto-create schema for SQLite if new
                if ($isNew) {
                    self::initializeSqliteSchema(self::$pdo);
                } else {
                    self::ensureSqliteMigrations(self::$pdo);
                }
            } else {
                // MySQL 8+ / MariaDB
                $host = $connectionConfig['host'] ?? '127.0.0.1';
                $port = $connectionConfig['port'] ?? 3306;
                $database = $connectionConfig['database'] ?? 'slfbc_portal';
                $charset = $connectionConfig['charset'] ?? 'utf8mb4';

                $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
                self::$pdo = new PDO(
                    $dsn,
                    $connectionConfig['username'] ?? '',
                    $connectionConfig['password'] ?? '',
                    $connectionConfig['options'] ?? [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            }

            return self::$pdo;
        } catch (PDOException $e) {
            // Log without leaking sensitive connection strings in production
            error_log('Database Connection Error: ' . $e->getMessage());
            throw new RuntimeException('Could not connect to database: ' . $e->getMessage(), (int)$e->getCode(), $e);
        }
    }

    /**
     * SQLite schema translator and bootstrapper for local testing
     */
    private static function initializeSqliteSchema(PDO $pdo): void
    {
        $schemaSql = <<<SQL
        CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'super_admin',
            is_active INTEGER NOT NULL DEFAULT 1,
            last_login_at DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS login_attempts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ip_address TEXT NOT NULL,
            attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
        CREATE INDEX IF NOT EXISTS idx_ip_time ON login_attempts (ip_address, attempted_at);

        CREATE TABLE IF NOT EXISTS sectors (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            slug TEXT NOT NULL UNIQUE,
            display_order INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS members (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            sector_id INTEGER NULL REFERENCES sectors(id) ON DELETE SET NULL,
            tier TEXT NOT NULL DEFAULT 'corporate',
            origin TEXT NOT NULL DEFAULT 'Sri Lanka',
            logo_path TEXT NULL,
            short_description TEXT NULL,
            full_profile TEXT NULL,
            website_url TEXT NULL,
            contact_email TEXT NULL,
            contact_phone TEXT NULL,
            is_featured INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            display_order INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS news_categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE,
            slug TEXT NOT NULL UNIQUE,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS news (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NULL REFERENCES news_categories(id) ON DELETE SET NULL,
            title TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            excerpt TEXT NULL,
            content TEXT NOT NULL,
            cover_image TEXT NULL,
            source_name TEXT NULL,
            source_url TEXT NULL,
            video_url TEXT NULL,
            gallery_images TEXT NULL,
            press_links TEXT NULL,
            author TEXT NOT NULL DEFAULT 'SLFBC Secretariat',
            published_at DATETIME NULL,
            status TEXT NOT NULL DEFAULT 'draft',
            is_featured INTEGER NOT NULL DEFAULT 0,
            meta_title TEXT NULL,
            meta_description TEXT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS events (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            category TEXT NOT NULL DEFAULT 'Summit',
            start_datetime DATETIME NOT NULL,
            end_datetime DATETIME NULL,
            venue TEXT NOT NULL,
            location_city TEXT NOT NULL DEFAULT 'Colombo',
            summary TEXT NULL,
            description TEXT NOT NULL,
            cover_image TEXT NULL,
            registration_url TEXT NULL,
            registration_status TEXT NOT NULL DEFAULT 'open',
            status TEXT NOT NULL DEFAULT 'published',
            report_summary TEXT NULL,
            meta_title TEXT NULL,
            meta_description TEXT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS membership_applications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reference_no TEXT NOT NULL UNIQUE,
            company_name TEXT NOT NULL,
            business_reg_no TEXT NOT NULL,
            year_established INTEGER NULL,
            sector TEXT NOT NULL,
            origin TEXT NOT NULL DEFAULT 'Sri Lanka',
            primary_corridor TEXT NOT NULL,
            membership_tier_requested TEXT NOT NULL DEFAULT 'Corporate',
            corporate_email TEXT NOT NULL,
            phone TEXT NOT NULL,
            website TEXT NULL,
            registered_address TEXT NOT NULL,
            contact_person_name TEXT NOT NULL,
            contact_person_designation TEXT NOT NULL,
            contact_person_email TEXT NOT NULL,
            contact_person_phone TEXT NOT NULL,
            recommender_1_name TEXT NULL,
            recommender_1_company TEXT NULL,
            recommender_2_name TEXT NULL,
            recommender_2_company TEXT NULL,
            status TEXT NOT NULL DEFAULT 'pending',
            admin_notes TEXT NULL,
            reviewed_by_admin_id INTEGER NULL REFERENCES admins(id) ON DELETE SET NULL,
            decision_date DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS application_documents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            application_id INTEGER NOT NULL REFERENCES membership_applications(id) ON DELETE CASCADE,
            document_type TEXT NOT NULL,
            original_name TEXT NOT NULL,
            stored_filename TEXT NOT NULL,
            file_size INTEGER NOT NULL,
            mime_type TEXT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS contact_enquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            company TEXT NULL,
            email TEXT NOT NULL,
            phone TEXT NULL,
            subject_category TEXT NOT NULL,
            message TEXT NOT NULL,
            ip_address TEXT NULL,
            is_read INTEGER NOT NULL DEFAULT 0,
            status TEXT NOT NULL DEFAULT 'new',
            internal_notes TEXT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS leadership (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            term_year TEXT NOT NULL DEFAULT '2025/26',
            category TEXT NOT NULL,
            role_title TEXT NOT NULL,
            name TEXT NOT NULL,
            organization TEXT NOT NULL,
            bio TEXT NULL,
            portrait_path TEXT NULL,
            display_order INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS business_opportunities (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            track TEXT NOT NULL,
            icon TEXT NOT NULL DEFAULT 'account_balance',
            corridor TEXT NOT NULL DEFAULT 'bilateral',
            summary TEXT NOT NULL,
            details TEXT NULL,
            status_label TEXT NOT NULL DEFAULT 'Active Project Pipeline',
            is_featured INTEGER NOT NULL DEFAULT 1,
            display_order INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS gallery_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            category TEXT NOT NULL DEFAULT 'Summits',
            image_path TEXT NOT NULL,
            caption TEXT NULL,
            event_date DATE NULL,
            display_order INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS site_settings (
            key_name TEXT PRIMARY KEY,
            key_value TEXT NULL,
            description TEXT NULL,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
SQL;
        $pdo->exec($schemaSql);

        // Seed default initial data
        self::seedInitialData($pdo);
    }

    public static function seedInitialData(PDO $pdo): void
    {
        // Admin (Default initial credentials: admin@slfbc.lk / Admin@SLFBC2026!)
        $defaultHash = password_hash('Admin@SLFBC2026!', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT OR IGNORE INTO admins (id, name, email, password_hash, role, is_active) VALUES (1, 'SLFBC Chief Administrator', 'admin@slfbc.lk', ?, 'super_admin', 1)");
        $stmt->execute([$defaultHash]);
        $upd = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE id = 1");
        $upd->execute([$defaultHash]);

        // Sectors
        $sectors = [
            [1, 'Maritime Logistics & Supply Chain', 'maritime-logistics', 1],
            [2, 'Energy, Power & Infrastructure', 'energy-infrastructure', 2],
            [3, 'Conglomerates & Diversified Holdings', 'conglomerates-diversified', 3],
            [4, 'Specialty Agriculture & Ceylon Tea', 'specialty-agriculture-tea', 4],
            [5, 'Hospitality, Leisure & Gastronomy', 'hospitality-leisure', 5],
            [6, 'Industrial Rubber & Manufacturing', 'industrial-rubber-manufacturing', 6],
            [7, 'ICT, Digital Engineering & Deeptech', 'ict-digital-engineering', 7],
            [8, 'Banking, Treasury & Trade Finance', 'banking-trade-finance', 8],
        ];
        $sectorStmt = $pdo->prepare("INSERT OR IGNORE INTO sectors (id, name, slug, display_order) VALUES (?, ?, ?, ?)");
        foreach ($sectors as $s) {
            $sectorStmt->execute($s);
        }

        // Members
        $members = [
            [1, 'CMA CGM Lanka (Pvt) Ltd', 'cma-cgm-lanka', 1, 'patron', 'France', 'Global leader in sea, land, air and logistics solutions connecting Sri Lankan ports to European and worldwide trade lanes.', 'https://www.cma-cgm.com', 1, 1, 1],
            [2, 'TotalEnergies Renewables South Asia', 'totalenergies-south-asia', 2, 'patron', 'France', 'Multi-energy company active in renewable energy project development, offshore solar, and sustainable clean infrastructure.', 'https://www.totalenergies.com', 1, 1, 2],
            [3, 'Hayleys PLC', 'hayleys-plc', 3, 'corporate', 'Sri Lanka', 'Premier diversified Sri Lankan conglomerate with extensive global export footprint in value-added transport, logistics and textiles.', 'https://www.hayleys.com', 1, 1, 3],
            [4, 'Dilmah Ceylon Tea Company PLC', 'dilmah-ceylon-tea', 4, 'corporate', 'Sri Lanka', 'Pioneer in single-origin, ethically produced 100% pure Ceylon tea with premium distribution across high-end French gourmet retailers.', 'https://www.dilmahtea.com', 1, 1, 4],
            [5, 'Schneider Electric Sri Lanka', 'schneider-electric', 2, 'corporate', 'France', 'Global digital automation and energy management leader delivering efficient, sustainable power infrastructure across South Asia.', 'https://www.se.com', 1, 1, 5],
            [6, 'John Keells Holdings PLC', 'john-keells-holdings', 3, 'corporate', 'Sri Lanka', 'Sri Lanka’s largest listed conglomerate operating key leisure assets, transport networks, and commercial developments including City of Dreams.', 'https://www.keells.com', 1, 1, 6],
            [7, 'Accor Hotels Group', 'accor-hotels', 5, 'corporate', 'France', 'World-leading hospitality group operating premium luxury and business hotel brands across Europe, Asia and the Indian Ocean.', 'https://group.accor.com', 1, 1, 7],
            [8, 'Michelin Lanka (Pvt) Ltd', 'michelin-lanka', 6, 'corporate', 'France', 'World benchmark in tire engineering and advanced elastomeric materials with manufacturing operations in Sri Lanka.', 'https://www.michelin.com', 1, 1, 8],
            [9, 'Aitken Spence PLC', 'aitken-spence', 1, 'corporate', 'Sri Lanka', 'Blue-chip conglomerate with market leadership in maritime transport, freight logistics, sustainable resorts, and power generation.', 'https://www.aitkenspence.com', 1, 1, 9],
        ];
        $mStmt = $pdo->prepare("INSERT OR IGNORE INTO members (id, name, slug, sector_id, tier, origin, short_description, website_url, is_featured, is_active, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($members as $m) {
            $mStmt->execute($m);
        }

        // News Categories
        $newsCats = [
            [1, 'Chamber Communiqués', 'chamber-communiques'],
            [2, 'Bilateral Delegations', 'bilateral-delegations'],
            [3, 'Trade Policy & Advisory', 'trade-policy-advisory'],
            [4, 'Member News', 'member-news'],
            [5, 'Press & Media Coverage', 'press-media-coverage'],
        ];
        $ncStmt = $pdo->prepare("INSERT OR IGNORE INTO news_categories (id, name, slug) VALUES (?, ?, ?)");
        foreach ($newsCats as $nc) {
            $ncStmt->execute($nc);
        }

        // News
        $news = [
            [1, 1, 'French Business Delegation Concludes Indian Ocean Logistics Tour', 'french-business-delegation-concludes-logistics-tour',
            'A high-level mission representing 14 French multinational industrial contractors evaluated deep-water port operations and off-grid green energy opportunities at the Port of Colombo.',
            '<p>A high-level commercial mission representing 14 French multinational industrial and engineering contractors recently concluded an extensive four-day evaluation tour of Sri Lanka’s logistics infrastructure and transshipment capabilities.</p><p>Coordinated by the Sri Lanka–France Business Council under the auspices of the Ceylon Chamber of Commerce and supported by the Embassy of France in Colombo, the delegation conducted strategic discussions with the Ministry of Ports and Shipping, the Board of Investment (BOI), and senior executive leadership of the Colombo Port Authority.</p><p>Key focus areas of the mission included evaluating deep-water container terminal operations, reviewing off-grid green port power transition pipelines, and exploring specialized cold-chain logistics hubs designed to serve high-value Indian Ocean shipping corridors.</p>',
            'assets/images/news-logistics.jpg', 'Colombo Secretariat', '2026-03-14 10:00:00', 'published', 1,
            'French Business Delegation Concludes Logistics Tour | SLFBC',
            'High-level French trade delegation visits Port of Colombo to evaluate logistics and green energy opportunities.'],
            [2, 2, '22nd Annual General Meeting Elects 2026/27 Executive Committee', '22nd-agm-elects-2026-27-executive-committee',
            'Shaameel Mohideen elected President of the Sri Lanka–France Business Council alongside senior corporate leaders at the 22nd AGM held under The Ceylon Chamber of Commerce.',
            '<p>The Sri Lanka–France Business Council (SLFBC) of The Ceylon Chamber of Commerce convened its 22nd Annual General Meeting in Colombo, graced by H.E. Rémi Lambert, Ambassador of the French Republic to Sri Lanka and the Maldives.</p><p>Shaameel Mohideen, Executive Director &amp; CEO of Spillburg Holdings (Pvt) Ltd, was elected President for the 2026/27 term, supported by Senior Vice President Zafir Hashim (John Keells Holdings PLC), Vice President Husni Salieh (Noyon Lanka), Honorary Treasurer Manura Wickramasinghe (Puritas / Hayleys Group), and Immediate Past President Andre Fernando (MAC Holdings).</p>',
            'assets/images/agm-governance.jpg', 'Chamber Secretariat', '2026-07-24 09:30:00', 'published', 1,
            '22nd AGM Elects 2026/27 Executive Committee | SLFBC',
            'Shaameel Mohideen elected President of the Sri Lanka–France Business Council at the 22nd AGM.'],
            [3, 3, 'Franco-Lankan Renewable Energy & Green Hydrogen Consortium Briefing', 'franco-lankan-renewable-energy-green-hydrogen-briefing',
            'French clean-tech engineering firms and Sri Lankan utility operators outline joint venture frameworks for offshore wind and micro-grid deployment.',
            '<p>Senior energy advisors from Paris and Colombo convened a technical roundtable focused on clean power grid modernization, solar storage, and green hydrogen infrastructure across Sri Lanka’s northern and western coastal corridors.</p>',
            'assets/images/opp-energy.jpg', 'Economic Desk', '2026-05-19 14:00:00', 'published', 1,
            'Franco-Lankan Renewable Energy Briefing | SLFBC',
            'Joint venture frameworks for offshore wind and renewable energy between France and Sri Lanka.'],
        ];
        $nStmt = $pdo->prepare("INSERT OR REPLACE INTO news (id, category_id, title, slug, excerpt, content, cover_image, author, published_at, status, is_featured, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($news as $n) {
            $nStmt->execute($n);
        }

        // Curated Wine Evening & Fashion Show 2026 Press Coverage, Photos & Videos
        $wineNewsFile = dirname(__DIR__, 2) . '/database/news_wine_evening_2026.php';
        if (file_exists($wineNewsFile)) {
            $wineArticles = require $wineNewsFile;
            $wnStmt = $pdo->prepare("INSERT OR REPLACE INTO news (id, category_id, title, slug, excerpt, content, cover_image, source_name, source_url, video_url, gallery_images, press_links, author, published_at, status, is_featured, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($wineArticles as $wa) {
                $wnStmt->execute([
                    $wa['id'], $wa['category_id'], $wa['title'], $wa['slug'], $wa['excerpt'], $wa['content'],
                    $wa['cover_image'], $wa['source_name'], $wa['source_url'], $wa['video_url'],
                    $wa['gallery_images'], $wa['press_links'], $wa['author'], $wa['published_at'],
                    $wa['status'], $wa['is_featured'], $wa['meta_title'], $wa['meta_description'],
                ]);
            }
        }

        // Events
        $events = [
            [1, '2026 Sri Lanka–France Bilateral Investment Forum', '2026-sri-lanka-france-bilateral-investment-forum',
            'Summit', '2026-10-22 09:00:00', '2026-10-24 18:00:00',
            'Hôtel de Crillon, Place de la Concorde & Hybrid Video Link', 'Paris, France',
            'Convening chief executives, institutional investors, and ministry delegates on sovereign infrastructure financing and Indo-Pacific commercial partnerships.',
            '<p>The premier annual gathering of French and Sri Lankan corporate leadership, sovereign finance authorities, and trade delegates. Held under the patronage of the Embassy of France and the Ceylon Chamber of Commerce.</p><p>The three-day forum features plenary sessions on maritime transshipment hubs, renewable hydrogen co-investments, luxury sustainable tourism, and technological collaboration under EU standards.</p>',
            'assets/images/investment-forum.jpg', '#register', 'open', 'published'],
            [2, 'Annual Bilateral Gala Dinner & Sovereign Trade Awards', 'annual-bilateral-gala-dinner-trade-awards',
            'Protocol Gala', '2026-02-02 19:30:00', '2026-02-02 23:00:00',
            'Official Residence of the Ambassador of France', 'Colombo, Sri Lanka',
            'Recognizing exemplary bilateral corporate achievements across specialty exports, sustainable investments, and bilateral industrial cooperation.',
            '<p>The Annual Bilateral Gala Dinner brings together council members, diplomats, and distinguished state representatives to celebrate outstanding contributions to Franco-Lankan commerce.</p><p>Awards presented include Bilateral Exporter of the Year, Sustainable Innovation Laureate, and Outstanding Bilateral Corporate Citizen.</p>',
            'assets/images/event-gala.jpg', null, 'closed', 'published'],
        ];
        $eStmt = $pdo->prepare("INSERT OR REPLACE INTO events (id, title, slug, category, start_datetime, end_datetime, venue, location_city, summary, description, cover_image, registration_url, registration_status, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($events as $ev) {
            $eStmt->execute($ev);
        }

        // Leadership (Term 2026/27 - Verified 22nd AGM)
        $leaders = [
            [1, '2026/27', 'president', 'President', 'Shaameel Mohideen', 'Spillburg Holdings (Pvt) Ltd', 'Executive Director & Chief Executive Officer of Spillburg Holdings. Elected President of the Sri Lanka–France Business Council at its 22nd Annual General Meeting, stewarding bilateral trade expansion, direct European enterprise connections, and cross-border investment corridors.', 'assets/images/president-shaameel.jpg', 1, 1],
            [2, '2026/27', 'vice_president', 'Senior Vice President', 'Zafir Hashim', 'John Keells Holdings PLC', 'Sector Head of Transportation and Senior Vice President at John Keells Holdings PLC, directing international supply chains, shipping lines, and maritime logistics infrastructure.', null, 2, 1],
            [3, '2026/27', 'vice_president', 'Vice President', 'Husni Salieh', 'Noyon Lanka (Pvt) Ltd', 'Senior Executive Director representing global apparel and lace manufacturing, spearheading strategic exports and sustainable supply lines into French and European fashion houses.', null, 3, 1],
            [4, '2026/27', 'officer', 'Honorary Treasurer', 'Manura Wickramasinghe', 'Puritas (Pvt) Ltd (Hayleys Group)', 'Head of Corporate Finance and Sustainable Environmental Systems at Puritas / Hayleys Group, championing green industrial purification and carbon-neutral clean technologies.', null, 4, 1],
            [5, '2026/27', 'officer', 'Immediate Past President', 'Andre Fernando', 'MAC Holdings (Pvt) Ltd', 'Chairman and Managing Director of MAC Holdings, providing senior advisory stewardship and bilateral continuity across logistics, aviation, and renewable maritime solutions.', null, 5, 1],
            [6, '2026/27', 'committee', 'Committee Member', 'Representative', 'A. Baur & Co. (Pvt) Ltd', 'Representing century-old Swiss-French-Sri Lankan agricultural innovation, high-tech industrial chemicals, and healthcare equipment.', null, 6, 1],
            [7, '2026/27', 'committee', 'Committee Member', 'Representative', 'Aitken Spence Travels (Pvt) Ltd', 'Representing premier luxury destination management, inbound French tourism growth, and sustainable hospitality corridors.', null, 7, 1],
            [8, '2026/27', 'committee', 'Committee Member', 'Representative', 'CEVA Logistics Lanka (Pvt) Ltd', 'Part of CMA CGM Group, delivering end-to-end multimodal contract freight logistics connecting Colombo to Le Havre and Marseille.', null, 8, 1],
            [9, '2026/27', 'committee', 'Committee Member', 'Representative', 'Diesel & Motor Engineering PLC (DIMO)', 'Engineering, mobility, and industrial power systems conglomerate active in French high-precision agricultural equipment and power distribution.', null, 9, 1],
            [10, '2026/27', 'committee', 'Committee Member', 'Representative', 'Universal Travel Bureau (Pvt) Ltd', 'Leading corporate travel management agency facilitating outbound executive trade delegations and diplomatic summits to France.', null, 10, 1],
        ];
        $lStmt = $pdo->prepare("INSERT OR IGNORE INTO leadership (id, term_year, category, role_title, name, organization, bio, portrait_path, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($leaders as $ld) {
            $lStmt->execute($ld);
        }

        // Business Opportunities
        $opps = [
            [1, 'Investment & Renewable Infrastructure', 'investment-renewable-infrastructure', 'Capital Projects', 'solar_power', 'inward_sri_lanka', 'Direct French EPC involvement in offshore wind farms in Mannar Basin, micro-grids, commercial green hydrogen generation, and port crane electrifications.', 'Active Project Pipeline', 1, 1],
            [2, 'High-Value Bilateral Trade & Exports', 'high-value-bilateral-trade-exports', 'Trade & Export', 'local_shipping', 'outward_france', 'Expansion of GI-certified Ceylon Cinnamon, ethical apparel supply lines, aircraft tire rubber components, and high-purity graphite into French aerospace tiers.', 'Bilateral Matchmaking', 1, 2],
            [3, 'Market Entry & Regulatory Navigation', 'market-entry-regulatory-navigation', 'Advisory', 'gavel', 'bilateral', 'Step-by-step establishment advisory, corporate taxation optimization, BOI Section 17 incentive structuring, and local partner vetting.', 'Statutory Roadmaps', 1, 3],
            [4, 'Maritime & Supply Chain Alliances', 'maritime-supply-chain-alliances', 'Partnerships', 'hub', 'bilateral', 'Strengthening joint shipping consortia, cold chain logistics for perishables, port equipment supply, and French multimodal network integration.', 'Supply Logistics', 1, 4],
            [5, 'Luxury Tourism & Culinary Exchange', 'luxury-tourism-culinary-exchange', 'Hospitality', 'hotel', 'inward_sri_lanka', 'Co-investments in regenerative luxury eco-resorts, French hospitality brand expansions in Colombo, and bilateral Sommelier and gastronomy training institutes.', 'Boutique Assets', 1, 5],
            [6, 'Software Engineering & AI Venture Alliances', 'software-engineering-ai-venture-alliances', 'Deeptech', 'terminal', 'outward_france', 'Pairing top-quartile Sri Lankan enterprise software engineers with French Station F startups, European fintech operators, and Agritech R&D centers.', 'Engineering Corridors', 1, 6],
        ];
        $oStmt = $pdo->prepare("INSERT OR IGNORE INTO business_opportunities (id, title, slug, track, icon, corridor, summary, status_label, is_featured, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($opps as $op) {
            $oStmt->execute($op);
        }

        // Site Settings
        $settings = [
            ['site_name', 'Sri Lanka–France Business Council', 'Official Council Name'],
            ['secretariat_address', '50, Nawam Mawatha, Colombo 02, Sri Lanka', 'Official Secretariat Address at Ceylon Chamber'],
            ['secretariat_phone', '+94 11 558 8800', 'Secretariat Telephone'],
            ['paris_phone', '+33 1 45 61 00', 'Paris Liaison Phone'],
            ['secretariat_email', 'info@slfbc.lk', 'Public Enquiries Email'],
            ['official_secretariat_email', 'slfbc@chamber.lk', 'Internal Ceylon Chamber Secretariat Email'],
            ['committee_term', '2026/27', 'Current Committee Term Year'],
            ['historical_established_year', '2004', 'Council Founding Year'],
            ['member_count_display', '70+ Corporate Members (Verified)', 'Verified Membership Display'],
            ['bilateral_announcement', 'Executive Committee 2026/27 Convened — Bilateral Facilitation Active', 'Top Banner Announcement Text'],
            ['president_quote', 'Our bilateral mission is dedicated to fostering tangible, high-value joint ventures between Sri Lanka and France, bridging enterprise innovation with sovereign institutional support.', 'Presidential Quote on Homepage'],
        ];
        $stStmt = $pdo->prepare("INSERT OR IGNORE INTO site_settings (key_name, key_value, description) VALUES (?, ?, ?)");
        foreach ($settings as $st) {
            $stStmt->execute($st);
        }
    }

    private static function ensureSqliteMigrations(PDO $pdo): void
    {
        try {
            $cols = [];
            foreach ($pdo->query("PRAGMA table_info(news)")->fetchAll() as $c) {
                $cols[$c['name']] = true;
            }
            foreach (['source_name', 'source_url', 'video_url', 'gallery_images', 'press_links'] as $col) {
                if (!isset($cols[$col])) {
                    $pdo->exec("ALTER TABLE news ADD COLUMN {$col} TEXT NULL");
                }
            }
        } catch (\Throwable $e) {
            error_log('SQLite migration notice: ' . $e->getMessage());
        }
    }

    public static function setPdo(?PDO $pdo): void
    {
        self::$pdo = $pdo;
    }
}
