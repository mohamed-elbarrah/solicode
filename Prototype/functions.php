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

function count_categories($projects)
{
    $categories = [];

    foreach ($projects as $project) {
        $categories[$project['category']] = true;
    }

    return count($categories);
}

function count_projects_by_category($projects)
{
    $categoryCounts = [];

    foreach ($projects as $project) {
        $category = $project['category'];

        if (!isset($categoryCounts[$category])) {
            $categoryCounts[$category] = 0;
        }

        $categoryCounts[$category]++;
    }

    return $categoryCounts;
}
