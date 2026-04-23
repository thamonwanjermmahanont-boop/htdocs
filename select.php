<?php
$host = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "is222";

$connect = mysqli_connect($host,$dbuser,$dbpass,$dbname,'3306');
if($connect){
	echo "Connect Success";
}else{
	echo "Connect Failed";
}
echo "<br><br>";

$sql = "SELECT stdID, stdfirstname, stdlastname, email, term, company, address, province, startdate, enddate, contact FROM t_internships"; // Your SQL query
$result = $connect->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID:".$row["stdID"]. " -name:". $row["stdfirstname"].  " -lastname:". $row["stdlastname"]. "-email: " . $row["email"] . "-term:" .$row["term"]. "-company:" . $row["company"] . "-address:" . $row["address"] . "-province:" . $row["province"] . "-startdate:" . $row["startdate"] . "-enddate:" . $row["enddate"] ."-contact:" . $row["contact"] .  "<br>";
    }
} else {
    echo "0 results";
}

$connect->close();
?>
