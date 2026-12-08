<?php
/**
 * Shared content: ported verbatim from the Next.js site's lib/site.ts.
 * Keep this file's data in sync with that source if the copy changes there.
 */

function unsplash(string $id, int $w = 1200, int $q = 75): string
{
    return "https://images.unsplash.com/photo-{$id}?q={$q}&w={$w}&auto=format&fit=crop";
}

$images = [
    'hero' => [
        'src' => unsplash('1438232992991-995b7058bbb3', 2000, 80),
        'alt' => 'Worshippers with hands raised during a church service at golden hour',
    ],
    'teamLaughing' => [
        'src' => unsplash('1522202176988-66273c2fd55f', 1200),
        'alt' => 'Team members smiling while collaborating around laptops',
    ],
    'teamWorkshop' => [
        'src' => unsplash('1552664730-d307ca884978', 1200),
        'alt' => 'Team planning a project with sticky notes on a whiteboard',
    ],
    'community' => [
        'src' => unsplash('1511632765486-a01980e01a18', 1000),
        'alt' => 'Friends standing arm in arm watching the sunset together',
    ],
    'cathedral' => [
        'src' => unsplash('1473177104440-ffee2f376098', 2000, 80),
        'alt' => 'Sunlight filling the nave of a grand cathedral',
    ],
];

