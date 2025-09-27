<?php
/**
 * 
 * Book class e 
 *  //book er name and writer create korte parben
 *  //k boi borrow korche 
 *  //k boi return korche 
 *  // boi er information
 * 
 * */ 
class Library {
    
    public $books = [];
    public $members =[];

    // book add korar method
    public function addBook(Book $book){
       $this->books[] = $book;
       return "{$book->title} added to library.";
    }

    //member add korar method 
    public function addMember(Member $member){
           $this->members[] = $member;
           return "{$member->name} registered as library member.";
    }

    // ki ki boi ache tar method
    public function showBooks(){
        $list = "Books in Library:<br>";
        foreach($this->books as $book){
            $list .= "- {$book->getInfo()}<br>";
        }
        return $list;
    }

     // সব মেম্বার দেখানো
    public function showMembers(){
        $list = "Library Members:<br>";
        foreach($this->members as $member){
            $list .= "- {$member->name}<br>";
        }
        return $list;
    }
}

?>