<?php
require 'bootstrap.php'; requirePost();
$data = studentData(); $errors = validateStudent($data);
if (!$errors) {
    try { $repo->create($data); flash('Student created successfully.'); redirect('index.php'); }
    catch (PDOException $ex) { $errors[] = safeError($ex); }
}
http_response_code(422); pageStart('Register Student'); backLink(); studentForm('store.php',$data,$errors); pageEnd();