$goals = [
    [
        'id' => 'reach',
        'title' => 'Reach people',
        'line' => 'Marketing, video, websites, apps and design to help people find your church.',
        'services' => [
            ['id' => 'digital-marketing', 'title' => 'Digital marketing', 'page' => 'digital-marketing',
                'line' => 'Social, search and campaigns that put Sunday and midweek in front of people who have never sat in the room.'],
            ['id' => 'email-marketing', 'title' => 'Email marketing', 'page' => 'email-marketing',
                'line' => 'Weekly notes, event reminders and giving follow-ups that reach the inbox.'],
            ['id' => 'video-editing', 'title' => 'Video editing and production', 'page' => 'video-editing',
                'line' => 'Sermon cuts, event recaps and short clips ready for YouTube and the lobby screen.'],
            ['id' => 'website-development', 'title' => 'Website development and monthly church website care', 'page' => 'website-development',
                'line' => 'A church site with sermons, events and giving, and monthly care after it goes live.',
                'projects' => ['Word and Life Church', 'Spirit of Life Ministries', 'Winback Church']],
            ['id' => 'web-design', 'title' => 'Web design', 'page' => 'web-design',
                'line' => 'Layouts for first-time visitors: where to park, when you meet, and how to ask for prayer.',
                'projects' => ['Word and Life Church', 'Spirit of Life Ministries', 'Winback Church']],
            ['id' => 'mobile-app-development', 'title' => 'Mobile app development, including Bible study and verse memory apps', 'page' => 'mobile-app-development',
                'line' => 'A phone app for sermons, events and notes, including Bible study and verse memory apps.'],
            ['id' => 'graphic-design', 'title' => 'Graphic, brand and print design', 'page' => 'graphic-design',
                'line' => 'Sunday slides, social posts, print, and a mark that still looks like your church at phone size.'],
            ['id' => 'it-care', 'title' => 'Email, hosting and IT care',
                'line' => 'Church email, website hosting and day-to-day IT help.'],
        ],
    ],
    [
        'id' => 'run',
        'title' => 'Run your church',
        'line' => 'Church software, reports and automation for the work behind Sunday.',
        'services' => [
            ['id' => 'church-crm', 'title' => 'Church CRM and Sunday school management software', 'page' => 'church-crm',
                'line' => 'Members, attendance, donations and Sunday school in one system instead of a spreadsheet and three inboxes.'],
            ['id' => 'data-analytics', 'title' => 'Data analytics, data cleaning and NGO reporting', 'page' => 'data-analytics',
                'line' => 'Attendance, giving and site numbers in one view, with clean data and reports for NGOs.'],
            ['id' => 'system-automation', 'title' => 'System automation (n8n, Microsoft Power Automate)', 'page' => 'system-automation',
                'line' => 'Connect giving, email and your member list so a new visitor is not typed in by hand three times.'],
        ],
    ],
    [
        'id' => 'publishing',
        'title' => 'Publish and translate',
        'line' => 'Books, translation and Nepali learning material.',
        'services' => [
            ['id' => 'book-publishing', 'title' => 'Book editing, typesetting and publishing support',
                'line' => 'Editing, page layout and help getting a book ready to publish.'],
            ['id' => 'sermons-to-books', 'title' => 'Sermons and podcasts into books',
                'line' => 'Turn spoken sermons and podcasts into written books.'],
            ['id' => 'translation', 'title' => 'Translation: health, legal and theology',
                'line' => 'Translation of health, legal and theology texts.'],
            ['id' => 'preeti-unicode', 'title' => 'Preeti to Unicode conversion',
                'line' => 'Convert Nepali text written in the old Preeti font to Unicode.'],
            ['id' => 'nepali-curriculum', 'title' => 'Sunday school and youth curriculum in Nepali',
                'line' => 'Sunday school and youth lessons written in Nepali.'],
            ['id' => 'nepali-audio', 'title' => 'Nepali audiobooks and audio lessons',
                'line' => 'Books and lessons recorded as audio in Nepali.'],
            ['id' => 'nepali-guides', 'title' => 'Nepali computing and AI guides',
                'line' => 'Plain guides to computers and AI, written in Nepali.'],
        ],
    ],
    [
        'id' => 'learn',
        'title' => 'Learn skills',
        'line' => 'Classes and coaching in AI, research methods, Python and data.',
        'services' => [
            ['id' => 'ai-ml-classes', 'title' => 'Online AI/ML classes in Nepali',
                'line' => 'AI and machine learning classes taught online in Nepali.'],
            ['id' => 'ai-training', 'title' => 'AI training for schools, NGOs and church offices',
                'line' => 'Practical AI training for schools, NGOs and church offices.'],
            ['id' => 'research-coaching', 'title' => 'Research methods coaching',
                'line' => 'Coaching on how to do research. Coaching only, no thesis writing.'],
            ['id' => 'data-courses', 'title' => 'Python, SQL and data courses',
                'line' => 'Courses in Python, SQL and working with data.'],
        ],
    ],
    [
        'id' => 'data-ai',
        'title' => 'Data and AI',
        'line' => 'Speech data, AI testing, transcription and data work.',
        'services' => [
            ['id' => 'speech-data', 'title' => 'Speech data collection and labelling', 'pilot' => true,
                'line' => 'Collecting and labelling speech recordings.'],
            ['id' => 'ai-testing', 'title' => 'Testing AI products for Nepali accuracy and safety', 'pilot' => true,
                'line' => 'Checking how well an AI product handles Nepali, and whether it is safe to use.'],
            ['id' => 'voice-assistants', 'title' => 'Nepali voice assistants', 'pilot' => true,
                'line' => 'Voice assistants for Nepali speakers.'],
            ['id' => 'transcription', 'title' => 'Transcription and subtitles, checked by a person',
                'line' => 'Transcripts and subtitles, reviewed by a person.'],
            ['id' => 'clinical-data', 'title' => 'Clinical data management support',
                'line' => 'Help managing and checking clinical data.'],
            ['id' => 'subscription-software', 'title' => 'Subscription software for bookings, attendance and members',
                'line' => 'Subscription software for bookings, attendance and member lists.'],
            ['id' => 'web-data', 'title' => 'Web data and lead research',
                'line' => 'Finding and collecting data from the web, and researching leads.'],
        ],
    ],
];

