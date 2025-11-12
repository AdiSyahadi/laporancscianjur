<?php

$targetFolder = __DIR__.'/../Laravel4/storage/app/app/public';
$linkFolder = __DIR__.'/storage';
symlink($targetFolder,$linkFolder);

echo 'Symlink process successfully complated';