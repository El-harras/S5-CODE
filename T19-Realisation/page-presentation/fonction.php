<?php
function get_option()
{
    $fichier = __DIR__ . "/data/options.json";
    if (!file_exists($fichier))
        return [];

    $content_json = file_get_contents($fichier);
    $options = json_decode($content_json, true);

    return is_array($options) ? $options : [];

}

function get_etapes()
{
    $fichier = __DIR__ . "/data/etapes.json";
    if (!file_exists($fichier))
        return [];

    $content_json = file_get_contents($fichier);
    $etapes = json_decode($content_json, true);

    return is_array($etapes) ? $etapes : [];

}