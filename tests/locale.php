<?php

// Run with the vendor autoloader of the OJS version under test.
if (empty($argv[1]) || !is_file($argv[1])) {
    fwrite(STDERR, "Usage: php tests/locale.php /path/to/ojs/lib/pkp/lib/vendor/autoload.php\n");
    exit(1);
}
require_once $argv[1];

foreach (array('en', 'id') as $locale) {
    $path = dirname(__DIR__) . '/locale/' . $locale . '/locale.po';
    $source = file_get_contents($path);
    preg_match_all('/^msgid "(plugins\.block\.sintaWidget\.[^"]+)"$/m', $source, $matches);
    $translations = (new Gettext\Loader\PoLoader())->loadFile($path);
    foreach ($matches[1] as $key) {
        $entry = $translations->find(null, $key);
        if (!$entry || $entry->getTranslation() === '') {
            throw new Exception("Missing {$locale} translation: {$key}");
        }
    }
    if (count($matches[1]) < 20) {
        throw new Exception("Unexpectedly few translations for {$locale}");
    }
    echo $locale . ': ' . count($matches[1]) . " translations OK\n";
}
