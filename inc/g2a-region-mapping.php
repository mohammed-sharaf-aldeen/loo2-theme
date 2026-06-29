<?php
/**
 * G2A Region to Countries Mapping
 *
 * Maps G2A region strings to ISO 3166-1 alpha-2 country codes.
 * Used to determine if a product can be activated in the visitor's country.
 *
 * @package Loo2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the complete region-to-countries mapping.
 *
 * @return array Associative array of region => array of country codes
 */
function loo2_get_region_mapping() {
    return array(

        // ─── Global ───────────────────────────────────────────────
        'GLOBAL' => '*', // Special: means ALL countries

        // ─── Continental / Multi-country ──────────────────────────
        'EUROPE' => array(
            'AL','AD','AT','BA','BE','BG','HR','CY','CZ','DK','EE','FI','FR',
            'DE','GR','HU','IS','IE','IT','XK','LV','LI','LT','LU','MT','ME',
            'MC','NL','MK','NO','PL','PT','RO','SM','RS','SK','SI','ES','SE',
            'CH','GB','VA',
        ),

        'AMERICA' => array(
            // North America
            'US','CA','MX',
            // Central America
            'BZ','CR','SV','GT','HN','NI','PA',
            // Caribbean
            'AG','BS','BB','CU','DM','DO','GD','HT','JM','KN','LC','VC','TT',
            // South America
            'AR','BO','BR','CL','CO','EC','GY','PY','PE','SR','UY','VE',
        ),

        'NORTH AMERICA' => array(
            'US','CA','MX',
        ),

        'SOUTH AMERICA' => array(
            'AR','BO','BR','CL','CO','EC','GY','PY','PE','SR','UY','VE',
        ),

        'LATIN AMERICA' => array(
            'MX','BZ','CR','SV','GT','HN','NI','PA',
            'AG','BS','BB','CU','DM','DO','GD','HT','JM','KN','LC','VC','TT',
            'AR','BO','BR','CL','CO','EC','GY','PY','PE','SR','UY','VE',
        ),

        'RU/CIS' => array(
            'RU','AM','AZ','BY','GE','KZ','KG','MD','TJ','TM','UA','UZ',
        ),

        'SOUTH EASTERN ASIA' => array(
            'BN','KH','ID','LA','MY','MM','PH','SG','TH','TL','VN',
        ),

        'EASTERN ASIA' => array(
            'CN','HK','JP','KR','MO','MN','TW',
        ),

        'ASIA' => array(
            // East Asia
            'CN','HK','JP','KR','MO','MN','TW',
            // Southeast Asia
            'BN','KH','ID','LA','MY','MM','PH','SG','TH','TL','VN',
            // South Asia
            'AF','BD','BT','IN','MV','NP','PK','LK',
            // Central Asia
            'KZ','KG','TJ','TM','UZ',
            // Western Asia
            'SA','AE','BH','KW','OM','QA','YE','IQ','JO','LB','SY','PS','IL','TR','CY',
        ),

        'WESTERN ASIA' => array(
            'SA','AE','BH','KW','OM','QA','YE','IQ','JO','LB','SY','PS','IL','TR','CY','GE','AM','AZ',
        ),

        'MIDDLE EAST' => array(
            'SA','AE','BH','KW','OM','QA','YE','IQ','JO','LB','SY','PS','IL','TR','EG',
        ),

        'AFRICA' => array(
            'DZ','AO','BJ','BW','BF','BI','CV','CM','CF','TD','KM','CD','CG','CI','DJ',
            'EG','GQ','ER','SZ','ET','GA','GM','GH','GN','GW','KE','LS','LR','LY',
            'MG','MW','ML','MR','MU','MA','MZ','NA','NE','NG','RW','ST','SN','SC',
            'SL','SO','ZA','SS','SD','TZ','TG','TN','UG','ZM','ZW',
        ),

        'OCEANIA' => array(
            'AU','NZ','FJ','PG','WS','TO','VU','SB','KI','FM','MH','NR','PW','TV',
        ),

        'EMEA' => array(
            // Europe
            'AL','AD','AT','BA','BE','BG','HR','CY','CZ','DK','EE','FI','FR',
            'DE','GR','HU','IS','IE','IT','XK','LV','LI','LT','LU','MT','ME',
            'MC','NL','MK','NO','PL','PT','RO','SM','RS','SK','SI','ES','SE',
            'CH','GB','VA',
            // Middle East
            'SA','AE','BH','KW','OM','QA','YE','IQ','JO','LB','SY','PS','IL','TR',
            // Africa
            'DZ','AO','BJ','BW','BF','BI','CV','CM','CF','TD','KM','CD','CG','CI','DJ',
            'EG','GQ','ER','SZ','ET','GA','GM','GH','GN','GW','KE','LS','LR','LY',
            'MG','MW','ML','MR','MU','MA','MZ','NA','NE','NG','RW','ST','SN','SC',
            'SL','SO','ZA','SS','SD','TZ','TG','TN','UG','ZM','ZW',
        ),

        // ─── EU Specific ─────────────────────────────────────────
        'EU' => array(
            'AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU',
            'IE','IT','LV','LT','LU','MT','NL','PL','PT','RO','SK','SI','ES','SE',
        ),

        // ─── Single Country Regions ──────────────────────────────
        'GERMANY'           => array('DE'),
        'INDIA'             => array('IN'),
        'POLAND'            => array('PL'),
        'UNITED KINGDOM'    => array('GB'),
        'UNITED STATES'     => array('US'),
        'CANADA'            => array('CA'),
        'FRANCE'            => array('FR'),
        'ITALY'             => array('IT'),
        'SPAIN'             => array('ES'),
        'BRAZIL'            => array('BR'),
        'AUSTRALIA'         => array('AU'),
        'JAPAN'             => array('JP'),
        'RUSSIA'            => array('RU'),
        'CHINA'             => array('CN'),
        'TURKEY'            => array('TR'),
        'MEXICO'            => array('MX'),
        'ARGENTINA'         => array('AR'),
        'COLOMBIA'          => array('CO'),
        'CHILE'             => array('CL'),
        'SAUDI ARABIA'      => array('SA'),
        'NETHERLANDS'       => array('NL'),
        'SWEDEN'            => array('SE'),
        'NORWAY'            => array('NO'),
        'DENMARK'           => array('DK'),
        'CZECH REPUBLIC'    => array('CZ'),
        'ROMANIA'           => array('RO'),
        'HUNGARY'           => array('HU'),
        'PORTUGAL'          => array('PT'),
        'GREECE'            => array('GR'),
        'BELGIUM'           => array('BE'),
        'AUSTRIA'           => array('AT'),
        'SWITZERLAND'       => array('CH'),
        'IRELAND'           => array('IE'),
        'FINLAND'           => array('FI'),
        'SOUTH KOREA'       => array('KR'),
        'KOREA'             => array('KR'),
        'TAIWAN'            => array('TW'),
        'HONG KONG'         => array('HK'),
        'SINGAPORE'         => array('SG'),
        'MALAYSIA'          => array('MY'),
        'THAILAND'          => array('TH'),
        'INDONESIA'         => array('ID'),
        'PHILIPPINES'       => array('PH'),
        'VIETNAM'           => array('VN'),
        'PAKISTAN'           => array('PK'),
        'BANGLADESH'        => array('BD'),
        'EGYPT'             => array('EG'),
        'SOUTH AFRICA'      => array('ZA'),
        'NIGERIA'           => array('NG'),
        'KENYA'             => array('KE'),
        'MOROCCO'           => array('MA'),
        'UKRAINE'           => array('UA'),
        'ISRAEL'            => array('IL'),
        'UAE'               => array('AE'),
        'UNITED ARAB EMIRATES' => array('AE'),
        'KUWAIT'            => array('KW'),
        'QATAR'             => array('QA'),
        'BAHRAIN'           => array('BH'),
        'OMAN'              => array('OM'),
        'JORDAN'            => array('JO'),
        'IRAQ'              => array('IQ'),
        'NEW ZEALAND'       => array('NZ'),
        'PERU'              => array('PE'),
        'VENEZUELA'         => array('VE'),
        'URUGUAY'           => array('UY'),
        'PARAGUAY'          => array('PY'),
        'BOLIVIA'           => array('BO'),
        'ECUADOR'           => array('EC'),
        'CROATIA'           => array('HR'),
        'SERBIA'            => array('RS'),
        'BULGARIA'          => array('BG'),
        'SLOVAKIA'          => array('SK'),
        'SLOVENIA'          => array('SI'),
        'LITHUANIA'         => array('LT'),
        'LATVIA'            => array('LV'),
        'ESTONIA'           => array('EE'),
        'ICELAND'           => array('IS'),
        'LUXEMBOURG'        => array('LU'),
        'MALTA'             => array('MT'),
        'CYPRUS'            => array('CY'),
    );
}

