<?php
/**
 * why need abstract class
 * 
 * 
 * 
 *  abstract class এ abstract method থাকে, যেটার কোনো body থাকে না।
 *  child class abstract method টাকে implement করতে বাধ্য।
 *  abstract class এর ভিতরে property আর normal method ও থাকতে পারে।
 * 
 * 
 * 
 * ❓ তাহলে কেন abstract class দরকার? কবে লাগবে?
 * 
 * 
 * 🔹 1. একটা common design/set বানানোর জন্য
 * 
 * ধরো তুমি একটা সিস্টেম বানাচ্ছো যেখানে অনেক ধরণের Animal থাকবে – Bird, Fish, Dog ইত্যাদি।
 * 
 * সব Animal-এর common behavior আছে যেমন eat() আর sleep().
 * কিন্তু fly() শুধু Bird-এর থাকবে, swim() শুধু Fish-এর থাকবে।
 * 
 * এখন তুমি যদি চাও সব Animal-কে নিয়ে কাজ করলেও যেনো basic behavior (eat(), sleep()) compulsory থাকে — তখন abstract class ব্যবহার করবে।
 * 
 * 
 * 
 * 🔹 2. Contract enforce করা
 * abstract class আসলে একটা চুক্তি (contract) enforce করে।
 * মানে তুমি বলছো: "যে কেউ আমাকে extend করবে, তাকে অবশ্যই এই method গুলো implement করতে হবে।"
 * 
 * 
 * ✅ সহজ ভাষায়
 * abstract class মানে হলো – আধা বানানো class।
 * কিছু অংশ তৈরি থাকবে (property + method), আর কিছু অংশ child class কে বানাতে হবে (abstract method implement করে)।
 */
abstract class Member{

    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }
    abstract public function borrowBook(Book $book); // Book class inject korlam
    abstract public function returnBook(Book $book); // Book class inject korlam

}

?>