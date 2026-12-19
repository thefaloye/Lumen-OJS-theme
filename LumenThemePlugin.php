<?php

/**
 * @file plugins/themes/lumen/LumenThemePlugin.php
 *
 * Distributed under the GNU GPL v3.
 *
 * @class LumenThemePlugin
 *
 * @brief Lumen: an editorial, card-based journal theme for OJS 3.4.
 *        It is a child of the Default theme, so every inner page (article,
 *        issue, archive, login, search, ...) keeps working while the header,
 *        footer and journal homepage are replaced.
 */

namespace APP\plugins\themes\lumen;

use APP\core\Application;
use APP\template\TemplateManager;
use PKP\plugins\Hook;
use PKP\plugins\ThemePlugin;

class LumenThemePlugin extends ThemePlugin
{
    public const DEFAULT_PRIMARY = '#14284b';
    public const DEFAULT_ACCENT = '#c8963e';

    /**
     * @copydoc ThemePlugin::isActive()
     */
    public function isActive()
    {
        if ($this->isSessionDisabled()) {
            return true;
        }
        return parent::isActive();
    }

    /**
     * True when OJS runs without a session (CLI tools, scheduled tasks).
     * OJS 3.5 replaced SessionManager with PKPSessionGuard, so ask whichever exists.
     */
    protected function isSessionDisabled(): bool
    {
        if (class_exists('\\PKP\\core\\PKPSessionGuard')) {
            return (bool) \PKP\core\PKPSessionGuard::isSessionDisable();
        }
        if (class_exists('\\PKP\\session\\SessionManager')) {
            return (bool) \PKP\session\SessionManager::isDisabled();
        }
        return false;
    }

    /** True on OJS 3.5 or newer. */
    protected function isOjs35(): bool
    {
        try {
            $version = Application::get()->getCurrentVersion()->getVersionString();
        } catch (\Throwable $e) {
            return false;
        }
        return version_compare((string) $version, '3.5', '>=');
    }

    /**
     * Register options, styles, scripts, menu areas and hooks.
     */
    public function init()
    {
        $this->setParent('defaultthemeplugin');

        // The parent's typography and colour pickers are replaced by this
        // theme's own options, so hide the ones that would have no effect.
        foreach (['typography', 'baseColour', 'showDescriptionInJournalIndex', 'useHomepageImageAsHeader'] as $name) {
            $this->removeOption($name);
        }

        $this->registerOptions();

        // ---- Colours and fonts -------------------------------------------
        $primary = $this->safeColour($this->getOption('primaryColor'), self::DEFAULT_PRIMARY);
        $accent = $this->safeColour($this->getOption('accentColor'), self::DEFAULT_ACCENT);
        $useGoogleFonts = (bool) $this->getOption('useGoogleFonts');

        // Re-colour (and optionally re-type) every page that is still drawn by
        // the parent theme, by feeding extra LESS variables into its stylesheet.
        $lessVariables = '@primary:' . $primary . ';@bg-base:' . $primary . ';@text-bg-base:#fff;';
        if ($useGoogleFonts) {
            $lessVariables .= '@font:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;';
            $lessVariables .= '@font-heading:"Source Serif 4",Georgia,"Times New Roman",serif;';
        }
        $parentStyle = &$this->getStyle('stylesheet');
        if (is_array($parentStyle)) {
            $parentStyle['addLessVariables'] = ($parentStyle['addLessVariables'] ?? '') . "\n" . $lessVariables;
        }
        unset($parentStyle);

        if ($useGoogleFonts) {
            // Replace the parent's bundled Noto Sans with Inter + Source Serif 4.
            $this->removeStyle('font');
            $this->addStyle(
                'lumenFonts',
                'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&display=swap',
                ['baseUrl' => '']
            );
        }

        // Optional background of the light hero panel (empty = a soft tint of the primary colour)
        $heroBg = $this->safeColour($this->getOption('heroBackground'), '');

        // Colour tokens used by styles/lumen.css
        $this->addStyle(
            'lumenTokens',
            ':root{--lm-primary:' . $primary . ';--lm-accent:' . $accent . ';'
                . ($heroBg !== '' ? '--lm-hero-bg:' . $heroBg . ';' : '')
                . ($useGoogleFonts
                    ? '--lm-font:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;--lm-font-serif:"Source Serif 4",Georgia,"Times New Roman",serif;'
                    : '')
                . '}',
            ['inline' => true, 'priority' => TemplateManager::STYLE_SEQUENCE_LATE]
        );
        // ?v= makes browsers (and CDNs) fetch the file again whenever it changes
        $this->addStyle('lumen', 'styles/lumen.css?v=' . $this->assetVersion('styles/lumen.css'), ['priority' => TemplateManager::STYLE_SEQUENCE_LAST]);

        $this->addScript('lumen', 'js/lumen.js?v=' . $this->assetVersion('js/lumen.js'));

        // ---- Navigation menu areas ---------------------------------------
        // Assign a navigation menu to each one under Website > Navigation Menus.
        $this->addMenuArea(['primary', 'user', 'lumenTopbar', 'lumenFooterQuick', 'lumenFooterPolicies']);

        // ---- Template data ------------------------------------------------
        Hook::add('TemplateManager::display', [$this, 'loadTemplateData']);
    }

