<?php
$file = __DIR__ . '/../../application/views/_install.php';
$script = "<script id='aioa-adawidget' src='https://www.skynettechnologies.com/accessibility/js/all-in-one-accessibility-js-widget-minify.js?colorcode=&token=&position=' async='true'></script>" . PHP_EOL;
$content = file_get_contents($file);
if ($content === false) {
    die("Error reading the file: $file");
}
if (strpos($content, $script) === false) {
    if (strpos($content, '</head>') !== false) {
        $content = str_replace('</head>', $script . '</head>', $content);
    } else {
        $content .= PHP_EOL . $script;
    }
    $result = file_put_contents($file, $content);
    if ($result === false) {
        die("Error writing the file: $file");
    } else {
        echo "Script successfully uploaded";
    }
} else {
    echo "Script already exists";
}
