<?php

    
return array(

	/*
	|--------------------------------------------------------------------------
	| Validation Language Lines
	|--------------------------------------------------------------------------
	|
	| The following language lines contain the default error messages used by
	| the validator class. Some of these rules have multiple versions such
	| as the size rules. Feel free to tweak each of these messages here.
	|
	*/

	"accepted"             => "Turite sutikti su sąlygomis",
	"active_url"           => "The :attribute is not a valid URL.",
	"after"                => "The :attribute must be a date after :date.",
	"alpha"                => "The :attribute may only contain letters.",
	"alpha_dash"           => "The :attribute may only contain letters, numbers, and dashes.",
	"alpha_num"            => "Laukas \":attribute\" gali būti tik raidės ir skaičiai.",
	"array"                => "The :attribute must be an array.",
	"before"               => "The :attribute must be a date before :date.",
	"between"              => array(
		"numeric" => "The :attribute must be between :min and :max.",
		"file"    => "The :attribute must be between :min and :max kilobytes.",
		"string"  => "The :attribute must be between :min and :max characters.",
		"array"   => "The :attribute must have between :min and :max items.",
	),
	"confirmed"            => "The :attribute confirmation does not match.",
	"date"                 => "Laukas \":attribute\" turi datos formatu.",
	"date_format"          => "Laukas \":attribute\" turi formatu :format.",
	"different"            => "The :attribute and :other must be different.",
	"digits"               => "The :attribute must be :digits digits.",
	"digits_between"       => "The :attribute must be between :min and :max digits.",
	"email"                => "\":attribute\" turi būti tinkamas el. paštas.",
	"exists"               => "Toks \":attribute\" mūsų sistemoje neegzistuoja.",
	"image"                => "The :attribute must be an image.",
	"in"                   => "The selected :attribute is invalid.",
	"integer"              => "The :attribute must be an integer.",
	"ip"                   => "The :attribute must be a valid IP address.",
	"max"                  => array(
		"numeric" => "The :attribute may not be greater than :max.",
		"file"    => "The :attribute may not be greater than :max kilobytes.",
		"string"  => "The :attribute may not be greater than :max characters.",
		"array"   => "The :attribute may not have more than :max items.",
	),
	"mimes"                => "Lauko \":attribute\" formatas turi būti: :values.",
	"min"                  => array(
		"numeric" => "Laukas \":attribute\" turi būti bent :min.",
		"file"    => "The :attribute must be at least :min kilobytes.",
		"string"  => "The :attribute must be at least :min characters.",
		"array"   => "The :attribute must have at least :min items.",
	),
	"not_in"               => "The selected :attribute is invalid.",
	"numeric"              => "Laukas \":attribute\" turi būti skaičius.",
	"regex"                => "Netinkamas lauko :attribute formatas.",
	"required"             => "Laukas \":attribute\" yra privalomas.",
	"required_if"          => "Laukas \":attribute\" yra privalomas.",
    "required_unless"      => "Laukas \":attribute\" yra privalomas.",
	"required_with"        => "The :attribute field is required when :values is present.",
	"required_with_all"    => "The :attribute field is required when :values is present.",
	"required_without"     => "The :attribute field is required when :values is not present.",
	"required_without_all" => "The :attribute field is required when none of :values are present.",
	"same"                 => "Laukai \":attribute\" ir \":other\" turi sutapti.",
	"size"                 => array(
		"numeric" => "The :attribute must be :size.",
		"file"    => "The :attribute must be :size kilobytes.",
		"string"  => ":attribute lauko reikšmę privalo sudaryti :size simbolių.",
		"array"   => "The :attribute must contain :size items.",
	),
	"unique"               => "Toks \":attribute\" jau yra.",
	"url"                  => "The :attribute format is invalid.",

	/*
	|--------------------------------------------------------------------------
	| Custom Validation Language Lines
	|--------------------------------------------------------------------------
	|
	| Here you may specify custom validation messages for attributes using the
	| convention "attribute.rule" to name the lines. This makes it quick to
	| specify a specific custom language line for a given attribute rule.
	|
	*/

	'custom' => array(
		'attribute-name' => array(
			'rule-name' => 'custom-message',
		),
	),

	/*
	|--------------------------------------------------------------------------
	| Custom Validation Attributes
	|--------------------------------------------------------------------------
	|
	| The following language lines are used to swap attribute place-holders
	| with something more reader friendly such as E-Mail Address instead
	| of "email". This simply helps us make messages a little cleaner.
	|
	*/

	'attributes' => array(
		'title' => 'Pavadinimas',
		'code' => 'Kodas',
		'username' => 'Vartotojo Vardas',
		'email' => 'El. paštas',
		'password' => 'Slaptažodis',
		'password2' => 'Pakartoti Slaptažodį',
		'client' => 'Klientas',
        'name' => 'Vardas',
        'body' => 'Žinutė',
        'phone' => 'Telefonas',
        'service_qty' => 'Kiekis',
        'company_code' => 'Įmonės Kodas',
        'price' => 'Kaina',
        'discount_card' => 'Kortelės nr.',
        'city' => 'Miestas',
        'city2' => 'Miestas', 
        'surname' => 'Pavardė',
        'slug' => 'Nuoroda',
		'delivery' => 'Pristatymas',
		'payment' => 'Apmokėjimas',
        'template_name' => 'Šablono pavadinimas',
        'photo' => 'Nuotrauka',
        'adress' => 'Adresas',
        'file' => 'Failas',
		'keyword' => 'Raktažodis',
		'affl' => 'Partneris',
		'total' => 'Suma',
		'players' => 'Žaidėjų skaičius'
	),

);
