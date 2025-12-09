<?php
session_start();

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr';
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    $params = $_GET;
    unset($params['lang']);
    $queryString = http_build_query($params);
    header("Location: " . $_SERVER['PHP_SELF'] . ($queryString ? '?' . $queryString : ''));
    exit();
}

$lang_code = $_SESSION['lang'];

$lang = [
    'fr' => [
        'dir' => 'ltr',
        'title' => 'Hotel Atlantic',
        'home' => 'Accueil',
        'rooms' => 'Chambres',
        'facilities' => 'Équipements',
        'contact' => 'Contact',
        'logout' => 'Déconnexion',
        'welcome' => 'Bienvenue à Hotel Atlantic',
        'slogan' => 'L\'art de recevoir, une tradition perpétuée depuis 1923',
        'our_rooms' => 'Nos Chambres',
        'book' => 'Réserver',
        'reservation' => 'RÉSERVATION',
        'guest_info' => 'Informations Client',
        'res_info' => 'Détails Réservation',
        'name' => 'Nom Complet',
        'email' => 'Email',
        'country' => 'Pays',
        'phone' => 'Téléphone',
        'room_type' => 'Type de Chambre',
        'no_room' => 'Nbr de Chambres',
        'meal' => 'Formule Hébergement',
        'logement_simple' => 'Logement Simple',
        'petit_dejeuner' => 'Petit Déjeuner',
        'checkin' => 'Arrivée',
        'checkout' => 'Départ',
        'submit' => 'Envoyer',
        'footer_credit' => 'Créé par @tushar',
        'select_country' => 'Sélectionnez votre pays',
        'chambre_single' => 'Chambre Single',
        'chambre_double' => 'Chambre Double',
        'suite' => 'Suite',
        'currency' => 'DT',
        'price_details' => 'Détails du Prix',
        'rate_per_night' => 'Prix par nuit',
        'nights' => 'Nuits',
        'total' => 'Total',
        'overview' => 'Aperçu',
        'key_features' => 'Caractéristiques principales',
        'reserve_now' => 'Réservez maintenant !',
        'about' => 'Histoire',
        'history_title' => 'Notre Histoire',
        // TEXTE COMPLET ICI
        'history_text' => "Fondé en 1923 en plein cœur de l'Oasis de Gabès sur l'avenue Habib Bourguiba, l'Hôtel Atlantic s'est imposé dès l'époque du protectorat comme un joyau de l'architecture coloniale du Sud tunisien, attirant une clientèle d'officiers et de voyageurs fortunés séduits par son standing moderne pour l'époque et ses balcons en fer forgé offrant une vue imprenable sur l'effervescence de la ville. Ce statut privilégié l'a naturellement placé au centre des enjeux stratégiques de la Seconde Guerre mondiale, notamment lors de la campagne de Tunisie en 1943, où la légende locale, tenace et fièrement transmise, affirme que le Maréchal Erwin Rommel y aurait établi son quartier général pour diriger les opérations de la ligne Mareth avant la retraite de l'Afrikakorps. Bien que les décennies aient effacé son lustre d'antan, le transformant en un établissement plus modeste, l'hôtel a miraculeusement survécu aux bombardements et aux modernisations urbaines pour demeurer un gardien silencieux de la mémoire gabésienne, offrant encore aujourd'hui aux visiteurs, à travers ses longs couloirs carrelés et sa façade patinée, une immersion authentique et nostalgique dans l'atmosphère des années folles."
    ],
    'en' => [
        'dir' => 'ltr',
        'title' => 'Hotel Atlantic',
        'home' => 'Home',
        'rooms' => 'Rooms',
        'facilities' => 'Facilities',
        'contact' => 'Contact Us',
        'logout' => 'Logout',
        'welcome' => 'Welcome to Hotel Atlantic',
        'slogan' => 'The art of hospitality, a tradition perpetuated since 1923',
        'our_rooms' => 'Our Rooms',
        'book' => 'Book',
        'reservation' => 'RESERVATION',
        'guest_info' => 'Guest Information',
        'res_info' => 'Reservation Information',
        'name' => 'Full Name',
        'email' => 'Email',
        'country' => 'Country',
        'phone' => 'Phone No',
        'room_type' => 'Room Type',
        'no_room' => 'No of Room',
        'meal' => 'Accommodation Plan',
        'logement_simple' => 'Room Only',
        'petit_dejeuner' => 'Breakfast Included',
        'checkin' => 'Check-In',
        'checkout' => 'Check-Out',
        'submit' => 'Submit',
        'footer_credit' => 'Created by @tushar',
        'select_country' => 'Select your country',
        'chambre_single' => 'Single Room',
        'chambre_double' => 'Double Room',
        'suite' => 'Suite',
        'currency' => 'TND',
        'price_details' => 'Price Details',
        'rate_per_night' => 'Rate per Night',
        'nights' => 'Nights',
        'total' => 'Total',
        'overview' => 'Overview',
        'key_features' => 'Key Features',
        'reserve_now' => 'Reserve Now!',
        'about' => 'History',
        'history_title' => 'Our History',
        // FULL TEXT HERE
        'history_text' => "Founded in 1923 in the heart of the Gabès Oasis on Habib Bourguiba Avenue, Hotel Atlantic established itself during the protectorate era as a jewel of colonial architecture in southern Tunisia, attracting a clientele of officers and wealthy travelers drawn by its modern standing for the time and its wrought-iron balconies offering breathtaking views of the bustling city. This privileged status naturally placed it at the center of strategic stakes during World War II, notably during the Tunisian campaign in 1943, where local legend, persistent and proudly passed down, claims that Field Marshal Erwin Rommel established his headquarters here to direct operations for the Mareth Line before the retreat of the Afrikakorps. Although decades have faded its former luster, transforming it into a more modest establishment, the hotel miraculously survived bombings and urban modernization to remain a silent guardian of Gabesian memory, still offering visitors today, through its long tiled corridors and weathered facade, an authentic and nostalgic immersion into the atmosphere of the Roaring Twenties."
    ],
    'ar' => [
        'dir' => 'rtl',
        'title' => 'فندق أتلانتيك',
        'home' => 'الرئيسية',
        'rooms' => 'غرفنا',
        'facilities' => 'المرافق',
        'contact' => 'تواصل معنا',
        'logout' => 'تسجيل خروج',
        'welcome' => 'مرحباً بكم في فندق أتلانتيك',
        'slogan' => 'فن الضيافة، تقليد راسخ منذ عام 1923',
        'our_rooms' => 'غرفنا',
        'book' => 'احجز الآن',
        'reservation' => 'الحجز',
        'guest_info' => 'معلومات الضيف',
        'res_info' => 'تفاصيل الحجز',
        'name' => 'الاسم الكامل',
        'email' => 'البريد الإلكتروني',
        'country' => 'الدولة',
        'phone' => 'رقم الهاتف',
        'room_type' => 'نوع الغرفة',
        'no_room' => 'عدد الغرف',
        'meal' => 'نظام الإقامة',
        'logement_simple' => 'إقامة فقط',
        'petit_dejeuner' => 'شامل الإفطار',
        'checkin' => 'تسجيل دخول',
        'checkout' => 'تسجيل خروج',
        'submit' => 'إرسال',
        'footer_credit' => 'تم إنشاؤه بواسطة @tushar',
        'select_country' => 'اختر دولتك',
        'chambre_single' => 'غرفة مفردة',
        'chambre_double' => 'غرفة مزدوجة',
        'suite' => 'جناح',
        'currency' => 'د.ت',
        'price_details' => 'تفاصيل السعر',
        'rate_per_night' => 'السعر لليلة',
        'nights' => 'الليالي',
        'total' => 'المجموع',
        'overview' => 'نظرة عامة',
        'key_features' => 'الميزات الرئيسية',
        'reserve_now' => 'احجز الآن!',
        'about' => 'تاريخنا',
        'history_title' => 'قصة الفندق',
        // FULL TEXT HERE
        'history_text' => "تأسس فندق أتلانتيك عام 1923 في قلب واحة قابس بشارع الحبيب بورقيبة، وفرض نفسه منذ عهد الحماية كجوهرة للعمارة الاستعمارية في الجنوب التونسي، جاذباً ضباطاً ومسافرين أثرياء أغراهم مستواه العصري آنذاك وشرفاته المصنوعة من الحديد المطاوع المطلة على صخب المدينة. هذا الوضع المميز جعله في قلب الرهانات الاستراتيجية للحرب العالمية الثانية، خاصة خلال حملة تونس عام 1943، حيث تؤكد الأسطورة المحلية الراسخة أن المارشال إرفين رومل اتخذ منه مقراً لقيادته لإدارة عمليات خط مارث قبل انسحاب الفيلق الأفريقي. ورغم أن العقود قد محت بريقه القديم ليصبح مؤسسة أكثر تواضعاً، إلا أن الفندق نجا بأعجوبة من القصف والتحديثات العمرانية ليظل حارساً صامتاً للذاكرة القابسية، مقدماً للزوار اليوم، عبر ممراته الطويلة المبلطة وواجهته العتيقة، انغماساً أصيلاً وحنينياً في أجواء العشرينيات الصاخبة."
    ]
];

$t = $lang[$lang_code];
?>