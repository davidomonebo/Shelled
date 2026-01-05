<?php

namespace Database\Seeders;

use App\Models\LegalPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LegalPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $legalPages = [
            [
                'slug' => 'faq',
                'title' => 'Frequently Asked Questions',
                'content' => json_encode([
                    [
                        'question' => 'How do I place an order?',
                        'answer' => 'Select your items, choose size or color if applicable, add them to your cart, and proceed to checkout. You can check out as a guest or sign in to complete your purchase.'
                    ],
                    [
                        'question' => 'What payment methods are accepted?',
                        'answer' => 'We accept major credit and debit cards, digital wallets, and bank transfers where available. All transactions are processed through secure, PCI-compliant providers.'
                    ],
                    [
                        'question' => 'How can I track my order?',
                        'answer' => 'Once your order ships, we email a tracking link and update your account dashboard. Use the carrier link for real-time delivery updates.'
                    ],
                    [
                        'question' => 'What shipping options are available?',
                        'answer' => 'Standard and express shipping are available at checkout based on your location. Delivery estimates and costs are shown before you confirm your order.'
                    ],
                    [
                        'question' => 'Can I modify or cancel my order?',
                        'answer' => 'Orders can be updated or cancelled within one hour of placement from your account. Contact support immediately if you need help after this window.'
                    ],
                    [
                        'question' => 'What is your return policy?',
                        'answer' => 'Eligible items can be returned within 30 days of delivery in their original condition. Start a return from your order history to receive a prepaid label when available.'
                    ],
                    [
                        'question' => 'Are products covered by warranty?',
                        'answer' => 'Many items include manufacturer warranties, and our support team can help you submit claims. Warranty terms are listed on each product page.'
                    ],
                    [
                        'question' => 'How do promotions and gift cards work?',
                        'answer' => 'Enter promo codes at checkout to apply discounts. Gift cards never expire and can be combined with eligible promotions unless otherwise stated.'
                    ],
                    [
                        'question' => 'Is my personal information secure?',
                        'answer' => 'We use encryption and follow industry security standards to protect your data. Review our privacy policy to learn how information is collected and used.'
                    ],
                    [
                        'question' => 'How do I contact customer support?',
                        'answer' => 'Reach us through live chat, email, or phone during business hours. Our support team is available 24/7 for urgent order or delivery issues.'
                    ],
                ]),
                'active' => true,
            ],
            [
                'slug' => 'terms',
                'title' => 'Terms & Conditions',
                'content' => json_encode([
                    [
                        'heading' => 'Introduction',
                        'text' => 'By accessing this website, we assume you accept these terms and conditions. Do not continue to use MegCart if you do not agree to all of the terms and conditions stated on this page.'
                    ],
                    [
                        'heading' => 'Intellectual Property Rights',
                        'text' => 'Other than the content you own, under these terms, MegCart and/or its licensors own all the intellectual property rights and materials contained in this website.'
                    ],
                    [
                        'heading' => 'Restrictions',
                        'text' => 'You are specifically restricted from all of the following: publishing any website material in any other media; selling, sublicensing and/or otherwise commercializing any website material; publicly performing and/or showing any website material; using this website in any way that is or may be damaging to this website; using this website in any way that impacts user access to this website; using this website contrary to applicable laws and regulations, or in any way may cause harm to the website, or to any person or business entity; engaging in any data mining, data harvesting, data extracting or any other similar activity in relation to this website; using this website to engage in any advertising or marketing.'
                    ],
                    [
                        'heading' => 'Your Content',
                        'text' => 'In these terms and conditions, "Your Content" shall mean any audio, video text, images or other material you choose to display on this website. By displaying Your Content, you grant MegCart a non-exclusive, worldwide irrevocable, sub-licensable license to use, reproduce, adapt, publish, translate and distribute it in any and all media.'
                    ],
                    [
                        'heading' => 'No warranties',
                        'text' => 'This website is provided "as is," with all faults, and MegCart expresses no representations or warranties, of any kind related to this website or the materials contained on this website.'
                    ],
                    [
                        'heading' => 'Limitation of liability',
                        'text' => 'In no event shall MegCart, nor any of its officers, directors and employees, be held liable for anything arising out of or in any way connected with your use of this website whether such liability is under contract.'
                    ],
                    [
                        'heading' => 'Indemnification',
                        'text' => 'You hereby indemnify to the fullest extent MegCart from and against any and/or all liabilities, costs, demands, causes of action, damages and expenses arising in any way related to your breach of any of the provisions of these terms.'
                    ],
                    [
                        'heading' => 'Severability',
                        'text' => 'If any provision of these terms is found to be invalid under any applicable law, such provisions shall be deleted without affecting the remaining provisions herein.'
                    ],
                    [
                        'heading' => 'Variation of Terms',
                        'text' => 'MegCart is permitted to revise these terms at any time as it sees fit, and by using this website you are expected to review these terms on a regular basis.'
                    ],
                    [
                        'heading' => 'Governing Law & Jurisdiction',
                        'text' => 'These terms will be governed by and interpreted in accordance with the laws of the State, and you submit to the non-exclusive jurisdiction of the state and federal courts located in for the resolution of any disputes.'
                    ],
                ]),
                'active' => true,
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'content' => json_encode([
                    [
                        'heading' => 'Information We Collect',
                        'text' => 'We may collect personal information from you such as your name, email address, and shipping address when you place an order or create an account on our website.'
                    ],
                    [
                        'heading' => 'How We Use Your Information',
                        'text' => 'We use the information we collect to process your orders, communicate with you about your orders, and to provide you with a personalized shopping experience.'
                    ],
                    [
                        'heading' => 'Information Sharing',
                        'text' => 'We do not sell, trade, or otherwise transfer your personal information to outside parties. This does not include trusted third parties who assist us in operating our website, conducting our business, or servicing you, so long as those parties agree to keep this information confidential.'
                    ],
                    [
                        'heading' => 'Data Security',
                        'text' => 'We implement a variety of security measures to maintain the safety of your personal information when you place an order or enter, submit, or access your personal information.'
                    ],
                    [
                        'heading' => 'Cookies',
                        'text' => 'We use cookies to help us remember and process the items in your shopping cart and understand and save your preferences for future visits.'
                    ],
                    [
                        'heading' => 'Your Consent',
                        'text' => 'By using our site, you consent to our privacy policy.'
                    ],
                    [
                        'heading' => 'Changes to our Privacy Policy',
                        'text' => 'If we decide to change our privacy policy, we will post those changes on this page.'
                    ],
                ]),
                'active' => true,
            ],
        ];

        foreach ($legalPages as $page) {
            LegalPage::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
