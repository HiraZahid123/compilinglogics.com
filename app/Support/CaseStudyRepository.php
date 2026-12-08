<?php

namespace App\Support;

final class CaseStudyRepository
{
    /**
     * Return all case studies keyed by slug.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'jollywitme' => [
                'slug' => 'jollywitme',
                'name' => 'JollyWitMe',
                'industry' => 'events',
                'label' => 'EVENTS & TICKETING SAAS',
                'metric' => '10x Faster Setup',
                'uptime' => '99.98%',
                'timeline' => '10 Weeks',
                'role' => 'Full-Stack Product & UI/UX',
                'text' => 'A cloud event invitations, ticketing, and guest management platform built for hosts and organizers—combining customizable invites, live RSVPs, QR ticket entry, guest chat, and instant SMS text blasts.',
                'stack' => ['Next.js', 'PostgreSQL', 'QR Ticketing', 'SMS / Text Blast', 'Payments (NGN)', 'UI/UX System'],
                'image' => 'images/case-studies/jollywitme/hero-landing.jpg',
                'url' => 'https://jollywitme.com',
                'challenge_title' => 'Fragmented WhatsApp Groups & Manual Guest Lists',
                'challenge_text' => 'Event hosts and party planners were juggling Canva flyers, WhatsApp group chats, spreadsheets for RSVPs, and manual bank-transfer checks at the door. There was no unified platform that delivered high-aesthetic invitations alongside real-time ticketing, QR gate check-in, and instant guest communication.',
                'solution_title' => 'An All-in-One Event Operating System Built for Conversion',
                'solution_text' => 'Compiling Logics engineered JollyWitMe end-to-end: an interactive dark-mode Event Creation Studio with live theme/font/animation previews, tiered NGN ticket sales with auto-generated QR entry passes, real-time RSVP & guest chat, instant SMS Text Blasts, and a curated marketplace for DJs, caterers, and event vendors.',
                'architecture' => [
                    ['NODE 01', 'Event Studio', 'Theme presets, custom posters, and animated invite builder.'],
                    ['NODE 02', 'Ticketing & NGN Pay', 'Tiered General/VIP checkout with instant QR pass generation.'],
                    ['NODE 03', 'RSVP & Guest Chat', 'Real-time attendance tracking, plus-ones, and pre-party chat.'],
                    ['NODE 04', 'Text Blast & Gate', 'Instant SMS broadcasts and fast QR scanning at venue entry.'],
                ],
                'chapters' => [
                    [
                        'badge' => 'CHAPTER 01 // EVENT CREATION STUDIO',
                        'timecode' => '00:18 / 02:45',
                        'progress' => '22%',
                        'title' => 'Interactive Event Builder',
                        'summary' => 'Hosts pick from Classic, Eclectic, Royal, or Futuristic themes with live cover previews.',
                        'caption' => 'Dark-mode event creation studio with instant theme switching, date/location mapping, and RSVP toggles.',
                        'image' => 'images/case-studies/jollywitme/event-builder.jpg',
                    ],
                    [
                        'badge' => 'CHAPTER 02 // TICKETING & QR ENTRY',
                        'timecode' => '01:05 / 02:45',
                        'progress' => '54%',
                        'title' => 'QR Ticketing & Sales Desk',
                        'summary' => 'Real-time revenue tracking, VIP/GA capacity bars, and instant QR entry passes.',
                        'caption' => 'Built-in NGN ticket checkout, live sales overview (248+ sold, NGN 2.4m tracked), and scannable QR passes.',
                        'image' => 'images/case-studies/jollywitme/ticket-sales-qr.jpg',
                    ],
                    [
                        'badge' => 'CHAPTER 03 // GUEST ENGAGEMENT',
                        'timecode' => '02:02 / 02:45',
                        'progress' => '86%',
                        'title' => 'Live RSVPs, Chat & Text Blast',
                        'summary' => 'Pre-event hype chat, attendee tracking, and one-click SMS updates to all guests.',
                        'caption' => 'Real-time RSVP list, interactive guest chat, and instant SMS Text Blasts for last-minute venue updates.',
                        'image' => 'images/case-studies/jollywitme/rsvp-guest-chat.jpg',
                    ],
                ],
                'gallery' => [
                    [
                        'image' => 'images/case-studies/jollywitme/hero-landing.jpg',
                        'tag' => '01 // LANDING EXPERIENCE',
                        'title' => 'High-Contrast Event Landing Page',
                        'caption' => 'Conversion-focused hero showcasing instant event creation, live invite cards, and guest list previews.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/event-builder.jpg',
                        'tag' => '02 // CREATION STUDIO',
                        'title' => 'Dark-Mode Event Builder',
                        'caption' => 'Interactive composer with theme presets (Classic, Eclectic, Royal, Retro), date/map picker, and admission controls.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/customization-studio.jpg',
                        'tag' => '03 // CUSTOMIZATION ENGINE',
                        'title' => 'Backgrounds, Fonts & Animations',
                        'caption' => 'Live 3D/animated poster customization built to replace static flyers and messy WhatsApp groups.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/ticket-sales-qr.jpg',
                        'tag' => '04 // TICKETING & QR PASSES',
                        'title' => 'Ticket Sales & QR Entry Dashboard',
                        'caption' => 'Flexible VIP and General Admission tiers, NGN payment collection, live revenue metrics, and QR gate passes.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/rsvp-guest-chat.jpg',
                        'tag' => '05 // SOCIAL LAYER',
                        'title' => 'Live RSVPs & Guest Chat',
                        'caption' => 'Track who is going, manage plus-ones, and let attendees build hype in a live event chat before doors open.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/text-blast.jpg',
                        'tag' => '06 // INSTANT MESSAGING',
                        'title' => 'SMS Text Blast Engine',
                        'caption' => 'Reach every confirmed guest instantly with venue changes, gate codes, or last-minute arrival instructions.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/trending-templates.jpg',
                        'tag' => '07 // TEMPLATE LIBRARY',
                        'title' => 'Trending Invite Templates',
                        'caption' => 'Curated free templates for housewarmings, luxury weddings, birthdays, and baby showers.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/vendor-network.jpg',
                        'tag' => '08 // MARKETPLACE',
                        'title' => 'Trusted Event Vendor Network',
                        'caption' => 'Integrated discovery for live DJs, custom party favors, event decor stylists, caterers, and boutique stays.',
                    ],
                    [
                        'image' => 'images/case-studies/jollywitme/host-testimonials.jpg',
                        'tag' => '09 // SOCIAL PROOF',
                        'title' => 'Verified Host & Planner Reviews',
                        'caption' => '5-star community feedback from event organizers, wedding planners, and independent hosts.',
                    ],
                ],
                'deliverables' => [
                    'Interactive Event Creation & Theme Studio',
                    'Tiered NGN Ticketing & QR Gate Check-In',
                    'Real-Time RSVP & Guest Chat Feed',
                    'Automated SMS Text Blast Pipeline',
                    'Curated Template & Vendor Marketplace',
                ],
                'verdict_quote' => 'JollyWitMe replaced five disconnected tools for hosts—delivering invite creation, NGN ticketing, QR check-in, and guest SMS blasts in one fast platform.',
                'verdict_author' => 'Compiling Logics Product Engineering',
            ],

            'kids-health-club' => [
                'slug' => 'kids-health-club',
                'name' => 'Kids Health Club',
                'industry' => 'healthcare',
                'label' => 'HEALTHCARE',
                'metric' => '-64% Wait Time',
                'uptime' => '99.98%',
                'timeline' => '8 Weeks',
                'role' => 'Directory & Booking Platform',
                'text' => 'An Australian paediatric healthcare directory with live Google Maps integration, helping parents find and book specialists, GPs and telehealth providers.',
                'stack' => ['Laravel', 'Google Maps API', 'PostgreSQL', 'Healthcare', 'Telehealth'],
                'image' => 'images/work/kids-health-club.webp',
                'url' => 'https://kidshealthhub.com.au',
                'challenge_title' => 'Parents Struggled to Locate Verified Paediatric Care',
                'challenge_text' => 'Families across Australia faced fragmented clinic listings, outdated availability, and slow phone-based booking when searching for urgent paediatric specialists and allied health providers.',
                'solution_title' => 'Geo-Indexed Paediatric Directory & Instant Slot Discovery',
                'solution_text' => 'We built a high-speed Laravel directory integrated with Google Maps clustering, specialty filtering, telehealth indicators, and direct clinic booking handoffs.',
                'architecture' => [
                    ['NODE 01', 'Geo-Search', 'Suburb, postcode & specialty filtering with Google Maps.'],
                    ['NODE 02', 'Provider Index', 'Verified GP, paediatrician & allied health profiles.'],
                    ['NODE 03', 'Booking Sync', 'Direct appointment & telehealth routing.'],
                    ['NODE 04', '24/7 Directory', '99.98% uptime for urgent family searches.'],
                ],
                'chapters' => [
                    [
                        'badge' => 'CHAPTER 01 // GEO DISCOVERY',
                        'timecode' => '00:14 / 02:10',
                        'progress' => '25%',
                        'title' => 'Live Map & Suburb Search',
                        'summary' => 'Parents filter specialists by distance, bulk-billing, and telehealth.',
                        'caption' => 'Real-time Google Maps clustering and instant specialty filtering across Australian suburbs.',
                        'image' => 'images/work/kids-health-club.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 02 // CLINIC PROFILES',
                        'timecode' => '00:58 / 02:10',
                        'progress' => '60%',
                        'title' => 'Verified Specialist Profiles',
                        'summary' => 'Clear credentials, opening hours, and direct booking links.',
                        'caption' => 'Structured provider pages designed for fast mobile reading by busy parents.',
                        'image' => 'images/work/kids-health-club.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 03 // TELEHEALTH ROUTING',
                        'timecode' => '01:40 / 02:10',
                        'progress' => '90%',
                        'title' => 'Instant Care Handoff',
                        'summary' => '64% reduction in time-to-book compared to phone directories.',
                        'caption' => 'Streamlined referral and telehealth appointment routing with zero friction.',
                        'image' => 'images/work/kids-health-club.webp',
                    ],
                ],
                'gallery' => [
                    [
                        'image' => 'images/work/kids-health-club.webp',
                        'tag' => '01 // PLATFORM OVERVIEW',
                        'title' => 'Paediatric Directory & Map Interface',
                        'caption' => 'Location-aware healthcare search connecting Australian parents with verified specialists and telehealth.',
                    ],
                ],
                'deliverables' => [
                    'Geo-Indexed Provider Directory',
                    'Google Maps Clustering & Filtering',
                    'Telehealth & Clinic Booking Handoff',
                    'SEO-Optimized Suburb & Specialty Pages',
                ],
                'verdict_quote' => '-64% wait time from search to confirmed paediatric appointment through geo-indexed discovery.',
                'verdict_author' => 'Compiling Logics Healthcare Team',
            ],

            'otelogia' => [
                'slug' => 'otelogia',
                'name' => 'Otelogia',
                'industry' => 'real-estate',
                'label' => 'REAL ESTATE',
                'metric' => '3.2x Lead Conversion',
                'uptime' => '99.95%',
                'timeline' => '9 Weeks',
                'role' => 'Full-Stack Web Platform',
                'text' => 'A hospitality and property discovery platform blending hotel listings with curated real-estate investment opportunities.',
                'stack' => ['Laravel', 'React', 'PostgreSQL', 'Property Search'],
                'image' => 'images/work/otelogia.webp',
                'url' => 'https://ottelogia.com',
                'challenge_title' => 'Disconnected Hospitality & Investment Listings',
                'challenge_text' => 'Investors and travelers had to browse separate portals to evaluate boutique hospitality stays alongside commercial real-estate acquisition opportunities.',
                'solution_title' => 'Unified Property & Hospitality Discovery Portal',
                'solution_text' => 'Compiling Logics delivered a unified Laravel + React platform with high-speed property filtering, curated investment dossiers, and qualified lead capture.',
                'architecture' => [
                    ['NODE 01', 'Unified Catalog', 'Hotels, short-term stays & investment assets.'],
                    ['NODE 02', 'Smart Filtering', 'Yield, location, and asset-class queries.'],
                    ['NODE 03', 'Lead Pipeline', 'Automated investor inquiry qualification.'],
                    ['NODE 04', 'Analytics Desk', '3.2x improvement in qualified lead conversion.'],
                ],
                'chapters' => [
                    [
                        'badge' => 'CHAPTER 01 // PROPERTY DISCOVERY',
                        'timecode' => '00:16 / 02:05',
                        'progress' => '25%',
                        'title' => 'Curated Asset Search',
                        'summary' => 'Instant filtering across hospitality stays and investment properties.',
                        'caption' => 'Unified search interface pairing visual property cards with key financial metrics.',
                        'image' => 'images/work/otelogia.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 02 // INVESTOR DOSSIERS',
                        'timecode' => '01:02 / 02:05',
                        'progress' => '65%',
                        'title' => 'Structured Listing Details',
                        'summary' => 'Clear ROI indicators and direct broker inquiry routing.',
                        'caption' => 'Conversion-oriented listing pages built to qualify serious buyers.',
                        'image' => 'images/work/otelogia.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 03 // LEAD CONVERSION',
                        'timecode' => '01:44 / 02:05',
                        'progress' => '92%',
                        'title' => 'Automated Lead Routing',
                        'summary' => '3.2x higher conversion from visitor to qualified inquiry.',
                        'caption' => 'CRM-ready lead capture with instant notifications to property advisors.',
                        'image' => 'images/work/otelogia.webp',
                    ],
                ],
                'gallery' => [
                    [
                        'image' => 'images/work/otelogia.webp',
                        'tag' => '01 // DISCOVERY PORTAL',
                        'title' => 'Hospitality & Real Estate Marketplace',
                        'caption' => 'Curated property discovery blending boutique stays with real-estate investment opportunities.',
                    ],
                ],
                'deliverables' => [
                    'Unified Hospitality & Real-Estate Portal',
                    'Multi-Criteria Property Search Engine',
                    'Qualified Investor Lead Capture',
                    'Admin Listing & Asset Management',
                ],
                'verdict_quote' => '3.2x lead conversion achieved by unifying hospitality discovery and real-estate investment workflows.',
                'verdict_author' => 'Compiling Logics Platform Team',
            ],

            'forcoach' => [
                'slug' => 'forcoach',
                'name' => 'ForCoach',
                'industry' => 'hospitality',
                'label' => 'HOSPITALITY & FITNESS',
                'metric' => '24/7 Operations',
                'uptime' => '99.98%',
                'timeline' => '12 Weeks',
                'role' => 'Mobile & SaaS Engineering',
                'text' => 'A multi-studio operating system for instructors, with class scheduling, automated earnings and professional invoicing.',
                'stack' => ['Flutter', 'Node.js', 'OpenAI', 'Stripe Invoicing'],
                'image' => 'images/case-studies/forcoach/app-dashboard-desktop.png',
                'video' => 'videos/case-studies/forcoach/walkthrough.mp4',
                'url' => 'https://forcoach.io',
                'challenge_title' => 'Instructors Lost Hours Tracking Multi-Studio Pay',
                'challenge_text' => 'Fitness and wellness coaches teaching across multiple studios relied on messy spreadsheets to track class counts, commission tiers, substitute sessions, and monthly invoices.',
                'solution_title' => 'Automated Studio Scheduling, Earnings & Invoicing OS',
                'solution_text' => 'We engineered a cross-platform Flutter + Node.js operating system that syncs studio schedules, calculates tiered earnings automatically, and generates ready-to-send invoices.',
                'architecture' => [
                    ['NODE 01', 'Schedule Sync', 'Unified calendar across multiple studio locations.'],
                    ['NODE 02', 'Rate Engine', 'Automatic per-class, headcount & bonus math.'],
                    ['NODE 03', 'Invoice Gen', 'One-tap branded PDF invoices for studios.'],
                    ['NODE 04', 'AI Assistant', 'Smart scheduling & earnings insights.'],
                ],
                'chapters' => [
                    [
                        'badge' => 'CHAPTER 01 // MULTI-STUDIO CALENDAR',
                        'timecode' => '00:12 / 02:20',
                        'progress' => '24%',
                        'title' => 'Unified Class Schedule',
                        'summary' => 'Every studio, class type, and subbing request in one calendar view.',
                        'caption' => 'Real-time schedule management built for instructors on the move.',
                        'image' => 'images/case-studies/forcoach/app-calendar-desktop.png',
                    ],
                    [
                        'badge' => 'CHAPTER 02 // EARNINGS ENGINE',
                        'timecode' => '00:55 / 02:20',
                        'progress' => '58%',
                        'title' => 'Automated Pay Calculation',
                        'summary' => 'Supports flat rates, per-head tiers, and studio-specific rules.',
                        'caption' => 'Eliminates manual spreadsheet reconciliation at the end of every month.',
                        'image' => 'images/case-studies/forcoach/app-earnings-desktop.png',
                    ],
                    [
                        'badge' => 'CHAPTER 03 // INVOICING',
                        'timecode' => '01:48 / 02:20',
                        'progress' => '90%',
                        'title' => 'Instant Studio Invoicing',
                        'summary' => 'Professional invoices generated and tracked in seconds.',
                        'caption' => 'Automated billing history and payment status tracking across all studios.',
                        'image' => 'images/case-studies/forcoach/app-invoices-desktop.png',
                    ],
                ],
                'gallery' => [
                    [
                        'image' => 'images/case-studies/forcoach/app-dashboard-desktop.png',
                        'tag' => '01 // DESKTOP DASHBOARD',
                        'title' => 'Instructor Command Dashboard',
                        'caption' => 'Daily overview of upcoming classes, studio earnings, and pending invoices.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-calendar-desktop.png',
                        'tag' => '02 // WEEKLY SCHEDULE',
                        'title' => 'Multi-Studio Weekly Calendar',
                        'caption' => 'Color-coded class schedule across multiple fitness studios in one view.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-calendar-month-desktop.png',
                        'tag' => '03 // MONTHLY PLANNING',
                        'title' => 'Monthly Calendar Overview',
                        'caption' => 'High-level monthly class load, substitute sessions, and studio availability.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-earnings-desktop.png',
                        'tag' => '04 // EARNINGS ANALYTICS',
                        'title' => 'Automated Earnings Breakdown',
                        'caption' => 'Real-time pay calculation per studio, class rate, and headcount bonus.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-studios-desktop.png',
                        'tag' => '05 // STUDIO DIRECTORY',
                        'title' => 'Managed Studios & Rates',
                        'caption' => 'Configure studio contacts, hourly/per-head pay rules, and billing terms.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-invoices-desktop.png',
                        'tag' => '06 // BILLING DESK',
                        'title' => 'Studio Invoices Ledger',
                        'caption' => 'Track draft, sent, and paid invoices across all partner studios.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-invoice-detail-desktop.png',
                        'tag' => '07 // PDF INVOICE',
                        'title' => 'Detailed Invoice Preview',
                        'caption' => 'Itemized class-by-class PDF invoice ready for one-click studio delivery.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-guide-desktop.png',
                        'tag' => '08 // ONBOARDING',
                        'title' => 'Interactive Coach Guide',
                        'caption' => 'Built-in onboarding walkthroughs for new instructors.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-settings-desktop.png',
                        'tag' => '09 // PREFERENCES',
                        'title' => 'Account & Tax Settings',
                        'caption' => 'Custom profile, payout details, and notification preferences.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-support-desktop.png',
                        'tag' => '10 // HELP DESK',
                        'title' => 'In-App Support Portal',
                        'caption' => 'Direct support ticketing and documentation for active coaches.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-dashboard-mobile.png',
                        'tag' => '11 // MOBILE APP',
                        'title' => 'Mobile Dashboard',
                        'caption' => 'On-the-go class and earnings summary designed for iOS and Android.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-calendar-mobile.png',
                        'tag' => '12 // MOBILE SCHEDULE',
                        'title' => 'Mobile Weekly Schedule',
                        'caption' => 'Check today’s studio locations and class times between sessions.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-calendar-month-mobile.png',
                        'tag' => '13 // MOBILE MONTH VIEW',
                        'title' => 'Mobile Monthly Calendar',
                        'caption' => 'Compact month-at-a-glance schedule for mobile instructors.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-earnings-mobile.png',
                        'tag' => '14 // MOBILE EARNINGS',
                        'title' => 'Mobile Earnings Tracker',
                        'caption' => 'Instant payout visibility from any device.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-studios-mobile.png',
                        'tag' => '15 // MOBILE STUDIOS',
                        'title' => 'Mobile Studio Profiles',
                        'caption' => 'Quick access to studio rate cards and billing contacts.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-invoices-mobile.png',
                        'tag' => '16 // MOBILE INVOICES',
                        'title' => 'Mobile Invoice Manager',
                        'caption' => 'Generate and send studio invoices straight from your phone.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-guide-mobile.png',
                        'tag' => '17 // MOBILE GUIDE',
                        'title' => 'Mobile Onboarding Guide',
                        'caption' => 'Step-by-step mobile help for getting started.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-settings-mobile.png',
                        'tag' => '18 // MOBILE SETTINGS',
                        'title' => 'Mobile Account Settings',
                        'caption' => 'Manage profile and preferences on mobile.',
                    ],
                    [
                        'image' => 'images/case-studies/forcoach/app-support-mobile.png',
                        'tag' => '19 // MOBILE SUPPORT',
                        'title' => 'Mobile Support Desk',
                        'caption' => 'Reach support directly from the mobile app.',
                    ],
                ],
                'deliverables' => [
                    'Cross-Platform Flutter Mobile App',
                    'Multi-Studio Rate & Earnings Engine',
                    'Automated PDF Invoice Generator',
                    'Node.js Backend & AI Insights',
                ],
                'verdict_quote' => '24/7 operational clarity for instructors managing schedules and earnings across multiple studios.',
                'verdict_author' => 'Compiling Logics Mobile Team',
            ],

            'droppr-ai' => [
                'slug' => 'droppr-ai',
                'name' => 'DropPR.ai',
                'industry' => 'ai-saas',
                'label' => 'AI & AUTOMATION',
                'metric' => '-74% Manual Work',
                'uptime' => '99.95%',
                'timeline' => '10 Weeks',
                'role' => 'AI Pipeline & Cloud Platform',
                'text' => 'An AI-powered PR platform that turns media inputs into publication-ready releases and distributes them across 1,500+ sites.',
                'stack' => ['Python', 'OpenAI', 'AWS', 'Docker', 'SEO'],
                'image' => 'images/work/droppr-ai.webp',
                'url' => 'https://droppr.ai',
                'challenge_title' => 'Slow, Expensive Manual Press Release Drafting',
                'challenge_text' => 'Founders and agencies spent days drafting, formatting, and distributing press releases manually across fragmented PR wires.',
                'solution_title' => 'Multimodal AI PR Generation & 1,500+ Site Distribution',
                'solution_text' => 'We built a containerized Python + AWS AI pipeline that ingests voice notes, videos, or photos, generates SEO-optimized press releases, and automates distribution.',
                'architecture' => [
                    ['NODE 01', 'Media Intake', 'Video, voice note, or photo upload ingestion.'],
                    ['NODE 02', 'AI Drafting', 'Structured, SEO-optimized press release synthesis.'],
                    ['NODE 03', 'Editorial QA', 'Instant tone, quote, and headline refinement.'],
                    ['NODE 04', 'Wire Syndication', 'Automated distribution to 1,500+ media outlets.'],
                ],
                'chapters' => [
                    [
                        'badge' => 'CHAPTER 01 // MULTIMODAL INPUT',
                        'timecode' => '00:15 / 02:15',
                        'progress' => '28%',
                        'title' => 'Voice, Video & Photo Intake',
                        'summary' => 'Turn raw founder updates into structured PR briefs in seconds.',
                        'caption' => 'Automated transcription and context extraction from multimedia uploads.',
                        'image' => 'images/work/droppr-ai.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 02 // AI GENERATION',
                        'timecode' => '01:00 / 02:15',
                        'progress' => '62%',
                        'title' => 'Publication-Ready Drafting',
                        'summary' => '74% reduction in manual writing and formatting effort.',
                        'caption' => 'SEO-structured headlines, boilerplate, and AP-style press release generation.',
                        'image' => 'images/work/droppr-ai.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 03 // DISTRIBUTION',
                        'timecode' => '01:45 / 02:15',
                        'progress' => '94%',
                        'title' => '1,500+ Site Syndication',
                        'summary' => 'One-click syndication with live placement reporting.',
                        'caption' => 'Automated wire distribution and pickup tracking across global outlets.',
                        'image' => 'images/work/droppr-ai.webp',
                    ],
                ],
                'gallery' => [
                    [
                        'image' => 'images/work/droppr-ai.webp',
                        'tag' => '01 // AI PR PLATFORM',
                        'title' => 'DropPR.ai Generation & Distribution Desk',
                        'caption' => 'Multimodal AI press release creation and automated distribution across 1,500+ media sites.',
                    ],
                ],
                'deliverables' => [
                    'Multimodal AI Content Pipeline',
                    'SEO Press Release Synthesizer',
                    '1,500+ Site Syndication Integration',
                    'Containerized AWS & Docker Infrastructure',
                ],
                'verdict_quote' => '-74% manual PR workload by automating drafting, SEO formatting, and syndication at scale.',
                'verdict_author' => 'Compiling Logics AI Engineering',
            ],

            'pdf-tools' => [
                'slug' => 'pdf-tools',
                'name' => 'PDF Tools',
                'industry' => 'saas',
                'label' => 'SAAS & UTILITIES',
                'metric' => '99.98% Uptime',
                'uptime' => '99.98%',
                'timeline' => '6 Weeks',
                'role' => 'Client-Side WASM Architecture',
                'text' => 'A browser-based PDF suite handling document conversion, compression and editing without backend uploads.',
                'stack' => ['WebAssembly', 'React', 'Node.js', 'Zero-Upload Privacy'],
                'image' => 'images/work/pdf-tools.webp',
                'url' => 'https://www.pdftools.net',
                'challenge_title' => 'Privacy Risks & Server Costs on Document Uploads',
                'challenge_text' => 'Traditional PDF utilities force users to upload sensitive contracts and medical forms to remote servers, creating privacy exposure and heavy bandwidth costs.',
                'solution_title' => 'Zero-Upload Client-Side PDF Processing Suite',
                'solution_text' => 'We architected a fast browser-native PDF suite that executes merging, compression, and format conversion locally on the user’s device.',
                'architecture' => [
                    ['NODE 01', 'Local File Read', 'Files stay strictly inside browser memory.'],
                    ['NODE 02', 'WASM Engine', 'Client-side compression, merge & conversion.'],
                    ['NODE 03', 'Instant Export', 'Zero server round-trips or queue delays.'],
                    ['NODE 04', 'Edge Delivery', '99.98% global availability via CDN.'],
                ],
                'chapters' => [
                    [
                        'badge' => 'CHAPTER 01 // ZERO-UPLOAD ENGINE',
                        'timecode' => '00:10 / 01:50',
                        'progress' => '30%',
                        'title' => 'Private Local Processing',
                        'summary' => 'Sensitive documents never leave the user’s browser.',
                        'caption' => 'Browser-native WebAssembly execution for instant, private document handling.',
                        'image' => 'images/work/pdf-tools.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 02 // TOOL SUITE',
                        'timecode' => '00:50 / 01:50',
                        'progress' => '65%',
                        'title' => 'Merge, Compress & Convert',
                        'summary' => 'Unified interface for everyday PDF workflows.',
                        'caption' => 'High-speed document operations with clean drag-and-drop UX.',
                        'image' => 'images/work/pdf-tools.webp',
                    ],
                    [
                        'badge' => 'CHAPTER 03 // RELIABILITY',
                        'timecode' => '01:28 / 01:50',
                        'progress' => '95%',
                        'title' => '99.98% Edge Uptime',
                        'summary' => 'Scales to thousands of daily users without backend bottlenecks.',
                        'caption' => 'Minimal server footprint with instant global page loads.',
                        'image' => 'images/work/pdf-tools.webp',
                    ],
                ],
                'gallery' => [
                    [
                        'image' => 'images/work/pdf-tools.webp',
                        'tag' => '01 // BROWSER SUITE',
                        'title' => 'Zero-Upload PDF Tools Interface',
                        'caption' => 'Client-side PDF conversion, compression, and editing with complete document privacy.',
                    ],
                ],
                'deliverables' => [
                    'Client-Side PDF Processing Engine',
                    'Multi-Tool Document Workspace',
                    'Zero-Upload Privacy Architecture',
                    'High-Availability Edge Deployment',
                ],
                'verdict_quote' => '99.98% uptime with zero backend file storage—delivering fast, private PDF workflows in the browser.',
                'verdict_author' => 'Compiling Logics Web Systems',
            ],
        ];
    }

    /**
     * Find a single case study by slug.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /**
     * Return previous and next case studies for pagination.
     *
     * @return array{prev: array<string, mixed>, next: array<string, mixed>}
     */
    public static function adjacent(string $slug): array
    {
        $items = array_values(self::all());
        $index = array_search($slug, array_column($items, 'slug'), true);
        $count = count($items);

        $prevIndex = ($index === false || $index === 0) ? $count - 1 : $index - 1;
        $nextIndex = ($index === false || $index === $count - 1) ? 0 : $index + 1;

        return [
            'prev' => $items[$prevIndex],
            'next' => $items[$nextIndex],
        ];
    }
}
