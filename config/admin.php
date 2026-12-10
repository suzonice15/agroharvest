<?php

/*
 | Admin panel definition. Each resource drives the generic CRUD screens.
 |
 | field types: text, textarea, richtext, number, date, select, checkbox, image, lines
 | 'options' for select: array, or "config:path" resolved at runtime.
 | 'actions': which screens exist (index, create, edit, show, delete)
 */
$full = ['index', 'create', 'edit', 'delete'];
// Shared definition for admin-editable dropdown lists (see App\Models\Option).
$opt = [
    'model' => \App\Models\Option::class, 'order' => ['sort', 'asc'], 'actions' => $full,
    'columns' => ['label' => 'Name', 'key' => 'Code', 'is_active' => 'Shown', 'sort' => 'Order'],
    'fields' => [
        ['name' => 'label', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:80', 'help' => 'This is the text visitors and editors see in the dropdown.'],
        ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0, 'help' => 'Smaller numbers come first.'],
        ['name' => 'is_active', 'label' => 'Show in dropdown', 'type' => 'checkbox', 'default' => true],
    ],
];

return [
    'groups' => [
        'Content' => ['stories', 'news', 'products', 'jobs'],
        'Homepage & About' => ['slides', 'stats', 'team', 'values'],
        'Sustainability & Careers' => ['pillars', 'goals', 'culture'],
        'Inbox' => ['messages', 'applications', 'subscribers'],
        'Dropdown lists' => ['story_categories', 'news_categories', 'product_categories', 'job_types'],
        'Users & access' => ['users', 'roles'],
    ],

    'resources' => [
        'stories' => [
            'model' => \App\Models\Story::class, 'label' => 'Stories', 'singular' => 'Story', 'icon' => 'book',
            'order' => ['published_at', 'desc'], 'actions' => $full, 'public' => 'stories.show', 'search' => ['title'],
            'columns' => ['image' => 'Image', 'title' => 'Title', 'category' => 'Category', 'published_at' => 'Published', 'is_featured' => 'Featured'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'rules' => 'nullable|alpha_dash|max:200', 'help' => 'Leave empty to generate from the title.'],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => 'config:agroharvest.story_categories', 'quick_add' => 'story_categories', 'rules' => 'required'],
                ['name' => 'excerpt', 'label' => 'Short summary', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:300'],
                ['name' => 'body', 'label' => 'Story content', 'type' => 'richtext', 'rules' => 'required|string'],
                ['name' => 'image', 'label' => 'Cover image', 'type' => 'image', 'rules' => 'required', 'size' => '1600 × 1000 px (landscape, 16:10)', 'min' => [1200, 750]],
                ['name' => 'author', 'label' => 'Author', 'type' => 'text', 'rules' => 'required|string|max:80', 'default' => 'Editorial Team'],
                ['name' => 'read_time', 'label' => 'Read time', 'type' => 'text', 'rules' => 'required|string|max:20', 'default' => '5 min read'],
                ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'date', 'rules' => 'required|date', 'default' => 'today'],
                ['name' => 'is_featured', 'label' => 'Show as featured', 'type' => 'checkbox'],
            ],
        ],

        'news' => [
            'model' => \App\Models\NewsArticle::class, 'label' => 'News', 'singular' => 'News article', 'icon' => 'news',
            'order' => ['published_at', 'desc'], 'actions' => $full, 'public' => 'news.show', 'search' => ['title'],
            'columns' => ['image' => 'Image', 'title' => 'Title', 'category' => 'Type', 'published_at' => 'Published'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'rules' => 'nullable|alpha_dash|max:200', 'help' => 'Leave empty to generate from the title.'],
                ['name' => 'category', 'label' => 'Type', 'type' => 'select', 'options' => 'config:agroharvest.news_categories', 'quick_add' => 'news_categories', 'rules' => 'required'],
                ['name' => 'excerpt', 'label' => 'Short summary', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:300'],
                ['name' => 'body', 'label' => 'Article content', 'type' => 'richtext', 'rules' => 'required|string'],
                ['name' => 'image', 'label' => 'Cover image', 'type' => 'image', 'rules' => 'required', 'size' => '1600 × 1000 px (landscape, 16:10)', 'min' => [1200, 750]],
                ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'date', 'rules' => 'required|date', 'default' => 'today'],
            ],
        ],

        'products' => [
            'model' => \App\Models\Product::class, 'label' => 'Products & Services', 'singular' => 'Product', 'icon' => 'box',
            'order' => ['sort', 'asc'], 'actions' => $full, 'public' => 'products.show', 'search' => ['name'],
            'columns' => ['image' => 'Image', 'name' => 'Name', 'category' => 'Category', 'is_featured' => 'Featured', 'sort' => 'Order'],
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => 'required|string|max:200'],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'rules' => 'nullable|alpha_dash|max:200', 'help' => 'Leave empty to generate from the name.'],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => 'config:agroharvest.product_categories', 'quick_add' => 'product_categories', 'rules' => 'required'],
                ['name' => 'summary', 'label' => 'Short summary', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:300'],
                ['name' => 'description', 'label' => 'Full description', 'type' => 'richtext', 'rules' => 'required|string'],
                ['name' => 'features', 'label' => 'Key benefits', 'type' => 'lines', 'rules' => 'nullable|string', 'help' => 'One benefit per line.'],
                ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'required', 'size' => '1200 × 1500 px (portrait, 4:5)', 'min' => [800, 1000]],
                ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
                ['name' => 'is_featured', 'label' => 'Show on homepage', 'type' => 'checkbox'],
            ],
        ],

        'jobs' => [
            'model' => \App\Models\JobOpening::class, 'label' => 'Job openings', 'singular' => 'Job opening', 'icon' => 'briefcase',
            'order' => ['posted_at', 'desc'], 'actions' => $full, 'public' => 'careers.show', 'search' => ['title'],
            'columns' => ['title' => 'Title', 'department' => 'Department', 'type' => 'Type', 'is_open' => 'Open', 'posted_at' => 'Posted'],
            'fields' => [
                ['name' => 'title', 'label' => 'Job title', 'type' => 'text', 'rules' => 'required|string|max:200'],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'rules' => 'nullable|alpha_dash|max:200', 'help' => 'Leave empty to generate from the title.'],
                ['name' => 'department', 'label' => 'Department', 'type' => 'text', 'rules' => 'required|string|max:60'],
                ['name' => 'location', 'label' => 'Location', 'type' => 'text', 'rules' => 'required|string|max:80'],
                ['name' => 'type', 'label' => 'Employment type', 'type' => 'select', 'options' => 'config:agroharvest.job_types', 'quick_add' => 'job_types', 'rules' => 'required'],
                ['name' => 'summary', 'label' => 'Short summary', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:300'],
                ['name' => 'responsibilities', 'label' => 'Responsibilities', 'type' => 'lines', 'rules' => 'required|string', 'help' => 'One item per line.'],
                ['name' => 'requirements', 'label' => 'Requirements', 'type' => 'lines', 'rules' => 'required|string', 'help' => 'One item per line.'],
                ['name' => 'posted_at', 'label' => 'Posted date', 'type' => 'date', 'rules' => 'required|date', 'default' => 'today'],
                ['name' => 'is_open', 'label' => 'Accepting applications', 'type' => 'checkbox', 'default' => true],
            ],
        ],

        'slides' => [
            'model' => \App\Models\Slide::class, 'label' => 'Hero slider', 'singular' => 'Slide', 'icon' => 'image',
            'order' => ['sort', 'asc'], 'actions' => $full,
            'columns' => ['image' => 'Image', 'alt' => 'Description', 'is_active' => 'Active', 'sort' => 'Order'],
            'fields' => [
                ['name' => 'image', 'label' => 'Slide image', 'type' => 'image', 'rules' => 'required', 'size' => '1920 × 1080 px (landscape, 16:9)', 'min' => [1600, 900], 'help' => 'Keep the main subject in the centre — the headline text sits on top of the left side.'],
                ['name' => 'alt', 'label' => 'Image description (for accessibility)', 'type' => 'text', 'rules' => 'required|string|max:200'],
                ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Show on homepage', 'type' => 'checkbox', 'default' => true],
            ],
        ],

        'stats' => [
            'model' => \App\Models\Stat::class, 'label' => 'Statistics', 'singular' => 'Statistic', 'icon' => 'chart',
            'order' => ['sort', 'asc'], 'actions' => $full,
            'columns' => ['value' => 'Number', 'suffix' => 'Suffix', 'label' => 'Label', 'sort' => 'Order'],
            'fields' => [
                ['name' => 'value', 'label' => 'Number', 'type' => 'number', 'rules' => 'required|integer|min:0'],
                ['name' => 'suffix', 'label' => 'Suffix (e.g. + or %)', 'type' => 'text', 'rules' => 'nullable|string|max:8'],
                ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'rules' => 'required|string|max:150'],
                ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ],
        ],

        'team' => [
            'model' => \App\Models\TeamMember::class, 'label' => 'Leadership team', 'singular' => 'Team member', 'icon' => 'users',
            'order' => ['sort', 'asc'], 'actions' => $full,
            'columns' => ['image' => 'Photo', 'name' => 'Name', 'role' => 'Role', 'sort' => 'Order'],
            'fields' => [
                ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'rules' => 'required|string|max:120'],
                ['name' => 'role', 'label' => 'Role / title', 'type' => 'text', 'rules' => 'required|string|max:120'],
                ['name' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => 'required', 'size' => '800 × 1067 px (portrait, 3:4)', 'min' => [600, 800]],
                ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
            ],
        ],

        'values' => ['group' => 'value', 'label' => 'Company values', 'singular' => 'Value', 'icon' => 'heart'] + ['model' => \App\Models\ContentItem::class, 'order' => ['sort', 'asc'], 'actions' => $full, 'columns' => ['title' => 'Title', 'text' => 'Text', 'sort' => 'Order'], 'fields' => [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:120'],
            ['name' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:500'],
            ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
        ]],

        'pillars' => ['group' => 'pillar', 'label' => 'Sustainability pillars', 'singular' => 'Pillar', 'icon' => 'leaf'] + ['model' => \App\Models\ContentItem::class, 'order' => ['sort', 'asc'], 'actions' => $full, 'columns' => ['image' => 'Image', 'title' => 'Title', 'sort' => 'Order'], 'fields' => [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:120'],
            ['name' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4, 'rules' => 'required|string|max:600'],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => 'required', 'size' => '1200 × 800 px (landscape, 3:2)', 'min' => [900, 600]],
            ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
        ]],

        'goals' => ['group' => 'goal', 'label' => 'Sustainability goals', 'singular' => 'Goal', 'icon' => 'target'] + ['model' => \App\Models\ContentItem::class, 'order' => ['sort', 'asc'], 'actions' => $full, 'columns' => ['title' => 'Title', 'text' => 'Text', 'sort' => 'Order'], 'fields' => [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:120'],
            ['name' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:500'],
            ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
        ]],

        'culture' => ['group' => 'culture', 'label' => 'Culture & benefits', 'singular' => 'Culture item', 'icon' => 'smile'] + ['model' => \App\Models\ContentItem::class, 'order' => ['sort', 'asc'], 'actions' => $full, 'columns' => ['title' => 'Title', 'text' => 'Text', 'sort' => 'Order'], 'fields' => [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:120'],
            ['name' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required|string|max:500'],
            ['name' => 'sort', 'label' => 'Display order', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'default' => 0],
        ]],

        'story_categories' => ['group' => 'story_category', 'label' => 'Story categories', 'singular' => 'Story category', 'icon' => 'tag'] + $opt,
        'news_categories' => ['group' => 'news_category', 'label' => 'News types', 'singular' => 'News type', 'icon' => 'tag'] + $opt,
        'product_categories' => ['group' => 'product_category', 'label' => 'Product categories', 'singular' => 'Product category', 'icon' => 'tag'] + $opt,
        'job_types' => ['group' => 'job_type', 'label' => 'Employment types', 'singular' => 'Employment type', 'icon' => 'tag'] + $opt,

        'users' => [
            'model' => \App\Models\User::class, 'label' => 'Users', 'singular' => 'User', 'icon' => 'user', 'with' => 'role',
            'order' => ['name', 'asc'], 'actions' => $full, 'search' => ['name', 'email'],
            'columns' => ['name' => 'Name', 'email' => 'Email', 'role_id' => 'Role', 'is_active' => 'Active', 'created_at' => 'Added'],
            'fields' => [
                ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'rules' => 'required|string|max:80'],
                ['name' => 'email', 'label' => 'Email (used to log in)', 'type' => 'text', 'rules' => 'required|email|max:120|unique:users,email,{id}'],
                ['name' => 'role_id', 'label' => 'Role', 'type' => 'select', 'options' => 'model:roles', 'rules' => 'required', 'help' => 'The role decides which menus this person can see and use. Create roles under Users & access → Roles.'],
                ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'rules' => 'min:8|max:100', 'help' => 'At least 8 characters. When editing, leave empty to keep the current password.'],
                ['name' => 'is_active', 'label' => 'Can log in', 'type' => 'checkbox', 'default' => true],
            ],
        ],

        'roles' => [
            'model' => \App\Models\Role::class, 'label' => 'Roles & permissions', 'singular' => 'Role', 'icon' => 'shield',
            'order' => ['id', 'asc'], 'actions' => $full, 'search' => ['name'],
            'columns' => ['name' => 'Role', 'description' => 'Description', 'permissions' => 'Menus'],
            'fields' => [
                ['name' => 'name', 'label' => 'Role name', 'type' => 'text', 'rules' => 'required|string|max:60'],
                ['name' => 'description', 'label' => 'Description', 'type' => 'text', 'rules' => 'nullable|string|max:200', 'help' => 'Example: "Writes stories and news but cannot change settings".'],
                ['name' => 'permissions', 'label' => 'Menu permissions', 'type' => 'permissions', 'rules' => 'nullable|array'],
            ],
        ],

        'messages' => [
            'model' => \App\Models\ContactMessage::class, 'label' => 'Contact messages', 'singular' => 'Message', 'icon' => 'mail',
            'order' => ['created_at', 'desc'], 'actions' => ['index', 'show', 'delete'], 'search' => ['name', 'email', 'subject'],
            'columns' => ['name' => 'Name', 'email' => 'Email', 'subject' => 'Subject', 'created_at' => 'Received', 'read_at' => 'Status'],
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'], ['name' => 'email', 'label' => 'Email', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'], ['name' => 'subject', 'label' => 'Subject', 'type' => 'text'],
                ['name' => 'message', 'label' => 'Message', 'type' => 'textarea'], ['name' => 'created_at', 'label' => 'Received', 'type' => 'date'],
            ],
        ],

        'applications' => [
            'model' => \App\Models\JobApplication::class, 'label' => 'Job applications', 'singular' => 'Application', 'icon' => 'file',
            'order' => ['created_at', 'desc'], 'actions' => ['index', 'show', 'delete'], 'search' => ['name', 'email'], 'with' => 'job',
            'columns' => ['name' => 'Applicant', 'email' => 'Email', 'job' => 'Position', 'created_at' => 'Received'],
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'], ['name' => 'email', 'label' => 'Email', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'], ['name' => 'job', 'label' => 'Position', 'type' => 'text'],
                ['name' => 'cover_letter', 'label' => 'Cover letter', 'type' => 'textarea'], ['name' => 'resume_path', 'label' => 'Résumé', 'type' => 'file'],
            ],
        ],

        'subscribers' => [
            'model' => \App\Models\Subscriber::class, 'label' => 'Newsletter subscribers', 'singular' => 'Subscriber', 'icon' => 'inbox',
            'order' => ['created_at', 'desc'], 'actions' => ['index', 'delete'], 'search' => ['email'], 'export' => true,
            'columns' => ['email' => 'Email', 'created_at' => 'Subscribed'],
            'fields' => [],
        ],
    ],

    // Site-wide settings (override config/agroharvest.php values)
    'settings' => [
        'Company' => [
            ['key' => 'tagline', 'label' => 'Tagline', 'type' => 'text'],
            ['key' => 'description', 'label' => 'Short company description (SEO & footer)', 'type' => 'textarea'],
            ['key' => 'mission', 'label' => 'Mission', 'type' => 'textarea'],
            ['key' => 'vision', 'label' => 'Vision', 'type' => 'textarea'],
        ],
        'Contact details' => [
            ['key' => 'contact.email', 'label' => 'Email', 'type' => 'text'],
            ['key' => 'contact.phone', 'label' => 'Phone', 'type' => 'text'],
            ['key' => 'contact.address', 'label' => 'Address', 'type' => 'text'],
            ['key' => 'contact.hours', 'label' => 'Opening hours', 'type' => 'text'],
        ],
        'Search engines (SEO) & analytics' => [
            ['key' => 'seo.verification', 'label' => 'Google Search Console verification code', 'type' => 'text', 'help' => 'Only the code from the meta tag: content="THIS-PART". Lets Google confirm you own the site.'],
            ['key' => 'seo.analytics_id', 'label' => 'Google Analytics ID', 'type' => 'text', 'help' => 'Looks like G-XXXXXXXXXX. Leave empty to switch analytics off.'],
        ],
        'Social media links' => [
            ['key' => 'social.Facebook', 'label' => 'Facebook URL', 'type' => 'text'],
            ['key' => 'social.LinkedIn', 'label' => 'LinkedIn URL', 'type' => 'text'],
            ['key' => 'social.Instagram', 'label' => 'Instagram URL', 'type' => 'text'],
            ['key' => 'social.YouTube', 'label' => 'YouTube URL', 'type' => 'text'],
        ],
    ],
];
