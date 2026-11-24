<?php

// Loaded by config/services.yaml as env(PHP_FILE) and stored in the php_file
// parameter via '%env(require:PHP_FILE)%'. 

// Read in src/Controller/ConfigurationController.php as the env(require:FOO) demo
// ($this->getParameter('php_file')).

return [
    'type'           => 'service_account',
    'project_id'     => $_ENV['GOOGLE_PROJECT_ID'] ?? 'my-project-id',
    'private_key_id' => $_ENV['GOOGLE_PRIVATE_KEY_ID'] ?? 'key-id',
    'private_key'    => str_replace('\n', "\n", $_ENV['GOOGLE_PRIVATE_KEY'] ?? ''),
    'client_email'   => $_ENV['GOOGLE_CLIENT_EMAIL'] ?? 'service-account@project.iam.gserviceaccount.com',
];
