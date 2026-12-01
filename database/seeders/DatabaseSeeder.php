<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\GalleryImage;
use App\Models\MenuPage;
use App\Models\OpeningHour;
use App\Models\PageSection;
use App\Models\Review;
use App\Models\SaigonTrait;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@saigonerbistro.dk'],
            [
                'name' => 'Saigoner Admin',
                'password' => Hash::make('password'),
            ]
        );

        $settings = [
            // General
            ['key' => 'site_name', 'label' => 'Tên nhà hàng', 'value' => 'Saigoner Bistro', 'type' => 'text', 'group' => 'general', 'sort_order' => 1],
            ['key' => 'address_street', 'label' => 'Địa chỉ (Số nhà, đường)', 'value' => 'Øster Farimagsgade 12', 'type' => 'text', 'group' => 'general', 'sort_order' => 2],
            ['key' => 'address_city', 'label' => 'Mã bưu điện & Thành phố', 'value' => '2100 København Ø', 'type' => 'text', 'group' => 'general', 'sort_order' => 3],
            ['key' => 'phone', 'label' => 'Số điện thoại', 'value' => '+45 4114 2100', 'type' => 'text', 'group' => 'general', 'sort_order' => 4],
            ['key' => 'email', 'label' => 'Email liên hệ', 'value' => 'contact@saigonerbistro.dk', 'type' => 'text', 'group' => 'general', 'sort_order' => 5],
            ['key' => 'kitchen_note', 'label' => 'Ghi chú giờ đóng bếp', 'value' => 'Køkkenet lukker kl. 21:00 (søndag kl. 15:00).', 'type' => 'text', 'group' => 'general', 'sort_order' => 6],
            ['key' => 'footer_tagline', 'label' => 'Mô tả ngắn ở Footer', 'value' => 'Autentiske vietnamesiske tapasretter, hovedretter og signaturcocktails ved Kartoffelrækkerne i København Ø.', 'type' => 'textarea', 'group' => 'general', 'sort_order' => 7],
            ['key' => 'footer_copyright', 'label' => 'Dòng bản quyền Footer', 'value' => 'Sàigòner Bistro — Velbekomme & Xin chào', 'type' => 'text', 'group' => 'general', 'sort_order' => 8],

            // Links
            ['key' => 'booking_url', 'label' => 'Link đặt bàn chính (Book bord)', 'value' => 'https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d', 'type' => 'url', 'group' => 'links', 'sort_order' => 1],
            ['key' => 'menu_booking_url', 'label' => 'Link đặt bàn trang Menu', 'value' => 'https://book.easytablebooking.com/book/?id=5095f&lang=auto', 'type' => 'url', 'group' => 'links', 'sort_order' => 2],
            ['key' => 'takeaway_url', 'label' => 'Link đặt Take Away', 'value' => 'https://ws.ditbetalingssystem.dk/takeaway/order/1700002963a49da13542e0726b7bb758,c4ca4238a0b923820dcc509a6f75849b', 'type' => 'url', 'group' => 'links', 'sort_order' => 3],
            ['key' => 'google_maps_url', 'label' => 'Link Google Maps', 'value' => 'https://www.google.com/maps/place/Sàigòner+Bistro/@55.6900826,12.5726586,17z/data=!3m1!4b1!4m16!1m9!4m8!1m0!1m6!1m2!1s0x4652537654a91f49:0x5698a485f201ae26!2sØster+Farimagsgade+12,+2100+København!2m2!1d12.5752335!2d55.6900826!3m5!1s0x4652537654a91f49:0x5698a485f201ae26!8m2!3d55.6900826!4d12.5752335!16s%2Fg%2F11lcq1kf8p?entry=ttu', 'type' => 'url', 'group' => 'links', 'sort_order' => 4],
            ['key' => 'instagram_url', 'label' => 'Link Instagram', 'value' => 'https://www.instagram.com/@saigonerbistro', 'type' => 'url', 'group' => 'links', 'sort_order' => 5],
            ['key' => 'facebook_url', 'label' => 'Link Facebook', 'value' => 'https://www.facebook.com/profile.php?id=61554125473344', 'type' => 'url', 'group' => 'links', 'sort_order' => 6],
            ['key' => 'findsmiley_url', 'label' => 'Link FindSmiley Kontrolrapport', 'value' => 'https://www.findsmiley.dk/Sider/KontrolRapport.aspx?Virk6086461', 'type' => 'url', 'group' => 'links', 'sort_order' => 7],

            // Branding
            ['key' => 'logo_header', 'label' => 'Logo Header', 'value' => 'images/brand/logo-header.png', 'type' => 'image', 'group' => 'branding', 'sort_order' => 1],
            ['key' => 'logo_footer', 'label' => 'Logo Footer', 'value' => 'images/brand/logo-footer.png', 'type' => 'image', 'group' => 'branding', 'sort_order' => 2],
            ['key' => 'findsmiley_image', 'label' => 'Ảnh chứng nhận FindSmiley', 'value' => 'images/brand/smiley-kontrol.png', 'type' => 'image', 'group' => 'branding', 'sort_order' => 3],

            // Ticker
            [
                'key' => 'culinary_tags',
                'label' => 'Dải món ăn nổi bật (Trang chủ)',
                'value' => json_encode([
                    'Chả giò',
                    'Hoành thánh tôm thịt',
                    'Gỏi cuốn',
                    'Gỏi đu đủ',
                    'Gà cà ri & Cơm dừa',
                    '12-timers Phở',
                    'Signaturcocktails',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'group' => 'ticker',
                'sort_order' => 1,
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $hours = [
            ['day_label' => 'Mandag', 'hours_text' => 'Lukket', 'is_closed' => true, 'sort_order' => 1],
            ['day_label' => 'Tirsdag', 'hours_text' => '17:00 – 21:30', 'is_closed' => false, 'sort_order' => 2],
            ['day_label' => 'Onsdag', 'hours_text' => '17:00 – 21:30', 'is_closed' => false, 'sort_order' => 3],
            ['day_label' => 'Torsdag', 'hours_text' => '17:00 – 21:30', 'is_closed' => false, 'sort_order' => 4],
            ['day_label' => 'Fredag', 'hours_text' => '17:00 – 23:00', 'is_closed' => false, 'sort_order' => 5],
            ['day_label' => 'Lørdag', 'hours_text' => '17:00 – 23:00', 'is_closed' => false, 'sort_order' => 6],
            ['day_label' => 'Søndag', 'hours_text' => '12:00 – 15:30', 'is_closed' => false, 'sort_order' => 7],
        ];

        if (OpeningHour::count() === 0) {
            foreach ($hours as $hour) {
                OpeningHour::create($hour);
            }
        }

        $sections = [
            [
                'page_slug' => 'home',
                'section_key' => 'hero',
                'section_name' => 'Trang chủ — Hero đầu trang',
                'eyebrow' => 'København Ø · Ved Kartoffelrækkerne',
                'title' => 'Oplev Saigons farverige smage i hjertet af København',
                'subtitle' => 'Besøg Københavns vietnamesiske bistro og gå på opdagelse i vores udvalg af tapasretter, nøje tilberedt efter traditionelle opskrifter — som var du på besøg i Saigons gastronomiske hjemmekøkkener.',
                'image_path' => 'images/gallery/hero-dish.jpg',
                'cta_text' => 'Book bord',
                'extra_data' => [
                    'highlight_word' => 'Saigons',
                    'secondary_cta_text' => 'Se menukort',
                    'info_right_label' => 'Åbent Tir – Søn',
                    'info_right_text' => '+45 4114 2100 · Cocktails & Tapas',
                    'stamp_top' => 'Sàigòner',
                    'stamp_mid' => 'Xin Chào',
                    'stamp_bottom' => 'København Ø',
                ],
                'sort_order' => 1,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'about',
                'section_name' => 'Trang chủ — Om os (Giới thiệu)',
                'eyebrow' => 'Om os',
                'title' => 'Vores passion, familie og hjem — En rejse til Saigon',
                'subtitle' => 'Kære gæst, velkommen til vores kulinariske fristed!',
                'body' => "Mit navn er Bao og efter 6 år som kok i Danmark har jeg kastet mig ud i dette nye eventyr, som jeg glæder mig til at dele med dig. Jeg er opvokset i Saigon og har gennem mange år udviklet min passion for traditionelle vietnamesiske smagsoplevelser, som jeg ønsker at kombinere og nytænke i en nordisk kontekst.\n\nJeg betragter ikke restauranten som blot et spisested — men som mit eget hjem, hvor vores lille “familie” bag Saigoner Bistro vil tage imod dig med hjertevarme og smil.\n\nTrods den rolige og minimalistiske tilgang i min madlavning sigter jeg mod at skabe en eksplosion af smagsnuancer, som du ikke møder i hverdagen.",
                'extra_data' => [
                    'signature' => 'Velbekomme – Xin chào',
                    'location_tag' => 'København Ø',
                ],
                'sort_order' => 2,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'kitchen_highlight',
                'section_name' => 'Trang chủ — Món đặc trưng (Tasting Menu)',
                'eyebrow' => 'Udpluk fra køkkenet',
                'title' => 'Fra gadekøkkenet i Saigon til bordet i Østerbro',
                'subtitle' => 'Tasting Menu · 495,-',
                'cta_text' => 'Se hele menukortet',
                'extra_data' => [
                    'secondary_cta_text' => 'Bestil Take Away',
                ],
                'sort_order' => 3,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'spirit_chef',
                'section_name' => 'Trang chủ — Văn hóa Sài Gòn & Bếp trưởng',
                'eyebrow' => 'Kultur & Sjæl',
                'title' => 'En Saigoner helt ind til hjertet!',
                'subtitle' => 'Lad os sammen begynde eventyret og fortællingen om folket fra Saigon med deres unikke karakter og facon — den samme varme og entusiasme oplever du ved Kartoffelrækkerne i København Ø.',
                'body' => '“Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den helt autentiske smag.”',
                'image_path' => 'images/gallery/chef-son-pham.jpg',
                'extra_data' => [
                    'chef_attribution' => '— Køkkenchef, Son Pham',
                ],
                'sort_order' => 4,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'reviews_header',
                'section_name' => 'Trang chủ — Tiêu đề khu vực đánh giá',
                'eyebrow' => 'Gæsteanmeldelser',
                'title' => 'Hvad vores gæster siger',
                'subtitle' => 'Smagsoplevelser, nærvær og hygge delt af vores gæster i København Ø.',
                'sort_order' => 5,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'cta',
                'section_name' => 'Trang chủ — Khối kêu gọi đặt bàn cuối trang',
                'eyebrow' => 'Velkommen til bords',
                'title' => 'Reserver et bord til en uformel og hjertevarm aften med vores lækre tapas anretninger og velsmagende hovedretter.',
                'subtitle' => 'Vi tager dig med på en uovertruffen smagfuld rejse til Saigons hjemmekøkkener og supplerer med et mix af cocktails med egne opskrifter, dejlige vine og ikke mindst et udvalg af øl.',
                'extra_data' => [
                    'brand_label' => 'Sàigòner Bistro',
                ],
                'sort_order' => 6,
            ],
            // Menu page
            [
                'page_slug' => 'menu',
                'section_key' => 'hero',
                'section_name' => 'Menu — Cover đầu trang',
                'eyebrow' => 'Tapas · Hovedretter · Cocktails',
                'title' => 'Saigoner Bistro Menu',
                'subtitle' => 'Udforsk vores lækre menukort hvor du kan sammensætte små retter fra Tapas collection og tilføje små hovedretter til dine 3, 5 eller 7 tapasretter.',
                'image_path' => 'images/gallery/bistro-cover.jpg',
                'cta_text' => 'Book Bord',
                'extra_data' => [
                    'secondary_cta_text' => 'Bestil Take Away',
                ],
                'sort_order' => 7,
            ],
            [
                'page_slug' => 'menu',
                'section_key' => 'showcase_header',
                'section_name' => 'Menu — Tiêu đề danh sách ảnh thực đơn',
                'eyebrow' => 'Menukort',
                'title' => 'Klik på siderne for at zoome ind',
                'subtitle' => 'Brug piletasterne i fuldskærmsvisningen for at bladre mellem siderne.',
                'cta_text' => 'Book Bord nu',
                'sort_order' => 8,
            ],
            [
                'page_slug' => 'menu',
                'section_key' => 'gallery_header',
                'section_name' => 'Menu — Tiêu đề thư viện ảnh món ăn',
                'eyebrow' => 'Fra køkkenet',
                'title' => 'Et indblik i vores retter & stemning',
                'subtitle' => 'Friske krydderurter, håndrullede klassikere og signaturcocktails skabt til at deles.',
                'sort_order' => 9,
            ],
            // Take Away page
            [
                'page_slug' => 'takeaway',
                'section_key' => 'hero',
                'section_name' => 'Take Away — Cover đầu trang',
                'eyebrow' => 'Bestil · Afhent · Enjoy',
                'title' => 'Velkommen til vores Take Away',
                'subtitle' => 'Nyd Saigons autentiske smage hjemme i stuen. Bestil nemt online og afhent frisklavet mad direkte fra vores køkken på Øster Farimagsgade 12.',
                'image_path' => 'images/gallery/bistro-wide.jpg',
                'cta_text' => 'Bestil nu',
                'sort_order' => 10,
            ],
            [
                'page_slug' => 'takeaway',
                'section_key' => 'steps',
                'section_name' => 'Take Away — 3 bước đặt món',
                'extra_data' => [
                    'steps' => [
                        [
                            'icon' => 'bi-phone',
                            'title' => '1. Bestil online',
                            'desc' => 'Vælg dine foretrukne tapasretter og hovedretter via vores online bestillingssystem.',
                        ],
                        [
                            'icon' => 'bi-shop',
                            'title' => '2. Afhent i København Ø',
                            'desc' => 'Hent din ordre varm og frisklavet på Øster Farimagsgade 12 ved Kartoffelrækkerne.',
                        ],
                        [
                            'icon' => 'bi-heart',
                            'title' => '3. Enjoy',
                            'desc' => 'Del en farverig vietnamesisk smagsoplevelse derhjemme med familie og venner.',
                        ],
                    ],
                ],
                'sort_order' => 11,
            ],
            [
                'page_slug' => 'takeaway',
                'section_key' => 'cta',
                'section_name' => 'Take Away — Khối kêu gọi cuối trang',
                'title' => 'Klar til at bestille?',
                'subtitle' => 'Du kan også se hele menukortet inden du bestiller, eller ringe til os på +45 4114 2100 hvis du har spørgsmål til allergener eller større selskaber.',
                'cta_text' => 'Bestil nu',
                'extra_data' => [
                    'secondary_cta_text' => 'Se menukort',
                ],
                'sort_order' => 12,
            ],
            // Contact page
            [
                'page_slug' => 'contact',
                'section_key' => 'hero',
                'section_name' => 'Kontakt — Cover đầu trang',
                'eyebrow' => 'Øster Farimagsgade 12 · København Ø',
                'title' => 'Book dit bord i dag',
                'subtitle' => '… og lad dine smagsløg rejse til Saigon for en enkel aften i dejligt selskab, hyggelig atmosfære og smilende betjening.',
                'image_path' => 'images/gallery/bistro-cover.jpg',
                'cta_text' => 'Book bord',
                'sort_order' => 13,
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'portrait',
                'section_name' => 'Kontakt — Ảnh chân dung giữa 2 cột thông tin',
                'subtitle' => 'Saigoner Bistro — Vores køkken i København Ø',
                'image_path' => 'images/gallery/bao-portrait-1.jpg',
                'sort_order' => 14,
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'article',
                'section_name' => 'Kontakt — Bài viết Kontraster på en tallerken',
                'eyebrow' => 'Læs mere om os',
                'title' => 'Kontraster på en tallerken',
                'subtitle' => 'Skrevet af André Bentsen · andre@osterbroliv.dk',
                'body' => "Men hvor du måske kommer for de vietnamesiske specialiteter, er der en reel risiko for, at du kommer tilbage på grund af de friske cocktails, der er specialdesignet til at passe til de små tapasanretninger.\n\n– Du kan måske godt se det lidt som en slags streetfood, bare serveret i hjemlige rammer. Det skal ikke være som en restaurant, men som en følelse af at være på besøg hjemme hos nogen i Vietnam, siger Sơn Phạm.\n\nHan har boet i København i snart fem år og forsøger at tage én særlig ting fra danskerne med ind i køkkenet: hygge. I Saigoner Bistro samler han kontrastfyldte retter på et bord fyldt med klassiske ingredienser og traditionelle smagsnuancer, fusioneret med moderne teknikker.\n\n– Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den helt autentiske smag. Den skulle gerne smage hjemmelavet, men som en frisk oplevelse. Både i mad og cocktails.\n\nPå Øster Farimagsgade fortæller Sơn Phạm, at naboerne har taget varmt imod personalet. København er blevet et smukt hjem, og Saigon betyder for ham livets krydderi — et helt madland i sig selv.",
                'image_path' => 'images/gallery/bao-portrait-2.jpg',
                'extra_data' => [
                    'image_caption' => 'Kok Sơn Phạm i køkkenet hos Saigoner Bistro',
                    'lead_caption' => '12 timer inden der bliver sagt vær så god, har kokken Sơn Phạm sat ingredienserne til sin Phở-suppe til at simre i køkkenet på Øster Farimagsgade. Her har Sàigòner Bistro slået dørene op til et hyggeligt sted, hvor små retter tager dig med på en smagsrejse direkte ud af Vietnam.',
                    'smiley_label' => 'Se vores officielle kontrolrapport hos Fødevarestyrelsen:',
                ],
                'sort_order' => 15,
            ],
        ];

        foreach ($sections as $section) {
            PageSection::updateOrCreate(
                ['page_slug' => $section['page_slug'], 'section_key' => $section['section_key']],
                $section
            );
        }

        if (Dish::count() === 0) {
            $dishes = [
                [
                    'name' => 'Chả giò & Hoành thánh tôm thịt',
                    'description' => 'Sprøde forårsruller og wontons med rejer, svinekød, hvidløg og østerssauce',
                    'category_tag' => 'Snack Plate',
                    'price_text' => null,
                    'show_on_home' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Gỏi cuốn & Gỏi đu đủ',
                    'description' => 'Friske sommerruller med avocado og tofu samt krydret grøn papaya-salat med rejer',
                    'category_tag' => 'Frisk & Sprød',
                    'price_text' => null,
                    'show_on_home' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Gà cà ri & Cơm dừa',
                    'description' => 'Cremet kokoskarry med citrongræs, serveret med duftende kokosris',
                    'category_tag' => 'Hovedret',
                    'price_text' => null,
                    'show_on_home' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Signaturcocktails & Vinmenu',
                    'description' => 'Egne cocktailopskrifter og udvalgte vine (3 glas 295,- / 4 glas 375,-)',
                    'category_tag' => 'Bar & Vin',
                    'price_text' => null,
                    'show_on_home' => true,
                    'sort_order' => 4,
                ],
            ];
            foreach ($dishes as $dish) {
                Dish::create($dish);
            }
        }

        if (MenuPage::count() === 0) {
            for ($i = 1; $i <= 6; $i++) {
                MenuPage::create([
                    'title' => "Saigoner Bistro Menukort — Side {$i}",
                    'image_path' => "images/menu/menu-page-{$i}.png",
                    'sort_order' => $i,
                    'is_active' => true,
                ]);
            }
        }

        if (GalleryImage::count() === 0) {
            $gallery = [
                // home_about (6 photos)
                ['group_key' => 'home_about', 'image_path' => 'images/gallery/dish-01.jpg', 'caption' => 'Saigoner Bistro — Tapas & friske smage', 'sort_order' => 1],
                ['group_key' => 'home_about', 'image_path' => 'images/gallery/dish-02.jpg', 'caption' => 'Saigoner Bistro — Håndlavede specialiteter', 'sort_order' => 2],
                ['group_key' => 'home_about', 'image_path' => 'images/gallery/dish-03.jpg', 'caption' => 'Saigoner Bistro — Deling ved bordet', 'sort_order' => 3],
                ['group_key' => 'home_about', 'image_path' => 'images/gallery/dish-04.jpg', 'caption' => 'Saigoner Bistro — Smag af Saigon', 'sort_order' => 4],
                ['group_key' => 'home_about', 'image_path' => 'images/gallery/dish-05.jpg', 'caption' => 'Saigoner Bistro — Friske råvarer', 'sort_order' => 5],
                ['group_key' => 'home_about', 'image_path' => 'images/gallery/dish-08.jpg', 'caption' => 'Saigoner Bistro — Stemning i bistroen', 'sort_order' => 6],
                // home_kitchen (3 photos)
                ['group_key' => 'home_kitchen', 'image_path' => 'images/gallery/bistro-wide.jpg', 'caption' => 'Saigoner Bistro — Vores bistro på Øster Farimagsgade', 'sort_order' => 1],
                ['group_key' => 'home_kitchen', 'image_path' => 'images/gallery/dish-07.jpg', 'caption' => 'Saigoner Bistro — Tapasretter', 'sort_order' => 2],
                ['group_key' => 'home_kitchen', 'image_path' => 'images/gallery/dish-10.jpg', 'caption' => 'Saigoner Bistro — Gæstfri aften', 'sort_order' => 3],
                // menu_gallery (6 photos)
                ['group_key' => 'menu_gallery', 'image_path' => 'images/gallery/dish-09.jpg', 'caption' => 'Vietnamesiske tapasretter', 'sort_order' => 1],
                ['group_key' => 'menu_gallery', 'image_path' => 'images/gallery/dish-10.jpg', 'caption' => 'Aftenstemning ved bordet', 'sort_order' => 2],
                ['group_key' => 'menu_gallery', 'image_path' => 'images/gallery/dish-11.jpg', 'caption' => 'Deling af små retter', 'sort_order' => 3],
                ['group_key' => 'menu_gallery', 'image_path' => 'images/gallery/bistro-wide.jpg', 'caption' => 'Indretning & bistroatmosfære', 'sort_order' => 4],
                ['group_key' => 'menu_gallery', 'image_path' => 'images/gallery/dish-12.jpg', 'caption' => 'Autentisk smag fra Saigon', 'sort_order' => 5],
                ['group_key' => 'menu_gallery', 'image_path' => 'images/gallery/dish-13.jpg', 'caption' => 'Cocktails og gastronomi', 'sort_order' => 6],
            ];
            foreach ($gallery as $item) {
                GalleryImage::create($item);
            }
        }

        if (SaigonTrait::count() === 0) {
            $traits = [
                ['number_label' => '01', 'title' => 'Entusiastiske og glade', 'description' => 'Altid klar til at hjælpe og byde gæster velkommen med smil og venlighed.', 'sort_order' => 1],
                ['number_label' => '02', 'title' => 'Kreativt sind', 'description' => 'En levende blanding af tradition og innovation — fra gadekunst til madlavning.', 'sort_order' => 2],
                ['number_label' => '03', 'title' => 'Madelskere', 'description' => 'Elsker mad og er inspireret af Saigons rige og varierede gadekøkken.', 'sort_order' => 3],
                ['number_label' => '04', 'title' => 'Sociale værter', 'description' => 'Hjertelige, nærværende og nemme at føle sig hjemme hos fra første minut.', 'sort_order' => 4],
                ['number_label' => '05', 'title' => 'Tålmodighed & udholdenhed', 'description' => 'Kvalitet tager tid — både i livet og i de simrende gryder i køkkenet.', 'sort_order' => 5],
                ['number_label' => '06', 'title' => 'Passion & dedikation', 'description' => 'Hver tallerken laves med stolthed, kærlighed og respekt for lokal kultur.', 'sort_order' => 6],
            ];
            foreach ($traits as $trait) {
                SaigonTrait::create($trait);
            }
        }

        if (Review::count() === 0) {
            $reviews = [
                [
                    'author_name' => 'Martin',
                    'review_date' => 'Februar, 2024',
                    'rating' => 5,
                    'quote' => '“Dejligt besøg med især rigtig god og levende betjening. Lækre forretter og god hovedret. Alt i alt en fin oplevelse og helt sikkert anbefalelsesværdig.”',
                    'sort_order' => 1,
                ],
                [
                    'author_name' => 'Sofie & Kasper',
                    'review_date' => 'Maj, 2024',
                    'rating' => 5,
                    'quote' => '“Fantastisk stemning ved Kartoffelrækkerne! Vi delte fem tapasretter og et par signaturcocktails, og alt smagte helt frisklavet og fuld af dybde.”',
                    'sort_order' => 2,
                ],
                [
                    'author_name' => 'Henrik',
                    'review_date' => 'September, 2024',
                    'rating' => 5,
                    'quote' => '“En lille perle på Østerbro. Phở-suppen og de sprøde forretter sidder lige i skabet, og man føler sig virkelig velkommen fra første minut.”',
                    'sort_order' => 3,
                ],
                [
                    'author_name' => 'Camilla',
                    'review_date' => 'Oktober, 2025',
                    'rating' => 5,
                    'quote' => '“Uformelt, hyggeligt og med smagsoplevelser man husker længe. De hjemmelavede cocktails passer perfekt til retterne — vi kommer helt sikkert igen.”',
                    'sort_order' => 4,
                ],
            ];
            foreach ($reviews as $review) {
                Review::create($review);
            }
        }
    }
}
