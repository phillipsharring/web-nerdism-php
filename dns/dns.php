<?php
$host = $argv[1] ?? 'example.com';

echo "gethostbyname: ", gethostbyname($host), "\n\n";

echo "A records:\n";
foreach (dns_get_record($host, DNS_A) as $record) {
    echo "  {$record['ip']}  (ttl {$record['ttl']})\n";
}

echo "\nMX records:\n";
foreach (dns_get_record($host, DNS_MX) as $record) {
    $target = $record['target'] === '' ? '(empty)' : $record['target'];
    echo "  pri {$record['pri']}  $target  (ttl {$record['ttl']})\n";
}