    /**
     * Theme options shown under Website > Appearance > Theme.
     */
    protected function registerOptions(): void
    {
        $this->addOption('primaryColor', 'FieldColor', [
            'label' => __('plugins.themes.lumen.option.primaryColor.label'),
            'description' => __('plugins.themes.lumen.option.primaryColor.description'),
            'default' => self::DEFAULT_PRIMARY,
        ]);
        $this->addOption('accentColor', 'FieldColor', [
            'label' => __('plugins.themes.lumen.option.accentColor.label'),
            'description' => __('plugins.themes.lumen.option.accentColor.description'),
            'default' => self::DEFAULT_ACCENT,
        ]);
        $this->addOption('useGoogleFonts', 'FieldOptions', [
            'label' => __('plugins.themes.lumen.option.useGoogleFonts.label'),
            'description' => __('plugins.themes.lumen.option.useGoogleFonts.description'),
            'options' => [
                ['value' => true, 'label' => __('plugins.themes.lumen.option.useGoogleFonts.option')],
            ],
            'default' => true,
        ]);

        $this->addOption('heroStyle', 'FieldOptions', [
            'type' => 'radio',
            'label' => __('plugins.themes.lumen.option.heroStyle.label'),
            'description' => __('plugins.themes.lumen.option.heroStyle.description'),
            'options' => [
                ['value' => 'split', 'label' => __('plugins.themes.lumen.option.heroStyle.split')],
                ['value' => 'brand', 'label' => __('plugins.themes.lumen.option.heroStyle.brand')],
            ],
            'default' => 'split',
        ]);

        $text = [
            'heroBackground' => 'FieldText',
            'latestCount' => 'FieldText',
            'previousIssues' => 'FieldText',
            'journalStats' => 'FieldTextarea',
            'statsButtonLabel' => 'FieldText',
            'statsButtonUrl' => 'FieldText',
            'topbarTagline' => 'FieldText',
            'heroEyebrow' => 'FieldText',
            'heroSubtitle' => 'FieldText',
            'heroText' => 'FieldTextarea',
            'highlights' => 'FieldTextarea',
            'teamLead' => 'FieldTextarea',
            'principles' => 'FieldTextarea',
            'subjectScope' => 'FieldTextarea',
            'indexing' => 'FieldTextarea',
            'newsletterAction' => 'FieldText',
            'footerTagline' => 'FieldText',
            'social' => 'FieldTextarea',
            'floatWhatsapp' => 'FieldText',
            'floatMessenger' => 'FieldText',
            'floatTelegram' => 'FieldText',
            'floatFacebook' => 'FieldText',
            'floatLinkedin' => 'FieldText',
            'floatX' => 'FieldText',
            'floatInstagram' => 'FieldText',
            'floatYoutube' => 'FieldText',
            'floatEmail' => 'FieldText',
            'floatEmailSubject' => 'FieldText',
        ];
        foreach ($text as $name => $type) {
            $this->addOption($name, $type, [
                'label' => __('plugins.themes.lumen.option.' . $name . '.label'),
                'description' => __('plugins.themes.lumen.option.' . $name . '.description'),
                'default' => '',
            ]);
        }
    }

