<?php 
$name="anand";
$age=25;
$skills=["java","react","sql"];
echo "en name".$name;
echo "<br>";
echo $age;
echo "<br>";
echo $skills[0];
//
$user=[
    "name"=>"anand" ,
    "city"=>"tirunelveli",
    "company"=>"mintox",
    "role"=> "software developer"
];
echo $user["name"];
echo "<br>";
echo $user["city"];
echo "<br>";
echo $user["company"];
echo "<br>";
echo $user["role"];
echo "<br>";
//
$movies=["lovebite","doomsday","marvel"];
foreach($movies as $flims){
    echo $flims."<br>";
};
//functions
function Number($a,$b){
    if($a>$b){
        return $a;
    }
    else{
        return $b;
    }
};
echo "largest number". Number(5,6);
echo "<br>";
echo "largest Number" . Number(6,9);
echo "<br>";
//condition
$mark=50;
if($mark<35){
    echo "fail";
}
else{
    echo "pass";
};
//oops concept
class Movie {
    public $title;
   public $year;
     public  function moviedetails(){
        return " movie name ".$this->title . " year ".$this->year;
      }
};
$movie= new Movie();
$movies2=new Movie();
$movies2->title="lovebite ";
$movies2->year="2026";

$movie->title="doomsday";
$movie-> year="2026";
echo $movie-> moviedetails();
echo "<br>";
echo $movies2->moviedetails();
//
?>
<form method="post" action="">
    <input type="text" name="username" />
    <button type="submit" >click</button>
</form>
<?php
if(isset($_POST["username"])){
$details=$_POST["username"];
echo "your details: ".$details;
}


$moviess=[
"tittle1"=>"doomsday1",
"tittle2"=>"averngers",
"tittle"=> "civil war",
"tittle"=>"hulk"

];
echo json_encode($moviess);
echo "<br>";

//
$name=" anand prasad ";
echo trim($name);
echo "<br>";
echo strtoupper($name);
 echo strlen($name);
 echo "<br>";
 echo str_replace("anand","arun",$name);
 echo "<br>";
 echo date("d-m-Y");
 echo "<br>";
 echo date("d-m-Y", strtotime("+7days"));
 
 //json
 $student=[
    "name"=>"Anand",
    "ahe"=>"25",
    "course"=>"PHP"

 ];
 $jsonencode=json_encode($student);
 $json_decode=json_decode($jsonencode,true);
 echo $json_decode["name"] ;
 echo "<br>";
 echo $json_decode["course"];







?>
//get_and post
<form method="post">
    <input type="text" name="username"/>
    <br/>
    <input type="text" name="age"/>
    <br/>
    <button type="submit">Submit</button>;

</form>
<?php 
$postname=$_POST["username"];
$postage=$_POST["age"];
echo "<br>";
echo $postage;
echo "<br>";
echo $postname;
?>
//form registration
<form method="post">
    <input type="text" name="user_name1"/>
    <input type="email" name="user_mail1"/>
    <button type="submit">submit</button>
</form>
<?php

$username1=$_POST["user_name1"];

$email=$_POST["user_mail1"];

if($_SERVER["REQUEST_METHOD"]=="POST")

    {
    if(empty($username1)){
        echo "enter the username";
    }

    else

    {
        echo "vanalkam".$username1;
    }

    if(filter_var($email,FILTER_VALIDATE_EMAIL))

    {
        echo "valid mail";
        
    }

    else{


        echo "invalid mail";



        }

}
session_start();
echo "welcome".$_SESSION["name"];

 
?>
