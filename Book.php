<?php

class Book {
   
    public $title;
    public $author;
    public $status;

    //book er name and writer create korte parben
    public function __construct($title,$author)
    {
        $this->title=$title;
        $this->author=$author;
        $this->status='available'; // default status
    }

    //k boi borrow korche 
    public function borrow(){
        if($this->status == 'available'){
             $this->status = 'borrow';
             return $this->title . " book borrowed";
        }else{
            return $this->title . " book is already borrowed";
        } 
    }

    //k boi return korche 
    public function returnBook(){
        if($this->status == 'borrow'){
            $this->status="available";
            return $this->title .'book return and now available';
        }else{
            return $this->title . " book was not borrowed";
        }
        
    }

    // boi er information
    public function getInfo(){
        return "Book $this->title | Author $this->author | Status :$this->status";
    }

}



?>