$projects = [
    [
        'title' => 'Joshua Project',
        'group' => 'church',
        'description' => 'Maps, stats, and prayer guides for unreached people groups, used by mission teams worldwide.',
        'tech' => ['Data Visualization', 'Interactive Maps', 'Mission Resources'],
        'url' => 'https://joshuaproject.net',
        'image' => ['src' => unsplash('1524661135-423995f22d0b', 900), 'alt' => 'Vintage world map representing global missions'],
    ],
    [
        'title' => 'Word and Life Church',
        'group' => 'church',
        'description' => 'A Pittsburgh-based church connecting people to God through His Word, reaching thousands in Nepal through media and Bible training.',
        'tech' => ['Church Website', 'Media Integration', 'E-commerce'],
        'url' => 'https://wordandlifechurch.com',
        'image' => ['src' => '/assets/images/word-and-life-church-site.webp', 'alt' => 'Word and Life Church home page, with the heading Connecting people to God through His Word and the latest sermon video'],
    ],
    [
        'title' => 'Spirit of Life Ministries',
        'group' => 'church',
        'description' => 'Sunday services, sermons, events, a bookstore, and a blog.',
        'tech' => ['Ministry Platform', 'Content Management', 'Event Calendar'],
        'url' => 'https://spiritoflifeministries.co',
        'image' => ['src' => '/assets/images/spirit-of-life-site.webp', 'alt' => 'Spirit of Life Ministries home page, with the heading Welcome to Spirit of Life Ministries over a photo of the congregation in worship'],
    ],
    [
        'title' => 'Winback Church',
        'group' => 'church',
        'description' => 'A church with the mission to "Win Back The World in Christ" — Sunday services, sermons, worship songs, and church events.',
        'tech' => ['Church Website', 'Worship Resources', 'Event Management'],
        'url' => 'https://winbackchurch.com',
        'image' => ['src' => '/assets/images/winback-church-site.webp', 'alt' => 'Win Back Church home page, with the heading Win Back the World in Christ and a card showing this Sunday\'s service time and place'],
    ],
    [
        'title' => 'Train and Motivate',
        'group' => 'business',
        'description' => 'Leadership coaching and training platform led by Brian Ward, offering programs for purpose, resilience, and team building.',
        'tech' => ['Coaching Platform', 'Training Programs', 'Booking System'],
        'url' => 'https://trainandmotivate.com.au',
        'image' => ['src' => '/assets/images/train-and-motivate-site.webp', 'alt' => 'Train and Motivate home page, with the heading Build Stronger Leaders. Create Better Teams. next to a photo of Brian Ward'],
    ],
    [
        'title' => 'ARR Remodeling LLC',
        'group' => 'business',
        'description' => 'A remodeling company specializing in kitchen and bathroom renovations, room additions, and home improvement services.',
        'tech' => ['Portfolio Gallery', 'Service Showcase', 'Client Testimonials'],
        'url' => 'https://arrremodelingllc.com',
        'image' => ['src' => '/assets/images/arr-remodeling-site.webp', 'alt' => 'ARR Remodeling home page, with the heading We Build Kitchens and Bathrooms Pittsburgh Loves over a photo of a remodeled kitchen'],
    ],
    [
        'title' => 'SBMMS',
        'group' => 'business',
        'description' => 'A reliable medical instruments supplier in Nepal — an e-commerce site with product catalogs and ordering for healthcare facilities.',
        'tech' => ['E-commerce', 'Product Catalog', 'Medical Equipment'],
        'url' => 'https://sbmms.com.np',
        'image' => ['src' => '/assets/images/sbmms-site.webp', 'alt' => 'SBMMS home page, with the heading Sewa Bio Medical and Medicine Supplier next to a photo of medical supplies'],
    ],
    [
        'title' => 'Life Line Enterprises',
        'group' => 'business',
        'description' => 'A nutraceutical and pharmaceutical marketing company in Kathmandu, supplying pharmacies across Nepal with a certified, clearly labelled product range.',
        'tech' => ['Product Catalog', 'Corporate Website', 'Pharmaceutical Marketing'],
        'url' => 'https://lifelineenterprisesnepal.com',
        'image' => ['src' => '/assets/images/life-line-site.webp', 'alt' => 'Life Line Enterprises home page, with the heading Your Lifeline to Everyday Health and Wellness next to a photo of a supplement bottle and capsules'],
    ],
    [
        'title' => 'Ealiza Brows',
        'group' => 'business',
        'description' => 'A beauty service provider specializing in eyebrow shaping and treatments, with services, pricing, booking, and a work portfolio.',
        'tech' => ['Booking System', 'Service Gallery', 'E-commerce'],
        'url' => 'https://ealizabrows.com',
        'image' => ['src' => '/assets/images/ealiza-brows-site.webp', 'alt' => 'Ealiza Brows home page, with the heading Eyebrow Threading and Shaping and a Book an Appointment button'],
    ],
    [
        'title' => 'HN Music Lesson',
        'group' => 'business',
        'description' => 'Online guitar lessons from a Pittsburgh-based instructor, with video courses, a course bundle offer, and payment checkout.',
        'tech' => ['Online Courses', 'Video Lessons', 'E-commerce'],
        'url' => 'https://hnmusiclesson.com',
        'image' => ['src' => '/assets/images/hn-music-site.webp', 'alt' => 'HN Music home page, with the heading Learn Guitar Lessons with the best at HN Music over three photos of the instructor playing electric guitar'],
    ],
    [
        'title' => "Bista's Party Rentals",
        'group' => 'business',
        'description' => 'Chair and table rentals with delivery for weddings and parties across the Pittsburgh area, with a quote request that carries your picks into the form.',
        'tech' => ['Rental Catalog', 'Quote Requests', 'Local Business'],
        'url' => 'https://bistaspartyrentals.com',
        'image' => ['src' => '/assets/images/bistas-party-rentals-site.webp', 'alt' => 'Bista\'s Party Rentals home page, with the heading Affordable Chair and Table Rentals in the Pittsburgh Area next to a photo of a white table and folding chairs'],
    ],
];

