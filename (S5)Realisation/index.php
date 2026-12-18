
<?php

require_once 'functions.php';

$links = get_links();
$destinations = get_destinations();
$features = get_features();
$reviews = get_reviews();

require_once 'index-template.php';

