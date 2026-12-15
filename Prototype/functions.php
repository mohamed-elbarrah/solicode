<?php

function get_projects()
{
    $file = __DIR__ . '/data/data.json';
    $content = file_get_contents($file);



    $projects = json_decode($content, true);



    if (!is_array($projects)) {
        throw new RuntimeException('The projects data file must contain a JSON array.');
    }

    return $projects;
}
