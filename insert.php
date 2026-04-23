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

$sql = "INSERT INTO t_internships (stdID, stdfirstname, stdlastname, email, term, company, address, province, startdate, enddate, contact)
VALUES ('6510101022', 'Kanya', 'Meesuk', 'kanya.mee@gmail.com', '1/2567', 'PTT', '478 Sukhumvit Rd', 'Bangkok', '2024-06-01', '2024-08-31', 'Mr.Mali 0887531297')";

if ($connect->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $connect->error;
}

$connect->close();
?>