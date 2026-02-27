<?php

return array(
    'roles' => array(
        'guest' => array(
            'type' => CAuthItem::TYPE_ROLE,
            'description' => 'Guest',
            'children' => array(),
        ),
        'user' => array(
            'type' => CAuthItem::TYPE_ROLE,
            'description' => 'Authenticated user',
            'children' => array(),
        ),
    ),
);

