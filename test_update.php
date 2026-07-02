<?php
require 'public/index.php';
$m = new \App\Models\PackageModel();
$data = [
    'name' => 'Ubud - Rafting, ATV ,swing ,Alas Harum',
    'slug' => 'bali-waterfall-nature-tour',
    'category' => 'nature',
    'duration' => '1 Hari',
    'price' => '700000',
    'description' => 'Khusus bagi pencinta alam...',
];
$res = $m->update(2, $data); // ID 2 is waterfall tour
var_dump($res);
print_r($m->errors());
