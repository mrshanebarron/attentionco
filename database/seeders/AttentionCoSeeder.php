<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class AttentionCoSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Brand Strategy',
                'excerpt' => 'We define who you are before anyone else does.',
                'description' => 'Brand strategy is the foundation everything else is built on. We work with you to define your positioning, voice, visual identity, and the story that connects you to your audience. From naming to brand architecture, we build brands that mean something.',
                'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                'features' => ['Brand Positioning', 'Visual Identity', 'Brand Voice & Messaging', 'Brand Architecture', 'Naming & Taglines', 'Brand Guidelines'],
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Web Design & Development',
                'excerpt' => 'Websites that work as hard as your team does.',
                'description' => 'We design and build websites that look remarkable and perform even better. Every site we deliver is responsive, fast, and built to convert. From landing pages to full platforms, we handle the design, code, and launch.',
                'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                'features' => ['Custom Website Design', 'E-commerce', 'Landing Pages', 'CMS Integration', 'Performance Optimization', 'Ongoing Maintenance'],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Digital Marketing',
                'excerpt' => 'Reach the right people at the right time.',
                'description' => 'We plan and execute digital campaigns that get results. Search, social, email, content — we orchestrate channels around your goals and measure everything that matters. No vanity metrics, just business growth.',
                'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
                'features' => ['SEO & Content Strategy', 'Google Ads & PPC', 'Social Media Marketing', 'Email Campaigns', 'Analytics & Reporting', 'Conversion Optimization'],
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Content Production',
                'excerpt' => 'Stories that stop the scroll and start conversations.',
                'description' => 'From video production to copywriting, we create content that captures attention and drives action. We handle the creative direction, production, and distribution — so your brand shows up consistently everywhere.',
                'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
                'features' => ['Video Production', 'Photography', 'Copywriting', 'Social Content', 'Motion Graphics', 'Podcast Production'],
                'featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Social Media Management',
                'excerpt' => 'Your brand voice, everywhere it matters.',
                'description' => 'We manage your social presence end-to-end: strategy, content calendars, community management, and reporting. We become an extension of your team and keep your audience engaged while you focus on running your business.',
                'icon' => 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z',
                'features' => ['Platform Strategy', 'Content Calendars', 'Community Management', 'Paid Social', 'Influencer Partnerships', 'Monthly Reporting'],
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Media Buying',
                'excerpt' => 'Maximum impact from every rand you spend.',
                'description' => 'Strategic media buying across digital and traditional channels. We negotiate placements, optimize spend, and track performance so every campaign delivers measurable return on investment.',
                'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'features' => ['Digital Media Planning', 'Programmatic Advertising', 'Out-of-Home', 'Radio & Print', 'Performance Tracking', 'Budget Optimization'],
                'featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $data) {
            Service::create($data);
        }

        $team = [
            [
                'name' => 'Thandi Molefe',
                'role' => 'Founder & Creative Director',
                'bio' => 'Thandi founded Attention Co after a decade leading creative at top Johannesburg agencies. She believes great brands are built on truth, not trends — and that strategy without creativity is just a spreadsheet.',
                'photo' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=400&h=400&fit=crop',
                'sort_order' => 1,
            ],
            [
                'name' => 'David Nkosi',
                'role' => 'Head of Digital',
                'bio' => 'David leads our digital team with a data-first mindset and a creative soul. He\'s scaled campaigns from Cape Town startups to global brands, and believes the best marketing feels like a conversation, not a broadcast.',
                'photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop',
                'sort_order' => 2,
            ],
            [
                'name' => 'Lerato Dlamini',
                'role' => 'Lead Designer',
                'bio' => 'Lerato brings 8 years of brand and UX design experience to every project. Her work spans identities for tech startups, luxury hospitality, and cultural institutions — always grounded in purpose and precision.',
                'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop',
                'sort_order' => 3,
            ],
            [
                'name' => 'James van der Merwe',
                'role' => 'Content Strategist',
                'bio' => 'James is a storyteller who thinks in systems. From editorial calendars to video scripts, he crafts content strategies that connect brands with the people who matter most to them.',
                'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop',
                'sort_order' => 4,
            ],
        ];

        foreach ($team as $data) {
            TeamMember::create($data);
        }

        $projects = [
            [
                'service_id' => 1,
                'title' => 'Veld & Vine Rebrand',
                'client_name' => 'Veld & Vine',
                'industry' => 'Hospitality',
                'excerpt' => 'A complete brand overhaul for a Stellenbosch wine estate entering the luxury tourism market.',
                'challenge' => 'Veld & Vine had a 20-year-old identity that no longer reflected their evolution from family vineyard to luxury destination. They needed a brand that could compete with international wine tourism players while honoring their South African roots.',
                'approach' => 'We conducted brand workshops with the founding family, audited competitors across three continents, and developed a new identity system rooted in the concept of "cultivated wildness" — pairing refined typography with organic textures drawn from the Cape landscape.',
                'results' => 'The rebrand launched alongside their new tasting room. Within 6 months, direct bookings increased 340% and they secured features in Condé Nast Traveler and Wine Spectator.',
                'metrics' => ['340% increase in direct bookings', '2 major press features', '89% brand recall in target market'],
                'featured' => true,
            ],
            [
                'service_id' => 2,
                'title' => 'Moroka Health Platform',
                'client_name' => 'Moroka Health',
                'industry' => 'Healthcare',
                'excerpt' => 'A digital platform connecting rural communities with telemedicine and health resources.',
                'challenge' => 'Moroka Health needed a platform that could serve patients across bandwidth-limited areas while maintaining medical-grade security and compliance. The existing site was desktop-only and losing 70% of mobile visitors.',
                'approach' => 'We designed a progressive web app with offline-first capability, built on a lightweight framework that loads in under 2 seconds on 3G connections. The interface was tested with actual users in Limpopo and KwaZulu-Natal.',
                'results' => 'Patient registrations doubled in the first quarter. Mobile engagement went from 30% to 78%, and the platform now serves 12,000 monthly active users across 6 provinces.',
                'metrics' => ['2x patient registrations', '78% mobile engagement', '12,000 monthly users'],
                'featured' => true,
            ],
            [
                'service_id' => 3,
                'title' => 'Kwena Capital Growth Campaign',
                'client_name' => 'Kwena Capital',
                'industry' => 'Financial Services',
                'excerpt' => 'A multi-channel digital campaign that positioned a boutique investment firm against industry giants.',
                'challenge' => 'Kwena Capital was unknown outside Gauteng and competing for attention against firms with 10x their marketing budget. They needed qualified leads, not just brand awareness.',
                'approach' => 'We built a thought-leadership content engine paired with targeted LinkedIn and Google campaigns. Every piece of content was designed to educate first and sell second — positioning Kwena as the smart alternative for sophisticated investors.',
                'results' => 'The campaign generated 847 qualified leads in 6 months, with a cost-per-lead 60% below industry average. Kwena\'s AUM grew by R180M in the campaign period.',
                'metrics' => ['847 qualified leads', '60% below avg CPL', 'R180M AUM growth'],
                'featured' => true,
            ],
            [
                'service_id' => 4,
                'title' => 'Ubuntu Arts Documentary Series',
                'client_name' => 'Ubuntu Arts Foundation',
                'industry' => 'Arts & Culture',
                'excerpt' => 'A 6-part documentary series celebrating emerging South African artists.',
                'challenge' => 'Ubuntu Arts needed content that would attract international donors while authentically representing the artists and communities they support. Previous campaigns felt either too corporate or too informal.',
                'approach' => 'We produced a cinematic documentary series that let the artists tell their own stories. Each 8-minute episode followed one artist from studio to exhibition, with production quality that matched international streaming standards.',
                'results' => 'The series reached 2.1 million views across platforms, was screened at the Durban International Film Festival, and helped Ubuntu Arts secure R4.5M in new funding commitments.',
                'metrics' => ['2.1M views', 'Film festival screening', 'R4.5M new funding'],
                'featured' => false,
            ],
            [
                'service_id' => 5,
                'title' => 'Baobab Coffee Social Launch',
                'client_name' => 'Baobab Coffee Roasters',
                'industry' => 'Food & Beverage',
                'excerpt' => 'Launching a premium coffee brand on social media with zero existing following.',
                'challenge' => 'Baobab Coffee was launching into the competitive specialty coffee market with no social presence and a modest budget. They needed to build community and drive foot traffic to their new Maboneng roastery.',
                'approach' => 'We created a content strategy centered on the craft of roasting — behind-the-scenes reels, barista spotlights, and a weekly "origin stories" series tracing their beans from farm to cup. We focused on Instagram and TikTok with hyper-local targeting.',
                'results' => 'In 90 days, Baobab grew to 18,000 followers with an engagement rate of 8.2% — 4x the industry average. Weekend foot traffic exceeded capacity within month two.',
                'metrics' => ['18K followers in 90 days', '8.2% engagement rate', 'Capacity exceeded'],
                'featured' => false,
            ],
            [
                'service_id' => 6,
                'title' => 'TechBridge SA Awareness Campaign',
                'client_name' => 'TechBridge SA',
                'industry' => 'Technology',
                'excerpt' => 'A national media campaign positioning a coding bootcamp as the gateway to tech careers.',
                'challenge' => 'TechBridge SA needed to fill 500 seats across 3 campuses for their next cohort while shifting perception from "another coding bootcamp" to "the most credible tech education in South Africa."',
                'approach' => 'We executed a mixed-media campaign combining digital (programmatic, search, social) with strategic out-of-home placements in Johannesburg, Cape Town, and Durban. Creative featured real graduates and their career outcomes.',
                'results' => 'All 500 seats filled 3 weeks ahead of deadline. Cost per enrollment dropped 45% compared to their previous agency\'s campaigns, and brand search volume increased 280%.',
                'metrics' => ['500 seats filled early', '45% lower CPA', '280% brand search increase'],
                'featured' => false,
            ],
        ];

        foreach ($projects as $data) {
            Project::create($data);
        }

        $testimonials = [
            [
                'project_id' => 1,
                'client_name' => 'Pieter du Toit',
                'client_title' => 'Managing Director',
                'client_company' => 'Veld & Vine',
                'content' => 'Attention Co didn\'t just give us a new logo — they gave us a new identity that finally matches who we\'ve become. The rebrand transformed how the market sees us. We went from "nice local vineyard" to being mentioned alongside the best in the world.',
                'featured' => true,
            ],
            [
                'project_id' => 2,
                'client_name' => 'Dr. Nomsa Mthembu',
                'client_title' => 'CEO',
                'client_company' => 'Moroka Health',
                'content' => 'They understood that our users aren\'t in ideal browsing conditions. The platform they built actually works in the real world — and that\'s making a real difference in people\'s access to healthcare.',
                'featured' => true,
            ],
            [
                'project_id' => 3,
                'client_name' => 'Sipho Khumalo',
                'client_title' => 'Head of Marketing',
                'client_company' => 'Kwena Capital',
                'content' => 'We were skeptical that a creative agency could understand financial services. Attention Co proved us wrong. They brought the same rigour we expect in our own work — and the results speak for themselves.',
                'featured' => true,
            ],
            [
                'project_id' => 5,
                'client_name' => 'Ayanda Moyo',
                'client_title' => 'Founder',
                'client_company' => 'Baobab Coffee Roasters',
                'content' => 'They turned our roastery into a destination before we even had signage up. The social strategy was authentic — it felt like us, not like an agency. That\'s rare.',
                'featured' => false,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::create($data);
        }
    }
}
