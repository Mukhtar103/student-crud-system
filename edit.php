<?php
require 'bootstrap.php';
$s = findOrFail($repo,idFrom(INPUT_GET));
pageStart('Edit Student'); backLink(); studentForm('update.php',$s); pageEnd();
