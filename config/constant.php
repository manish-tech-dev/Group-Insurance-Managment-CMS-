<?php 
return [

    'industry_type' => [
        'it/bpo',
        'manufacturing',
        'consultancy service',
        'bfsi',
        'staff solution',
        'others'
    ],

    'employee_type' => [
        'grey',
        'blue',
        'white'
    ],

    'policy_type' => [
        "selfOnly" => "Self Only",
        "selfSpouse" => "Self & Spouce",
        "selfSpouseTwoChild" => "Self, Spouce & Two Child",
        "selfSpouseTwoChildParents" => "Self, Spouce, Two Child and Parents",
        "selfSpouseTwoChildParentsInLaw" => "Self, Spouce, Two Child and Parents in Law"
    ],

    'allow_relationship_with_employee' => [
        "selfOnly" => ['self'],
        "selfSpouse" => ['self','husband', 'wife'],
        "selfSpouseTwoChild" => ['self','husband', 'wife', 'child'],
        "selfSpouseTwoChildParents" => ['self','husband', 'wife', 'child', 'father', 'mother'],
        "selfSpouseTwoChildParentsInLaw" => ['self','husband', 'wife', 'child', 'father-in-law', 'mother-in-law']
    ],

    'allow_max_employee_members' => [
        "selfOnly" => "1",
        "selfSpouse" => "2",
        "selfSpouseTwoChild" => "4",
        "selfSpouseTwoChildParents" => "6",
        "selfSpouseTwoChildParentsInLaw" => "6"
    ],
    'gender_type' => [
        'M' => 'Male',
        'F' => 'Female',
        'O' => 'Other'
    ],
    
    'relationship_type' => [
        'husband' => 'Husband',
        'wife' => 'Wife',
        'child' => 'Child',
        'father' => 'Father',
        'mother' => 'Mother',
        'father-in-law' => 'Father in Law',
        'mother-in-law' => 'Mother in Law'
    ],

    //SMS Config
    'sms_api_credentials' => [
        'api_url' => 'https://smstrans.glotechservices.in/GatewayAPI/rest?',
        'username' => 'heute',
        'password' => 'AAAbc123@',
        'message' => '{{otp}} is OTP password from HEUTE AND MORGEN.'
    ],

    'children_age_limit' => 25, 
];