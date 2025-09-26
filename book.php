<?php 
class Book{
    private $title;
    private $author;
    private $status;

    public function __construct($title, $author, $status){
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }

    public function display($title){
        echo "Title : {$this->title}";
    }
    public function setStatus($status){
        $status = readline('is the product available: Y/N ');
        if ($status == 'Y'){
            $this->$status = "Available";
        }else{
            $this->$status = "Not available";
        }
    }
}

$book1 = new Book ("yo", "yo", "yo");
