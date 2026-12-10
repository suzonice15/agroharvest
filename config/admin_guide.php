<?php

/*
 | User manual shown in Admin → User guide, and as the "How to use this page" box on every screen.
 | where : where this data appears on the public website
 | url   : route name of that public page (optional)
 | steps : how to enter the data
 | tips  : good to know
 */
return [
    'stories' => [
        'where' => 'Our Stories page, the homepage "Stories" section and the Our Stories menu.',
        'url' => 'stories.index',
        'steps' => [
            'Click "Add story".',
            'Type the Title and pick a Category (categories are managed under Dropdown lists → Story categories).',
            'Write a short summary (shown on cards) and the full story. A blank line starts a new paragraph; start a line with "## " for a heading.',
            'Upload a cover image (recommended 1600 × 1000 px) or choose one from the library.',
            'Tick "Show as featured" to place it in the big featured slot, then click Create story.',
        ],
        'tips' => ['The web address (URL) is created automatically from the title and stays the same when you edit.', 'The newest featured story is the large one on the homepage.'],
    ],
    'news' => [
        'where' => 'Newsroom page, its detail pages and the homepage news strip.',
        'url' => 'news.index',
        'steps' => ['Click "Add news article".', 'Fill title, type, summary and content.', 'Upload a cover image (1600 × 1000 px).', 'Set the publish date and save.'],
        'tips' => ['Articles are sorted by publish date, newest first.', 'News types come from Dropdown lists → News types.'],
    ],
    'products' => [
        'where' => 'Products and Services page, product detail pages, the footer links and the homepage.',
        'url' => 'products.index',
        'steps' => ['Click "Add product".', 'Enter name, category, short summary and full description.', 'Write one key benefit per line in "Key benefits".', 'Upload an image (portrait 1200 × 1500 px).', 'Use Display order (small number = first) and tick "Show on homepage" if wanted.'],
        'tips' => ['Categories come from Dropdown lists → Product categories.'],
    ],
    'jobs' => [
        'where' => 'Careers page (open positions) and each job detail page with its application form.',
        'url' => 'careers.index',
        'steps' => ['Click "Add job opening".', 'Fill title, department, location and employment type.', 'Write responsibilities and requirements — one item per line.', 'Keep "Accepting applications" ticked while the job is open.'],
        'tips' => ['Untick "Accepting applications" to close a job without deleting it.', 'Applications arrive in Inbox → Job applications.'],
    ],
    'slides' => [
        'where' => 'The big image slider at the top of the homepage.',
        'url' => 'home',
        'steps' => ['Click "Add slide".', 'Upload a landscape image (1920 × 1080 px).', 'Describe the picture in one sentence (helps visually-impaired visitors and Google).', 'Set the order and keep "Show on homepage" ticked.'],
        'tips' => ['Three to five slides is ideal.', 'Untick "Show on homepage" to hide a slide without deleting it.'],
    ],
    'stats' => [
        'where' => 'The animated numbers on the homepage and About page.',
        'url' => 'about',
        'steps' => ['Click "Add statistic".', 'Enter the number, an optional suffix such as + or %, and a label.', 'Set the order.'],
        'tips' => ['Only enter figures you can prove — they are shown publicly.'],
    ],
    'team' => [
        'where' => 'The Leadership team section on the About page.',
        'url' => 'about',
        'steps' => ['Click "Add team member".', 'Enter name and role.', 'Upload a portrait photo (800 × 1067 px).'],
        'tips' => ['Use real photos with the person\'s permission.'],
    ],
    'values' => [
        'where' => 'The "Our values" cards on the About page.',
        'url' => 'about',
        'steps' => ['Click "Add value".', 'Enter a short title and a one or two sentence description.'],
        'tips' => [],
    ],
    'pillars' => [
        'where' => 'The pillar sections (with images) on the Sustainability page.',
        'url' => 'sustainability',
        'steps' => ['Click "Add pillar".', 'Enter title, description and upload an image (1200 × 800 px).', 'Pillars alternate image left / right automatically.'],
        'tips' => [],
    ],
    'goals' => [
        'where' => 'The goals list on the Sustainability page.',
        'url' => 'sustainability',
        'steps' => ['Click "Add goal".', 'Enter a title and a short description.'],
        'tips' => [],
    ],
    'culture' => [
        'where' => 'The "Life at Agro Harvest" benefits on the Careers page.',
        'url' => 'careers.index',
        'steps' => ['Click "Add culture item".', 'Enter a title and a short description.'],
        'tips' => [],
    ],
    'messages' => [
        'where' => 'Nothing is public. Messages sent through the Contact page land here.',
        'url' => 'contact',
        'steps' => ['Open a message to read it (it is then marked as read).', 'Click "Reply by email" to answer from your mail program.'],
        'tips' => ['Deleted messages go to Trash and can be restored.'],
    ],
    'applications' => [
        'where' => 'Nothing is public. Job applications from the Careers pages land here.',
        'url' => 'careers.index',
        'steps' => ['Open an application to read the cover letter.', 'Click "Download résumé" to get the uploaded CV.'],
        'tips' => ['The position name stays visible even if the job is deleted later.'],
    ],
    'subscribers' => [
        'where' => 'Nothing is public. Emails collected by the newsletter box in the footer.',
        'url' => 'home',
        'steps' => ['Use "Export CSV" to download all emails for your mailing tool.'],
        'tips' => ['Removing a subscriber moves them to Trash; if they sign up again they are restored automatically.'],
    ],
    'story_categories' => [
        'where' => 'The Category dropdown when you add a story, the filter tabs on Our Stories and the menu dropdown.',
        'url' => 'stories.index',
        'steps' => ['Click "Add story category" and type a name.', 'Use Display order to arrange the tabs.', 'Untick "Show in dropdown" to hide a category without deleting it.'],
        'tips' => ['A category that is used by stories cannot be deleted — hide it instead.'],
    ],
    'news_categories' => [
        'where' => 'The Type dropdown when you add news, the filter tabs on the Newsroom and the menu dropdown.',
        'url' => 'news.index',
        'steps' => ['Click "Add news type" and type a name.', 'Arrange with Display order.'],
        'tips' => ['A type that is used by articles cannot be deleted — hide it instead.'],
    ],
    'product_categories' => [
        'where' => 'The Category dropdown for products, the filter tabs on Products and Services, the menu and the footer links.',
        'url' => 'products.index',
        'steps' => ['Click "Add product category" and type a name.', 'Arrange with Display order.'],
        'tips' => ['A category that is used by products cannot be deleted — hide it instead.'],
    ],
    'job_types' => [
        'where' => 'The Employment type dropdown when you add a job (for example Full-time, Contract).',
        'url' => 'careers.index',
        'steps' => ['Click "Add employment type" and type a name.'],
        'tips' => ['A type that is used by a job cannot be deleted.'],
    ],
    'users' => [
        'where' => 'Nothing is public. These are the people who can log in to this admin panel.',
        'url' => null,
        'steps' => ['First create the role the person needs (Users & access → Roles).', 'Click "Add user", enter name, email and a password (8+ characters).', 'Choose the role. Share the email and password with the person safely.', 'Untick "Can log in" to block someone without deleting them.'],
        'tips' => ['You cannot delete yourself or the last administrator.', 'Deleted users go to Trash and can be restored.'],
    ],
    'roles' => [
        'where' => 'Nothing is public. A role decides which admin menus a user can see and what they may do there.',
        'url' => null,
        'steps' => ['Click "Add role" and give it a name, for example "Content editor".', 'In the permission table tick what the role may do for each menu: View, Add, Edit, Delete.', 'Menus without any tick are hidden from that user.', 'Assign the role to people in Users.'],
        'tips' => ['The Administrator role always has full access.', 'A role that still has users cannot be deleted.'],
    ],
    'settings' => [
        'where' => 'Footer, Contact page, SEO descriptions and social media icons on every page.',
        'url' => 'contact',
        'steps' => ['Open Site settings.', 'Update tagline, description, mission, vision, contact details and social links.', 'Click Save settings — changes are live immediately.'],
        'tips' => ['Leave a field empty to use the built-in default text.'],
    ],
    'seo' => [
        'where' => 'Search results (Google, Bing) and link previews when someone shares a page on Facebook, WhatsApp or LinkedIn.',
        'url' => 'home',
        'steps' => ['For every main page, set "Browser / Google title" and "Google description" under Page content (keep titles under 60 and descriptions under 160 characters).', 'Each story, news item and product uses its own title, short summary and cover image automatically.', 'Under Site settings → Search engines, paste your Google Search Console code, then submit https://your-domain/sitemap.xml in Search Console.', 'Optionally add a Google Analytics ID (G-XXXXXXXXXX).'],
        'tips' => ['The sitemap (/sitemap.xml) and robots.txt update by themselves.', 'Write a different title and summary for every page — Google ignores duplicates.', 'Use clear cover images at the recommended size; they become the preview picture when shared.'],
    ],
    'content' => [
        'where' => 'Every headline, paragraph, button label and picture written into the pages: Home, About, Sustainability, Careers, Contact, Stories, Newsroom, Products, plus the Privacy and Terms pages.',
        'url' => 'home',
        'steps' => ['Open Page content and pick a page tab (for example "Home page").', 'Change any text box or picture. Each box is named after the place it appears, such as "Hero · big headline".', 'Wrap a word in *stars* in a headline to colour it green, for example Growing a *Better* Tomorrow.', 'Click Save changes and open the page to see it.', 'Texts for stories, products, jobs, team and so on are edited in their own menus; the "Google title/description" boxes control search-result text.'],
        'tips' => ['Clear a box and save to go back to the original text.', 'Picture boxes show the recommended size.'],
    ],
    'visitors' => [
        'where' => 'Nothing is public. Shows how many people visit your website.',
        'url' => null,
        'steps' => ['Pick 7, 30 or 90 days.', 'Read unique visitors, page views, the busiest pages, devices, browsers and where visitors came from.'],
        'tips' => ['A "visitor" is counted once per day. Search-engine bots and logged-in admins are ignored.', 'No cookies are used and IP addresses are shortened for privacy.'],
    ],
];
