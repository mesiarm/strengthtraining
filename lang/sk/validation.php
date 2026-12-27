<?php

return [
    'required' => 'Pole :attribute je povinné.',
    'string' => 'Pole :attribute musí byť text.',
    'integer' => 'Pole :attribute musí byť celé číslo.',
    'email' => 'Pole :attribute musí byť platný e-mail.',
    'lowercase' => 'Pole :attribute musí byť malými písmenami.',
    'unique' => 'Tento :attribute sa už používa.',
    'exists' => 'Vybraná hodnota poľa :attribute je neplatná.',
    'in' => 'Vybraná hodnota poľa :attribute je neplatná.',
    'date_format' => 'Pole :attribute nemá platný dátum.',
    'confirmed' => 'Potvrdenie poľa :attribute sa nezhoduje.',
    'current_password' => 'Heslo nie je správne.',
    'min' => [
        'numeric' => 'Pole :attribute musí byť aspoň :min.',
        'string' => 'Pole :attribute musí mať aspoň :min znakov.',
    ],
    'max' => [
        'array' => 'Pole :attribute môže mať najviac :max položiek.',
        'numeric' => 'Pole :attribute môže byť najviac :max.',
        'string' => 'Pole :attribute môže mať najviac :max znakov.',
    ],
    'attributes' => [
        'name' => 'meno',
        'email' => 'e-mail',
        'password' => 'heslo',
        'current_password' => 'súčasné heslo',
        'type' => 'typ',
        'date' => 'dátum',
    ],
];
