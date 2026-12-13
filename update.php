<?php
require 'bootstrap.php'; requirePost();
$id = idFrom(INPUT_POST); findOrFail($repo,$id);
$data = studentData(); $errors = validateStudent($data);
if (!$errors) {
    try { $repo->update($id,$data); flash('Student updated successfully.'); redirect('index.php'); }
    catch (PDOException $ex) { $errors[] = safeError($ex); }
}
http_response_code(422); pageStart('Edit Student'); backLink(); studentForm('update.php',$data + ['id'=>$id],$errors); pageEnd();
