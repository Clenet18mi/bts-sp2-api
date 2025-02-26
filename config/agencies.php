<?php

return [
    'agencies_total' => 200,
    /*
    |--------------------------------------------------------------------------
    | Data source
    |--------------------------------------------------------------------------
    */
    'csv_url' => 'https://static.data.gouv.fr/resources/communes-de-france-base-des-codes-postaux/20241113-073516/20230823-communes-departement-region.csv',

    /*
    |--------------------------------------------------------------------------
    | API config
    |--------------------------------------------------------------------------
    */
    'api_url' => 'https://api-adresse.data.gouv.fr/reverse',
    'api_timeout' => 3,
    'api_connect_timeout' => 3,
    'max_retries' => 0,
    'retry_delay' => 1,
    'concurrent_requests' => 10,

    /*
    |--------------------------------------------------------------------------
    | Excluded
    |--------------------------------------------------------------------------
    */
    'excluded_regions' => [
        'Guadeloupe',
        'Martinique',
        'Guyane',
        'La Réunion',
        'Mayotte',
        ''
    ],

    /*
    |--------------------------------------------------------------------------
    | User Agents use for rotation
    |--------------------------------------------------------------------------
    */
    'user_agents' => [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.5735.199 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.5672.126 Safari/537.36',
        'Mozilla/5.0 (Windows NT 6.1; WOW64; rv:96.0) Gecko/20100101 Firefox/96.0',
        'Mozilla/5.0 (Linux; Android 13; SM-A536E) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.5672.64 Mobile Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Edge/114.0.1823.45 Safari/537.36',
        'Mozilla/5.0 (Linux; Android 12; SM-G991B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.5672.77 Mobile Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 11_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.114 Safari/537.36',
        'Mozilla/5.0 (Windows NT 6.3; Trident/7.0; AS; rv:11.0) like Gecko',
        'Mozilla/5.0 (Linux; Android 10; Pixel 4 XL Build/QP1A.191005.007) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.159 Mobile Safari/537.36',
        'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.4896.127 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Safari/537.36 Edge/91.0.864.59',
        'Mozilla/5.0 (Windows NT 6.1; rv:90.0) Gecko/20100101 Firefox/90.0',
        'Mozilla/5.0 (Windows NT 6.1; Trident/7.0; AS; AS; .NET CLR 4.0.30319) like Gecko',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:103.0) Gecko/20100101 Firefox/103.0',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.5735.199 Safari/537.36',
        'Mozilla/5.0 (Linux; Android 13; SM-A136B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.5672.83 Mobile Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/103.0.5060.134 Safari/537.36',
        'Mozilla/5.0 (Linux; Android 11; SM-N976B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.82 Mobile Safari/537.36',
        'Mozilla/5.0 (Windows NT 6.3; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
        'Mozilla/5.0 (Windows NT 6.1; rv:86.0) Gecko/20100101 Firefox/86.0',
        'Mozilla/5.0 (Linux; Android 9; SM-J730GM) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/80.0.3987.119 Mobile Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.5359.125 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.4896.75 Safari/537.36',
    ],

    /*
    |--------------------------------------------------------------------------
    | Prefecture of each department
    |--------------------------------------------------------------------------
    */
    'prefectures' => [
        '01' => 'BOURG-EN-BRESSE',
        '02' => 'LAON',
        '03' => 'MOULINS',
        '04' => 'DIGNE-LES-BAINS',
        '05' => 'GAP',
        '06' => 'NICE',
        '07' => 'PRIVAS',
        '08' => 'CHARLEVILLE-MEZIERES',
        '09' => 'FOIX',
        '10' => 'TROYES',
        '11' => 'CARCASSONNE',
        '12' => 'RODEZ',
        '13' => 'MARSEILLE-01',
        '14' => 'CAEN',
        '15' => 'AURILLAC',
        '16' => 'ANGOULEME',
        '17' => 'LA ROCHELLE',
        '18' => 'BOURGES',
        '19' => 'TULLE',
        '21' => 'DIJON',
        '22' => 'SAINT-BRIEUC',
        '23' => 'GUERET',
        '24' => 'PERIGUEUX',
        '25' => 'BESANCON',
        '26' => 'VALENCE',
        '27' => 'EVREUX',
        '28' => 'CHARTRES',
        '29' => 'QUIMPER',
        '2A' => 'AJACCIO',
        '2B' => 'BASTIA',
        '30' => 'NIMES',
        '31' => 'TOULOUSE',
        '32' => 'AUCH',
        '33' => 'BORDEAUX',
        '34' => 'MONTPELLIER',
        '35' => 'RENNES',
        '36' => 'CHATEAUROUX',
        '37' => 'TOURS',
        '38' => 'GRENOBLE',
        '39' => 'LONS-LE-SAUNIER',
        '40' => 'MONT-DE-MARSAN',
        '41' => 'BLOIS',
        '42' => 'SAINT-ETIENNE',
        '43' => 'LE PUY-EN-VELAY',
        '44' => 'NANTES',
        '45' => 'ORLEANS',
        '46' => 'CAHORS',
        '47' => 'AGEN',
        '48' => 'MENDE',
        '49' => 'ANGERS',
        '50' => 'SAINT-LO',
        '51' => 'CHALONS-EN-CHAMPAGNE',
        '52' => 'CHAUMONT',
        '53' => 'LAVAL',
        '54' => 'NANCY',
        '55' => 'BAR-LE-DUC',
        '56' => 'VANNES',
        '57' => 'METZ',
        '58' => 'NEVERS',
        '59' => 'LILLE',
        '60' => 'BEAUVAIS',
        '61' => 'ALENCON',
        '62' => 'ARRAS',
        '63' => 'CLERMONT-FERRAND',
        '64' => 'PAU',
        '65' => 'TARBES',
        '66' => 'PERPIGNAN',
        '67' => 'STRASBOURG',
        '68' => 'COLMAR',
        '69' => 'LYON 01',
        '70' => 'VESOUL',
        '71' => 'MACON',
        '72' => 'LE MANS',
        '73' => 'CHAMBERY',
        '74' => 'ANNECY',
        '75' => 'PARIS 01',
        '76' => 'ROUEN',
        '77' => 'MELUN',
        '78' => 'VERSAILLES',
        '79' => 'NIORT',
        '80' => 'AMIENS',
        '81' => 'ALBI',
        '82' => 'MONTAUBAN',
        '83' => 'TOULON',
        '84' => 'AVIGNON',
        '85' => 'LA ROCHE-SUR-YON',
        '86' => 'POITIERS',
        '87' => 'LIMOGES',
        '88' => 'EPINAL',
        '89' => 'AUXERRE',
        '90' => 'BELFORT',
        '91' => 'EVRY',
        '92' => 'NANTERRE',
        '93' => 'BOBIGNY',
        '94' => 'CRETEIL',
        '95' => 'CERGY'
    ],
];
