<?php 
    //1- database connection
    $con = mysqli_connect("localhost:3306", "root", "", "bookstore"); 
    //2- create XML tree 
    $xml = new DOMDocument("1.0", "UTF-8"); 
    $root = $xml->createElement("Bookstore"); 
    $xml ->appendChild($root); 
    //$book = $xml ->createElement("book"); 
    //$root->appendChild($book); 
    $isbn = $_GET['isbn'];  
    if($con)
    {
      //
      if($isbn == "ALL")
        $sql = "SELECT * FROM books";
      else
      {
          $s = $_GET['isbn']; 
          $sql = "SELECT * FROM books WHERE ISBN = '$s'";  
      }
      $q = mysqli_query($con, $sql);
      
      while($row = mysqli_fetch_array($q, MYSQLI_ASSOC))
      {
          
      $book = $xml ->createElement("book"); 
      //book childs
      $ISBN = $xml ->createElement("ISBN", $row['ISBN']); 
      $Title = $xml ->createElement("Title", $row['Title']);
      $EditionNo = $xml ->createElement("EditionNo", $row['EditionNo']);
      $copyright = $xml ->createElement("CopyRight", $row['CopyRight']);

      $book ->appendChild($ISBN); 
      $book ->appendChild($Title); 
      $book ->appendChild($EditionNo); 
      $book ->appendChild($copyright); 
      
      
      $root->appendChild($book);  
       
      }
    }
    $xml->formatOutput = true; 
    echo ($xml->saveXML());
  ?>