    /**
     * Assign the `$lumen` array used by the header, footer and homepage.
     *
     * @param string $hookName
     * @param array $args [TemplateManager, &template, &output]
     */
    public function loadTemplateData($hookName, $args)
    {
        $templateMgr = $args[0];
        $request = Application::get()->getRequest();
        $context = $request->getContext();

        $highlights = [];
        foreach ($this->pairs($this->getOption('highlights'), 3) as $i => [$title, $text, $icon]) {
            $highlights[] = [
                'title' => $title,
                'text' => $text,
                'icon' => $this->pickIcon($icon, $title . ' ' . $text, self::HIGHLIGHT_RULES, ['check-circle', 'star', 'award', 'bookmark'][$i % 4]),
            ];
        }
        if (!$highlights && !$this->hasValue('highlights')) {
            foreach ([1 => 'users', 2 => 'lock-open', 3 => 'bar-chart', 4 => 'file-text'] as $i => $icon) {
                $highlights[] = [
                    'title' => __('plugins.themes.lumen.default.highlight' . $i . '.title'),
                    'text' => __('plugins.themes.lumen.default.highlight' . $i . '.text'),
                    'icon' => $icon,
                ];
            }
        }

        $scope = [];
        foreach ($this->pairs($this->getOption('subjectScope'), 2) as $i => [$subject, $icon]) {
            $scope[] = [
                'name' => $subject,
                'icon' => $this->pickIcon($icon, $subject, self::SCOPE_RULES, ['book-open', 'compass', 'lightbulb', 'layers'][$i % 4]),
            ];
        }

        // Figures shown in the card under the Subject Scope list: "1-2 weeks | Time to first decision"
        $stats = [];
        foreach ($this->pairs($this->getOption('journalStats'), 2) as [$value, $label]) {
            if ($value !== '' && count($stats) < 6) {
                $stats[] = ['value' => $value, 'label' => $label];
            }
        }
        $statsUrl = $this->safeUrl((string) $this->getOption('statsButtonUrl'));
        $statsLabel = trim((string) $this->getOption('statsButtonLabel'));

        $principles = [];
        foreach ($this->pairs($this->getOption('principles'), 2) as [$title, $text]) {
            if ($title !== '-') { // a lone dash means "show none"
                $principles[] = ['title' => $title, 'text' => $text];
            }
        }
        if (!$principles && !$this->hasValue('principles')) {
            foreach (['independence', 'integrity', 'fairness', 'quality'] as $key) {
                $principles[] = [
                    'title' => __('plugins.themes.lumen.default.principle.' . $key . '.title'),
                    'text' => __('plugins.themes.lumen.default.principle.' . $key . '.text'),
                ];
            }
        }

        // Initials for the editorial team avatars ({$name|lumen_initials})
        try {
            if (!isset($templateMgr->registered_plugins['modifier']['lumen_initials'])) {
                $templateMgr->registerPlugin('modifier', 'lumen_initials', [$this, 'initials']);
            }
        } catch (\Throwable $e) {
            error_log('Lumen: could not register lumen_initials: ' . $e->getMessage());
        }

        $indexing = [];
        foreach ($this->pairs($this->getOption('indexing'), 3) as [$name, $url, $image]) {
            $indexing[] = ['name' => $name, 'url' => $this->safeUrl($url), 'image' => $this->safeUrl($image)];
        }

        $social = [];
        foreach ($this->pairs($this->getOption('social'), 2) as [$label, $url]) {
            if ($this->safeUrl($url) !== '') {
                $social[] = [
                    'label' => $label,
                    'url' => $this->safeUrl($url),
                    'icon' => $this->pickIcon('', $label . ' ' . $url, self::SOCIAL_RULES, 'globe'),
                ];
            }
        }

        $ojs35 = $this->isOjs35();
        $journalName = $context ? (string) $context->getLocalizedName() : '';

        $templateMgr->assign('lumen', [
            'topbarTagline' => $this->textOr('topbarTagline', 'plugins.themes.lumen.default.topbarTagline'),
            'footerTagline' => $this->textOr('footerTagline', 'plugins.themes.lumen.default.topbarTagline'),
            'heroEyebrow' => $this->textOr('heroEyebrow', 'plugins.themes.lumen.default.heroEyebrow'),
            'heroSubtitle' => $this->textOr('heroSubtitle', 'plugins.themes.lumen.default.heroSubtitle'),
            'heroText' => $this->textOr('heroText', 'plugins.themes.lumen.default.heroText'),
            'highlights' => $highlights,
            'teamLead' => $this->textOr('teamLead', 'plugins.themes.lumen.default.teamLead'),
            'principles' => $principles,
            'scope' => $scope,
            'stats' => $stats,
            'statsButton' => ($stats && $statsUrl !== '') ? [
                'url' => $statsUrl,
                'label' => $statsLabel !== '' ? $statsLabel : __('plugins.themes.lumen.statsButtonDefault'),
                'external' => (bool) preg_match('#^https?://#i', $statsUrl),
            ] : null,
            'heroStyle' => $this->getOption('heroStyle') === 'brand' ? 'brand' : 'split',
            'latestCount' => max(1, min(8, (int) $this->getOption('latestCount') ?: 2)),
            'indexing' => $indexing,
            'social' => $social,
            'floating' => $this->floatingButtons(),
            'newsletterAction' => $this->safeUrl((string) $this->getOption('newsletterAction')),
            'news' => $this->homepageAnnouncements($templateMgr),
            'recentIssues' => $this->isJournalHome($args) ? $this->previousIssues($templateMgr, $context) : [],
            // OJS 3.5's date_format modifier takes PHP date() formats and 3.4's takes strftime ones,
            // so the footer year is worked out here instead of in the template
            'year' => date('Y'),
            'heroFallbackImage' => $request->getBaseUrl() . '/' . $this->getPluginPath() . '/images/hero-default.svg',
            // OJS 3.5 renamed the editorial team page to the editorial masthead
            'editorialOp' => $ojs35 ? 'editorialMasthead' : 'editorialTeam',
            'coreHighlights' => $ojs35,
            'monogram' => $journalName !== '' ? mb_strtoupper(mb_substr($journalName, 0, 1)) : '',
        ]);

        return false;
    }

