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