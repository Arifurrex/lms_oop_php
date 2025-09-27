<?php

require_once "Book.php";
require_once "Member.php";
require_once "Library.php";

$library = new Library();
$book1 =new Book('bongo','jasim uddin');
$book2 =new Book('josna rat','hymayon ahmen');

echo $library->addBook($book1);
echo $library->addBook($book2);

echo $library->showBooks();

?>