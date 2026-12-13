<?php
require_once __DIR__.'/functions.php';
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/src/StudentRepository.php';
set_exception_handler(function(Throwable $ex): void {
    error_log('Student CRUD operation failed.'); http_response_code(500);
    exit('An unexpected error occurred. Please try again.');
});
$repo = new StudentRepository(database());
function findOrFail(StudentRepository $repo, int $id): array {
    $student = $repo->find($id);
    if (!$student) { http_response_code(404); exit('Student not found.'); }
    return $student;
}
function backLink(): void { echo '<nav><a href="index.php">Back to student list</a></nav>'; }
