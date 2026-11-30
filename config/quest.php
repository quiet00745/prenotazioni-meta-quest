<?php

/**
 * Impostazioni di Quest.
 */
return [
    // Solo gli account Google di questo dominio possono chiedere l'accesso.
    'school_domain' => env('QUEST_SCHOOL_DOMAIN', 'donboscosandona.it'),

    // Email che entrano subito come admin (il prof): qualcuno deve pur poter accettare le prime richieste.
    // Nel .env: QUEST_ADMIN_EMAILS=prof1@donboscosandona.it,prof2@donboscosandona.it
    'admin_emails' => array_filter(array_map(
        fn ($email) => mb_strtolower(trim($email)),
        explode(',', (string) env('QUEST_ADMIN_EMAILS', ''))
    )),
];
