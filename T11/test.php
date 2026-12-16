<?php
require_once 'fonctions.php';

$articles = get_derniers_articles();
$categories = get_categories();

echo "Articles trouves : " . count($articles) . "\n";
echo "Categories trouvees : " . count($categories) . "\n";