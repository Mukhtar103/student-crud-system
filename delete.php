<?php
require 'bootstrap.php'; requirePost();
$id = idFrom(INPUT_POST);
try { if (!$repo->delete($id)) { http_response_code(404); exit('Student not found.'); } flash('Student deleted successfully.'); }
catch (PDOException $ex) { flash(safeError($ex)); }
redirect('index.php');