$serviceImages = [
    'digital-marketing' => ['src' => unsplash('1460925895917-afdab827c52f', 1400), 'alt' => 'Laptop showing marketing analytics dashboards'],
    'email-marketing' => ['src' => unsplash('1563986768609-322da13575f3', 1400), 'alt' => 'Person managing email on a laptop and phone'],
    'website-development' => ['src' => unsplash('1498050108023-c5249f4df085', 1400), 'alt' => 'MacBook with program code on the screen'],
    'mobile-app-development' => ['src' => unsplash('1512941937669-90a1b58e7e9c', 1400), 'alt' => 'Smartphone displaying a grid of mobile apps'],
    'data-analytics' => ['src' => unsplash('1551288049-bebda4e38f71', 1400), 'alt' => 'Analytics dashboards with charts on a dark screen'],
    'church-crm' => ['src' => unsplash('1519389950473-47ba0277781c', 1400), 'alt' => 'Team collaborating around a table with laptops'],
    'graphic-design' => ['src' => unsplash('1626785774573-4b799315345d', 1400), 'alt' => 'Designer workspace with creative software shortcut keys'],
    'web-design' => ['src' => '/assets/images/web-design-church-mockup.webp', 'width' => 1672, 'height' => 941,
        'alt' => 'The Word and Life Church website shown on a desktop monitor, laptop, tablet and phone, under the heading Beautiful, Modern Church Websites'],
    'video-editing' => ['src' => unsplash('1574717024653-61fd2cf4d44d', 1400), 'alt' => 'Video editing timeline on a computer screen'],
    'system-automation' => ['src' => unsplash('1518770660439-4636190af475', 1400), 'alt' => 'Close-up of an electronic circuit board'],
];

/** Every service from every goal, in page order. */
function all_services(array $goals): array
{
    return array_merge(...array_column($goals, 'services'));
}
