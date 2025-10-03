<?php

if(isset($_POST["submit"])){

   $user=$_POST["username"];
   $pass=$_POST["clgname"];
   $clgname=$_POST["address"];
   $num=$_POST["number"];
   $pin=$_POST["pin"];

   if(empty($_POST["username"])||empty($_POST["clgname"])||empty($_POST["address"])||empty($_POST["number"])||empty($_POST["pin"])){
    echo "Please fill all the points!";
   }

  else if(empty($_POST["class"])){
    echo "Please Select Your Class";
   }
  else if(empty($_POST["city"])){
     echo "Please Select Your City!";
   }
  if(isset($_POST["subjects"])){
    $sub=$_POST["subjects"];
    if(count($sub)!=5){
     echo "Please Choose Only 5 Subjects!";
    }
    else{
    echo "Hello {$user} your form have been submitted <br>";
    echo "Thank You For Registration!";
    echo "Your Form Have Been Succesfully Submitted!!!";
   }
}   
} 