    /** True when the template about to be displayed is the journal homepage. */
    protected function isJournalHome($args): bool
    {
        return isset($args[1]) && is_string($args[1]) && strpos($args[1], 'indexJournal') !== false;
    }

    /**
     * The newest published issues other than the current one, as plain arrays.
     * Uses the same order as the Archives page (the issue sequence), and asks for one extra
     * so that the current issue can be skipped without coming up short.
     */
    protected function previousIssues($templateMgr, $context): array
    {
        $raw = trim((string) $this->getOption('previousIssues'));
        $limit = $raw === '' ? 4 : max(0, min(8, (int) $raw));
        if ($limit < 1 || !$context) {
            return [];
        }

        try {
            $current = $templateMgr->getTemplateVars('issue');
            $currentId = is_object($current) ? (int) $current->getId() : 0;
            $issues = \APP\facades\Repo::issue()->getCollector()
                ->filterByContextIds([$context->getId()])
                ->filterByPublished(true)
                ->orderBy(\APP\issue\Collector::ORDERBY_SEQUENCE)
                ->limit($limit + 1)
                ->getMany();
        } catch (\Throwable $e) {
            error_log('Lumen: could not load previous issues: ' . $e->getMessage());
            return [];
        }

        $out = [];
        foreach ($issues as $issue) {
            if ((int) $issue->getId() === $currentId) {
                continue;
            }
            if (count($out) >= $limit) {
                break;
            }
            $published = $issue->getDatePublished();
            $timestamp = $published instanceof \DateTimeInterface ? $published->getTimestamp() : ($published ? (int) strtotime((string) $published) : 0);
            $out[] = [
                'id' => $issue->getBestIssueId(),
                'series' => (string) $issue->getIssueSeries(),
                'title' => $issue->getShowTitle() ? (string) $issue->getLocalizedTitle() : '',
                'identification' => (string) $issue->getIssueIdentification(),
                'cover' => (string) $issue->getLocalizedCoverImageUrl(),
                'alt' => (string) $issue->getLocalizedCoverImageAltText(),
                'time' => $timestamp ? date('Y-m-d H:i:s', $timestamp) : '',
            ];
        }
        return $out;
    }

