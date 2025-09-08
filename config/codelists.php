<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */
    

    'codelist' => [
        'legal_entities_person' => 20, //Хуулийн этгээдийн төрөл
        'legal_entities_person' => 27, //Хуулийн этгээдийн төрөл
        'countries' => 37, //Улс жагсаалт
        'bank_list' => 40, //Банк жагсаалт
        'aimag_city' => 501, //Аймаг/Нийслэл
        'sum_district' => 502, //Сум/Дүүрэг
        'bag_khoroo' => 503, //Баг/Хороо
        'mgl_erh_zuin_chadamjtai_irgen' => 770, //Монгол улсын эрх зүйн чадамжтай иргэн
        'foreign_person' => 772, //Гадаадын иргэн
        'mgl_huuliin_etgeed' => 2003, //Монгол улсын хуулийн этгээд
        'gadaad_horongo_oruulalttai_huuliin_etgeed' => 2007, //Гадаадын хөрөнгө оруулалттай хуулийн этгээд

        'season' => 58, //Улирал
        'winter' => 59, 
        'spring' => 60, 
        'summer' => 61, 
        'autumn' => 62, 
        'summer_autumn' => 63, 
        'winter_spring' => 63, 

        'rancher_household' => 43, //Малчин өрх
        'method_biological_crop_of_pasture' => 105, //Бэлчээрийн биологийн ургац тодорхойлох арга

        'horse' => 53,
        'cattle' => 54,
        'camel' => 55,
        'sheep' => 56,
        'goat' => 57,

        'layer_data_cube' => 149, //Хиймэл дагуул/DATA CUBE/
    ],

    'layer_type' => [
        'rancher_household_layer_type' => 145, //Малчин өрх
        'other_layers' => 8, //Бусад давхаргууд
    ],

    'layer_code_classify' => [
        'rancher_household_location' => 459, //Малчин өрхийн байршил
    ],
];