/**
 * Check if a country code is supported by a given G2A region.
 *
 * @param string $region       The G2A region string (e.g. "GLOBAL", "EUROPE", "GERMANY")
 * @param string $country_code ISO 3166-1 alpha-2 country code (e.g. "SA", "US")
 * @return bool True if the country is in the region, false otherwise
 */
function loo2_is_country_in_region( $region, $country_code ) {
    $mapping = loo2_get_region_mapping();
    $region_upper = strtoupper( trim( $region ) );
    $country_upper = strtoupper( trim( $country_code ) );

    // Check for exact match first
    if ( isset( $mapping[ $region_upper ] ) ) {
        $countries = $mapping[ $region_upper ];

        // GLOBAL = all countries
        if ( $countries === '*' ) {
            return true;
        }

        return in_array( $country_upper, $countries, true );
    }

    // If region is not found in mapping, try partial match
    foreach ( $mapping as $key => $countries ) {
        if ( stripos( $region_upper, $key ) !== false || stripos( $key, $region_upper ) !== false ) {
            if ( $countries === '*' ) {
                return true;
            }
            return in_array( $country_upper, $countries, true );
        }
    }

    // Unknown region - assume not supported
    return false;
}

/**
 * Get the visitor's country code using WooCommerce geolocation.
 *
 * @return string ISO 3166-1 alpha-2 country code or empty string
 */