    /**
     * Announcements for the homepage as plain arrays.
     * OJS 3.4 hands the template DataObjects (getId(), getLocalizedTitle() ...);
     * OJS 3.5 hands it Eloquent models (->id, getLocalizedData('title') ...),
     * so read whichever kind arrives here, and the template never touches them.
     */
    protected function homepageAnnouncements($templateMgr): array
    {
        $announcements = $templateMgr->getTemplateVars('announcements');
        $limit = min(3, (int) $templateMgr->getTemplateVars('numAnnouncementsHomepage'));
        if ($limit < 1 || !is_iterable($announcements)) {
            return [];
        }

        $news = [];
        foreach ($announcements as $announcement) {
            if (count($news) >= $limit) {
                break;
            }
            if ($announcement instanceof \Illuminate\Database\Eloquent\Model) {
                $id = $announcement->id;
                $title = $announcement->getLocalizedData('title');
                $text = $announcement->getLocalizedData('descriptionShort');
                $posted = $announcement->datePosted;
            } else {
                $id = $announcement->getId();
                $title = $announcement->getLocalizedTitle();
                $text = $announcement->getLocalizedDescriptionShort();
                $posted = $announcement->getDatePosted();
            }
            $timestamp = $posted instanceof \DateTimeInterface ? $posted->getTimestamp() : ($posted ? (int) strtotime((string) $posted) : 0);
            $news[] = [
                'icon' => ['megaphone', 'calendar', 'file-text'][count($news) % 3],
                'id' => $id,
                'title' => (string) $title,
                'text' => (string) $text,
                // a date string, which both OJS versions' date_format modifier accepts
                'time' => $timestamp ? date('Y-m-d H:i:s', $timestamp) : '',
            ];
        }
        return $news;
    }

    /** Option value, or the translated default when the option is empty. */
    protected function textOr(string $option, string $defaultKey): string
    {
        $value = $this->getOption($option);
        $value = is_string($value) ? trim($value) : '';
        return $value !== '' ? $value : __($defaultKey);
    }

    /** True when the admin has saved something (even a blank) for an option. */
    protected function hasValue(string $option): bool
    {
        $value = $this->getOption($option);
        return is_string($value) && trim($value) !== '';
    }

    /** The file's modification time, used to refresh cached copies after an update. */
    protected function assetVersion(string $relativePath): string
    {
        $mtime = @filemtime(__DIR__ . '/' . $relativePath);
        return $mtime ? (string) $mtime : '1';
    }

