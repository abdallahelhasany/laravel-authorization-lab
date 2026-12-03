<?php

return [

    /*
    | Sensitive actions restricted to business hours.
    */
    'business_hours_actions' => ['delete', 'publish'],
    'business_hours_start' => 8,
    'business_hours_end' => 20,

    /*
    | Documents at or above this sensitivity require a trusted IP.
    */
    'network_sensitivity_threshold' => 4,
    'trusted_ips' => ['127.0.0.1', '::1', '10.0.0.8'],

    /*
    | Actions blocked while an admin impersonates a user.
    */
    'impersonation_blocked_actions' => ['delete', 'publish'],

    /*
    | Deleting a document at or above this sensitivity requires a fresh
    | password step-up, valid for this many minutes.
    */
    'step_up_sensitivity_threshold' => 3,
    'step_up_ttl_minutes' => 10,

    /*
    | Actions ownership alone grants.
    */
    'owner_actions' => ['view', 'update'],

];