function loo2_get_visitor_country() {
    // Try WooCommerce geolocation first
    if ( class_exists( 'WC_Geolocation' ) ) {
        $geo      = WC_Geolocation::geolocate_ip();
        $country  = isset( $geo['country'] ) ? $geo['country'] : '';
        if ( ! empty( $country ) ) {
            return strtoupper( $country );
        }
    }

    // Fallback: WooCommerce customer country
    if ( function_exists( 'WC' ) && WC()->customer ) {
        $country = WC()->customer->get_billing_country();
        if ( ! empty( $country ) ) {
            return strtoupper( $country );
        }
    }

    // Default to SA (Saudi Arabia) as the store's primary market
    return 'SA';
}

/**
 * Get country name in Arabic by country code.
 *
 * @param string $country_code ISO 3166-1 alpha-2 country code
 * @return string Country name in Arabic
 */
function loo2_get_country_name_ar( $country_code ) {
    $names = array(
        'SA' => 'السعودية',
        'AE' => 'الإمارات',
        'BH' => 'البحرين',
        'KW' => 'الكويت',
        'OM' => 'عُمان',
        'QA' => 'قطر',
        'YE' => 'اليمن',
        'IQ' => 'العراق',
        'JO' => 'الأردن',
        'LB' => 'لبنان',
        'SY' => 'سوريا',
        'PS' => 'فلسطين',
        'EG' => 'مصر',
        'MA' => 'المغرب',
        'DZ' => 'الجزائر',
        'TN' => 'تونس',
        'LY' => 'ليبيا',
        'SD' => 'السودان',
        'TR' => 'تركيا',
        'US' => 'الولايات المتحدة',
        'GB' => 'المملكة المتحدة',
        'DE' => 'ألمانيا',
        'FR' => 'فرنسا',
        'IT' => 'إيطاليا',
        'ES' => 'إسبانيا',
        'NL' => 'هولندا',
        'BE' => 'بلجيكا',
        'AT' => 'النمسا',
        'CH' => 'سويسرا',
        'SE' => 'السويد',
        'NO' => 'النرويج',
        'DK' => 'الدنمارك',
        'FI' => 'فنلندا',
        'PL' => 'بولندا',
        'CZ' => 'التشيك',
        'RO' => 'رومانيا',
        'HU' => 'المجر',
        'GR' => 'اليونان',
        'PT' => 'البرتغال',
        'IE' => 'أيرلندا',
        'RU' => 'روسيا',
        'UA' => 'أوكرانيا',
        'IN' => 'الهند',
        'CN' => 'الصين',
        'JP' => 'اليابان',
        'KR' => 'كوريا الجنوبية',
        'BR' => 'البرازيل',
        'MX' => 'المكسيك',
        'AR' => 'الأرجنتين',
        'CA' => 'كندا',
        'AU' => 'أستراليا',
        'NZ' => 'نيوزيلندا',
        'ZA' => 'جنوب أفريقيا',
        'NG' => 'نيجيريا',
        'KE' => 'كينيا',
        'IL' => 'إسرائيل',
        'PK' => 'باكستان',
        'MY' => 'ماليزيا',
        'SG' => 'سنغافورة',
        'TH' => 'تايلاند',
        'ID' => 'إندونيسيا',
        'PH' => 'الفلبين',
        'VN' => 'فيتنام',
        'TW' => 'تايوان',
        'HK' => 'هونغ كونغ',
        'CL' => 'تشيلي',
        'CO' => 'كولومبيا',
        'PE' => 'بيرو',
    );

    $code = strtoupper( $country_code );
    return isset( $names[ $code ] ) ? $names[ $code ] : $country_code;
}