    // Keyword rules used to pick an icon when the admin has not named one.
    // First match wins; matching is case-insensitive on whole words or word starts.
    protected const HIGHLIGHT_RULES = [
        '/\b(peer|review|referee|editor)/iu' => 'users',
        '/\bopen\b|\baccess\b/iu' => 'lock-open',
        '/\bdoi\b|\bcitable\b|\bpersistent\b/iu' => 'file-text',
        '/\b(publish|annual|biannual|quarter|monthly|issue|frequen|schedule)/iu' => 'calendar',
        '/\b(index|abstract|discover|search)/iu' => 'search',
        '/\b(free|fee|apc|waiver|charge)/iu' => 'award',
        '/\b(fast|rapid|quick|days|weeks|turnaround|decision)/iu' => 'clock',
        '/\b(ethic|integrity|plagiar|trust|quality)/iu' => 'shield-check',
        '/\b(global|international|world)/iu' => 'globe',
    ];
    protected const SCOPE_RULES = [
        '/\b(law|legal|justice|rights)/iu' => 'scale',
        '/\b(epidemiolog|disease|infect|outbreak|surveillance)/iu' => 'activity',
        '/\b(health|clinical|medic|nursing|midwif|patient|care)/iu' => 'heart-pulse',
        '/\b(geospatial|geograph|\bgis\b|spatial|mapping|location)/iu' => 'map-pin',
        '/\b(method|statistic|biostat|measurement|evaluation)/iu' => 'bar-chart',
        '/\b(data|database|record|registry)/iu' => 'database',
        '/\b(technolog|digital|informatic|computer|software|engineering|\bai\b)/iu' => 'cpu',
        '/\b(innovation|idea|philosoph|theolog|ethic)/iu' => 'lightbulb',
        '/\b(educat|teaching|training|school|learning|pedagog)/iu' => 'graduation-cap',
        '/\b(econom|financ|trade|market|business|development)/iu' => 'trending-up',
        '/\b(environment|climate|sustainab|ecolog|agricultur|nutrition|food)/iu' => 'leaf',
        '/\b(histor|heritage|politic|governance|government|polic|public administration)/iu' => 'landmark',
        '/\b(linguist|language|communicat|media|literature)/iu' => 'message',
        '/\b(population|demograph|social|sociolog|communit|gender|youth|famil|women|children)/iu' => 'users',
        '/\b(anthropolog|psycholog|behaviou?r|mental|human)/iu' => 'user',
        '/\b(laborator|biolog|chemi|pharma|genetic|microb|science)/iu' => 'flask',
        '/\b(cultur|global|international|world|africa|asia|europe)/iu' => 'globe',
    ];
    protected const SOCIAL_RULES = [
        '/linkedin/iu' => 'linkedin',
        '/facebook|fb\.com/iu' => 'facebook',
        '/instagram/iu' => 'instagram',
        '/twitter|\bx\.com|^x\s/iu' => 'x',
        '/youtube|youtu\.be|tiktok|vimeo|video/iu' => 'play',
        '/mailto:|e-?mail/iu' => 'mail',
        '/whatsapp|wa\.me|telegram|messenger|chat/iu' => 'message',
        '/phone|tel:/iu' => 'phone',
    ];

