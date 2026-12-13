<?php
require 'bootstrap.php';
$s = findOrFail($repo,idFrom(INPUT_GET));
pageStart('Student Details'); backLink();
foreach (['id'=>'ID','name'=>'Name','email'=>'Email','phone'=>'Phone','department'=>'Department','created_at'=>'Created','updated_at'=>'Updated'] as $key=>$label) {
    echo '<p><strong>'.e($label).':</strong> '.e($s[$key] ?? 'Not provided').'</p>';
}
echo '<a class="btn" href="edit.php?id='.(int)$s['id'].'">Edit student</a>'; pageEnd();
