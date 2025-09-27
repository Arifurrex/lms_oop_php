<?php

class Teacher extends Member{

    public $borrowBooks = [];
    public $limit =5;

    public function borrowBook(Book $book){
        
        if(count($this->borrowBooks) < $this->limit && $book->status === "available"){
           $this->borrowBooks[]=$book;
           return $book->borrow();
        }else{
            return "$this->name cannot borrow more than $this->limit books or book not available";
        }
    }

    public function returnBook(Book $book){
        return $book->returnBook();
    }
}

?>