    /**
     * An icon class name for a list entry: the name the admin typed if it looks like one,
     * otherwise the first keyword rule that fits the text, otherwise the fallback.
     * Names map to the `.lm_i-<name>` CSS classes, so only plain slugs are accepted.
     */
    protected function pickIcon(string $named, string $text, array $rules, string $fallback): string
    {
        $named = strtolower(trim($named));
        if ($named === 'none' || $named === '-') {
            return '';
        }
        if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+){0,3}$/', $named) && strlen($named) <= 24) {
            return $named;
        }
        foreach ($rules as $pattern => $icon) {
            if (preg_match($pattern, $text)) {
                return $icon;
            }
        }
        return $fallback;
    }

    /** Up to two initials from a person's name, ignoring titles such as "Dr." and "Prof.". */
    public function initials($name): string
    {
        $name = preg_replace('/\b(?:Prof(?:essor)?|Dr|Mr|Mrs|Ms|Miss|Rev|Engr|Eng|Pastor|Chief|Sir|Dame)\.?\s+/iu', '', trim((string) $name));
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts) {
            return '';
        }
        $out = mb_substr($parts[0], 0, 1);
        if (count($parts) > 1) {
            $out .= mb_substr($parts[count($parts) - 1], 0, 1);
        }
        return mb_strtoupper($out);
    }

    /** Non-empty trimmed lines of a textarea. */
    protected function lines($text): array
    {
        if (!is_string($text)) {
            return [];
        }
        $out = [];
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $out[] = $line;
            }
        }
        return $out;
    }

    /** Lines split on "|" into exactly $parts trimmed columns. */
    protected function pairs($text, int $parts): array
    {
        $out = [];
        foreach ($this->lines($text) as $line) {
            $cols = array_map('trim', explode('|', $line, $parts));
            $out[] = array_pad($cols, $parts, '');
        }
        return $out;
    }

    /** Only allow http(s), mailto and site-relative URLs. */
    protected function safeUrl(string $url): string
    {
        $url = trim($url);
        return preg_match('~^(https?://|mailto:|/(?!/))~i', $url) ? $url : '';
    }

    /** Only http(s) addresses: the floating buttons open other sites, so mailto: and relative paths are not wanted here. */
    protected function webUrl(string $url): string
    {
        $url = trim($url);
        return preg_match('~^https?://[^\s<>"\']+$~i', $url) ? $url : '';
    }

    /** A full address, or a bare user name ("@name" or "name") that is turned into an address on $base. */
    protected function handleUrl(string $value, string $base): string
    {
        $value = trim($value);
        if ($this->webUrl($value) !== '') {
            return $value;
        }
        $value = ltrim($value, '@');
        return preg_match('/^[A-Za-z0-9._-]{3,64}$/', $value) ? $base . $value : '';
    }

    /** A WhatsApp address, or a phone number with country code ("+234 800 000 0000"). */
    protected function whatsappUrl(string $value): string
    {
        $value = trim($value);
        if ($this->webUrl($value) !== '') {
            return $value;
        }
        $digits = preg_replace('/[\s().-]+/', '', $value);
        $digits = ltrim((string) $digits, '+');
        return preg_match('/^[0-9]{7,15}$/', $digits) ? 'https://wa.me/' . $digits : '';
    }

    /** The email button: a plain address (or mailto:address), with an optional subject line. */
    protected function emailUrl(string $address, string $subject): string
    {
        $address = trim(preg_replace('/^mailto:/i', '', trim($address)));
        $address = trim(explode('?', $address)[0]);
        if (!filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return '';
        }
        $subject = trim(preg_replace('/[\r\n]+/', ' ', $subject));
        return 'mailto:' . $address . ($subject !== '' ? '?subject=' . rawurlencode($subject) : '');
    }

    /**
     * The floating contact buttons, in display order. A button with no (or an unusable) address
     * is left out, so nothing appears until it is filled in.
     */
    protected function floatingButtons(): array
    {
        $opt = fn(string $name): string => trim((string) $this->getOption($name));
        $candidates = [
            ['whatsapp', $this->whatsappUrl($opt('floatWhatsapp'))],
            ['messenger', $this->handleUrl($opt('floatMessenger'), 'https://m.me/')],
            ['telegram', $this->handleUrl($opt('floatTelegram'), 'https://t.me/')],
            ['facebook', $this->webUrl($opt('floatFacebook'))],
            ['linkedin', $this->webUrl($opt('floatLinkedin'))],
            ['x', $this->webUrl($opt('floatX'))],
            ['instagram', $this->webUrl($opt('floatInstagram'))],
            ['youtube', $this->webUrl($opt('floatYoutube'))],
            ['email', $this->emailUrl($opt('floatEmail'), $opt('floatEmailSubject'))],
        ];
        $icons = ['youtube' => 'play', 'email' => 'mail'];
        $buttons = [];
        foreach ($candidates as [$key, $url]) {
            if ($url !== '') {
                $buttons[] = [
                    'key' => $key,
                    'url' => $url,
                    'icon' => $icons[$key] ?? $key,
                    'label' => __('plugins.themes.lumen.float.' . $key),
                    'external' => $key !== 'email',
                ];
            }
        }
        return $buttons;
    }

    /** Validate a #rgb / #rrggbb colour. */
    protected function safeColour($value, string $fallback): string
    {
        return is_string($value) && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value) ? $value : $fallback;
    }

    /**
     * @copydoc ThemePlugin::saveOption()
     */
    public function saveOption($name, $value, $contextId = null)
    {
        if (in_array($name, ['primaryColor', 'accentColor'], true) && !preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', (string) $value)) {
            $value = null;
        }
        if ($name === 'heroBackground' && trim((string) $value) !== '' && !preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim((string) $value))) {
            $value = null; // keep the default tint when the colour is not a valid hex code
        }
        parent::saveOption($name, $value, $contextId);
    }

    /**
     * @copydoc Plugin::getContextSpecificPluginSettingsFile()
     */
    public function getContextSpecificPluginSettingsFile()
    {
        return $this->getPluginPath() . '/settings.xml';
    }

    /**
     * @copydoc Plugin::getInstallSitePluginSettingsFile()
     */
    public function getInstallSitePluginSettingsFile()
    {
        return $this->getPluginPath() . '/settings.xml';
    }

    public function getDisplayName()
    {
        return __('plugins.themes.lumen.name');
    }

    public function getDescription()
    {
        return __('plugins.themes.lumen.description');
    }
}
