<?php
function linkCSS($cssPath)
{
    $url = BASEURL . "/" . $cssPath;
    echo '<link rel="stylesheet" href="' . $url . '" type="text/css">';
}

function linkJS($jsPath)
{
    $url = BASEURL . "/" . $jsPath;
    echo '<script src="' . $url . '"></script>';
}

function image($image)
{
    echo BASEURL . "/assets/images/" . $image;
}

function url($path)
{
    echo BASEURL . $path;
}
