import { runLocalCLI, siteOptions } from './runtime.mjs';

// Stop the persistent preview before opening the same database for maintenance.
const server = await runLocalCLI(await siteOptions(9402, true));
try {
  const response = await server.playground.run({ code: `<?php
    require '/wordpress/wp-load.php';
    $services = kvm_migrate_services();
    if (is_wp_error($services)) throw new Exception($services->get_error_message());
    $content = function_exists('kvm_migrate_client_content') ? kvm_migrate_client_content() : [];
    if (is_wp_error($content)) throw new Exception($content->get_error_message());
    $directory = kvm_migrate_directory();
    if (is_wp_error($directory)) throw new Exception($directory->get_error_message());
    echo wp_json_encode(['services' => $services, 'content' => $content, 'directory' => $directory]);
  ` });
  console.log(response.text);
} finally {
  await server[Symbol.asyncDispose]();
}
