<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'hero' => [
                'badge' => '✨ Premium Quality Printing Since 2020',
                'titleHighlight' => 'Transform Ideas',
                'titleRest' => 'Into Stunning Prints',
                'description' => 'Professional custom printing for banners, mugs, t-shirts, and packaging. Upload, design, preview, and order — all in one beautiful platform.',
                'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=1200',
                'qualityBadge' => ['title' => 'Print Quality', 'value' => '1200 DPI', 'icon' => 'Printer'],
                'deliveryBadge' => ['title' => 'Delivery', 'value' => '2-3 Days', 'icon' => 'Truck']
            ],
            'stats' => [
                ['value' => '50K+', 'label' => 'Orders Completed', 'icon' => 'CheckCircle'],
                ['value' => '98%', 'label' => 'Client Satisfaction', 'icon' => 'Star'],
                ['value' => '24h', 'label' => 'Avg. Turnaround', 'icon' => 'Clock'],
                ['value' => '4.9', 'label' => 'Rating (1.2k reviews)', 'icon' => 'Award'],
            ],
            'partnersTitle' => 'Trusted by famous businesses worldwide',
            'partners' => [
                ['name' => 'Google', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg'],
                ['name' => 'Amazon', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg'],
                ['name' => 'Microsoft', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/96/Microsoft_logo_%282012%29.svg'],
                ['name' => 'Netflix', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg'],
                ['name' => 'Spotify', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/26/Spotify_logo_with_text.svg'],
                ['name' => 'Tesla', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/b/bd/Tesla_Motors.svg']
            ],
            'services' => [
                ['title' => 'Banners & Signage', 'description' => 'Striking large-format prints for events, storefronts, and exhibitions.', 'icon' => 'Printer', 'slug' => 'banner', 'color' => 'from-blue-500 to-cyan-400', 'bgColor' => 'bg-blue-50', 'features' => ['Weather-resistant', 'Up to 10ft wide', 'Fast turnaround']],
                ['title' => 'Custom Mugs', 'description' => 'Brandable drinkware with crisp photo-quality printing.', 'icon' => 'ShoppingBag', 'slug' => 'mug', 'color' => 'from-amber-500 to-orange-400', 'bgColor' => 'bg-amber-50', 'features' => ['Dishwasher safe', '11oz & 15oz', 'Full-color print']],
                ['title' => 'T-Shirts', 'description' => 'Premium apparel prints for teams, merch, and retail drops.', 'icon' => 'Layout', 'slug' => 'tshirt', 'color' => 'from-emerald-500 to-teal-400', 'bgColor' => 'bg-emerald-50', 'features' => ['Organic cotton', 'Sizes XS-XXL', 'DTG printing']],
                ['title' => 'Branded Packaging', 'description' => 'Custom boxes, labels, and sleeves that elevate your product.', 'icon' => 'PackageSearch', 'slug' => 'package', 'color' => 'from-purple-500 to-pink-400', 'bgColor' => 'bg-purple-50', 'features' => ['Eco-friendly', 'Custom shapes', 'Bulk pricing']],
            ],
            'benefits' => [
                ['icon' => 'Zap', 'title' => 'Lightning Fast', 'description' => '48-hour turnaround on most orders'],
                ['icon' => 'Shield', 'title' => 'Quality Guaranteed', 'description' => '100% satisfaction or we reprint'],
                ['icon' => 'CreditCard', 'title' => 'Secure Payments', 'description' => 'PCI compliant payment processing'],
                ['icon' => 'Headphones', 'title' => '24/7 Support', 'description' => 'Dedicated customer service team'],
                ['icon' => 'RefreshCw', 'title' => 'Easy Reordering', 'description' => 'Save templates for future orders'],
                ['icon' => 'Globe', 'title' => 'Worldwide Shipping', 'description' => 'Delivery to over 100 countries'],
            ],
            'features' => [
                'title' => 'Everything You Need for Perfect Prints',
                'description' => 'Our platform combines professional printing technology with an intuitive design experience, making it easy to bring your ideas to life.',
                'list' => [
                    ['icon' => 'Layers', 'title' => 'Online Design Studio', 'description' => 'Preview your designs in real-time before placing an order. Upload logos, add text, and customize colors.', 'color' => 'emerald'],
                    ['icon' => 'Shield', 'title' => 'Quality Guaranteed', 'description' => 'Professional-grade materials and state-of-the-art printing technology for vibrant, long-lasting results.', 'color' => 'cyan'],
                    ['icon' => 'TrendingUp', 'title' => 'Bulk Ordering & Discounts', 'description' => 'Save more as you order more. Perfect for events, merchandise, and corporate gifting.', 'color' => 'emerald']
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1506459225024-1428097a7e18?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=800'
                ],
                'ratingBadge' => ['rating' => 4.9, 'text' => 'Rated 4.9 by 1,200+ customers']
            ],
            'processSteps' => [
                ['step' => '01', 'title' => 'Upload Design', 'description' => 'Share your artwork or use our templates', 'icon' => 'Layers'],
                ['step' => '02', 'title' => 'Preview & Approve', 'description' => 'See your design on the product in real-time', 'icon' => 'Eye'],
                ['step' => '03', 'title' => 'Production', 'description' => 'We print with premium materials', 'icon' => 'Printer'],
                ['step' => '04', 'title' => 'Delivery', 'description' => 'Track your order until it arrives', 'icon' => 'Truck'],
            ],
            'testimonials' => [
                ['name' => 'Sarah Johnson', 'role' => 'Creative Director, BrandCo', 'content' => 'The quality and speed of YOHANANE is unmatched. Our banners arrived in 48 hours and looked incredible.', 'rating' => 5, 'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330'],
                ['name' => 'Michael Chen', 'role' => 'Founder, MugLife', 'content' => 'They made our custom mug campaign a massive success. The team is responsive and the prints are flawless.', 'rating' => 5, 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d'],
                ['name' => 'Emily Rodriguez', 'role' => 'Marketing Lead, EventPro', 'content' => 'From design to delivery, everything was seamless. The online studio saved us hours of back-and-forth.', 'rating' => 5, 'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80'],
                ['name' => 'David Kim', 'role' => 'Product Manager, TechStart', 'content' => 'Best printing service we\'ve used. The attention to detail and customer support is outstanding.', 'rating' => 5, 'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e'],
                ['name' => 'Lisa Thompson', 'role' => 'Event Coordinator', 'content' => 'Saved us so much time with their online studio. The final products exceeded our expectations.', 'rating' => 5, 'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb'],
                ['name' => 'Marcus Williams', 'role' => 'Brand Owner', 'content' => 'Consistently high quality and fast turnaround. My go-to printing partner for all merch.', 'rating' => 5, 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e'],
            ],
            'portfolio' => [
                ['title' => 'Event Banners', 'subtitle' => 'Trade shows & Exhibitions', 'image' => 'https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&q=80&w=800'],
                ['title' => 'Custom Mugs', 'subtitle' => 'Branded Drinkware', 'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&q=80&w=800'],
                ['title' => 'T-Shirts', 'subtitle' => 'Apparel & Merchandise', 'image' => 'https://images.unsplash.com/photo-1536305030012-26d2a125b5e7?auto=format&fit=crop&q=80&w=800'],
                ['title' => 'Brand Packaging', 'subtitle' => 'Custom Boxes & Labels', 'image' => 'https://images.unsplash.com/photo-1506459225024-1428097a7e18?auto=format&fit=crop&q=80&w=800']
            ],
            'blogPosts' => [
                ['title' => '10 Tips for Perfect Print Design', 'excerpt' => 'Learn the essential design principles for professional-looking prints.', 'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&q=80&w=600', 'date' => 'Dec 15, 2024'],
                ['title' => 'Eco-Friendly Printing Options', 'excerpt' => 'Discover our sustainable printing materials and practices.', 'image' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&q=80&w=600', 'date' => 'Dec 10, 2024'],
                ['title' => 'How to Choose the Right Paper', 'excerpt' => 'A comprehensive guide to selecting paper for your print project.', 'image' => 'https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?auto=format&fit=crop&q=80&w=600', 'date' => 'Dec 5, 2024']
            ],
            'faqs' => [
                ['q' => 'What file formats do you accept?', 'a' => 'We accept AI, EPS, PDF, PSD, PNG, JPG, and SVG files. For best results, please use vector files at 300 DPI.'],
                ['q' => 'What is your minimum order quantity?', 'a' => 'Most products have no minimum order quantity. Some specialized items may require minimum orders - contact us for details.'],
                ['q' => 'How long does shipping take?', 'a' => 'Standard shipping takes 3-5 business days. Express shipping available in 1-2 business days.'],
                ['q' => 'Do you offer design services?', 'a' => 'Yes! Our team can help you create or modify designs. Additional fees may apply for custom design work.'],
                ['q' => 'What is your return policy?', 'a' => 'We offer free reprints for any quality issues. Contact us within 14 days of delivery for resolution.'],
            ],
            'newsletter' => [
                'title' => 'Stay Updated',
                'description' => 'Subscribe to get special offers, design tips, and industry news',
                'placeholder' => 'Enter your email',
                'buttonText' => 'Subscribe'
            ],
            'cta' => [
                'badge' => 'Ready to Get Started?',
                'title' => 'Launch Your Next Print Project Today',
                'description' => 'Join thousands of satisfied customers who trust us for their printing needs',
                'primaryButton' => 'Start Your Order',
                'secondaryButton' => 'Contact Sales'
            ],
            'footer' => [
                'companyName' => 'YOHANANE',
                'tagline' => 'PRINTING PLATFORM',
                'description' => 'The modern portal for premium print orders.',
                'copyright' => '© 2024 YOHANANE Printing. All rights reserved. | Designed with 💚 for perfect prints',
                'quickLinks' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Order Now', 'url' => '/order'],
                    ['label' => 'Design Studio', 'url' => '/studio'],
                    ['label' => 'Portfolio', 'url' => '/portfolio'],
                    ['label' => 'Blog', 'url' => '/blog']
                ],
                'supportLinks' => [
                    ['label' => 'FAQ', 'url' => '/faq'],
                    ['label' => 'Track Order', 'url' => '/tracking'],
                    ['label' => 'Contact Us', 'url' => '/contact'],
                    ['label' => 'Returns Policy', 'url' => '/returns'],
                    ['label' => 'Privacy Policy', 'url' => '/privacy']
                ],
                'contact' => [
                    'email' => 'hello@yohanane.com',
                    'phone' => '+1 (555) 123-4567',
                    'address' => '123 Print Street, NY'
                ],
                'socials' => [
                    ['icon' => 'Facebook', 'url' => '#'],
                    ['icon' => 'Twitter', 'url' => '#'],
                    ['icon' => 'Instagram', 'url' => '#'],
                    ['icon' => 'Linkedin', 'url' => '#']
                ]
            ]
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => is_array($value) ? 'array' : 'string'
                ]
            );
        }
    }
}
