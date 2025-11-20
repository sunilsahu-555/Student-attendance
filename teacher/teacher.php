<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "ams";

$con = mysqli_connect($server,$user,$pass,$db);

if (!$con) {
    echo "Database Not Connected.";
}

session_start();
if(!isset($_SESSION['id'])) {
    echo "<script>alert('You are not logged-in');window.location.href = '../login.html';</script>";
} else {
    $sname = $_SESSION['name'];
}

$d = isset($_POST['date'])?$_POST['date']:date("Y-m-d");
$date = (int)date('d',strtotime($d));
$month = (int)date('m',strtotime($d));
if($month != (int)date("m")) {
    echo "<script>alert('Can not take attendance out of month.');window.location.href='./teacher.php'</script>";
}
if($date > (int)date("d")) {
    echo "<script>alert('Future Date');window.location.href='./teacher.php'</script>";
}

$year = isset($_POST['year'])?$_POST['year']:'';
$que = "SELECT * FROM `students_list` INNER JOIN `date` ON `date`.`Roll_no` = `students_list`.`Roll_no` WHERE `students_list`.`Year` = '$year'";
$res = mysqli_query($con,$que);
$num = mysqli_num_rows($res);
$roll = array();
$name = array();

for($n=0;$n<$num;$n++) {
    $row = mysqli_fetch_array($res);
    $roll[$n] = $row['Roll_no'];
    $name[$n] = $row['Name'];
}
if((int)date('d') == 1) {
    for($a=1;$a<=31;$a+=1) {
        $q = "UPDATE `date` SET `$a`='0'";
        $e = mysqli_query($con,$q);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" type="text/css" href="teacher.css">
    <link rel="icon" href="../img/logo.jpg">
</head>
<body>
<div class="top">
    <span class="welcome-text">
        Welcome <?php echo $sname ?>
    </span>
        <a href="../logout.php">Log-out</a>
    </div>
    <form method="post">
        <label>Select Date : </label>
        <input type="date" name="date" value="<?php echo $d ?>">
        <label>Select Year : </label>
        <select name="year" onchange="this.form.submit()">
            <option selected> Select </option>
            <option value="1" <?php if ($year == 1) echo "selected"; ?> >1st Year</option>
            <option value="2" <?php if ($year == 2) echo "selected"; ?> >2nd Year</option>
            <option value="3" <?php if ($year == 3) echo "selected"; ?> >3rd Year</option>
        </select>
    </form>

    <form method="post">
        <input type="hidden" name="y" value="<?php echo $year; ?>">
        <input type="hidden" name="dd" value="<?php echo $d; ?>">
    <?php echo "<table><tr><th>Name</th><th>Roll No</th><th>Present</th></tr>";
            for($i=0;$i<$num;$i+=1){
                echo '<tr><td>'.$roll[$i].'</td><td>'.$name[$i].'</td><td><input type="checkbox" value="1" name='.$i.'></td></tr>';
            }
            echo '</table>';
            if($d == date("Y-m-d")) {
                echo '<textarea style="display : none;" id="remark" name="remark" rows="4" placeholder="Remark"></textarea>';
            } else {
                echo '<textarea id="remark" name="remark" rows="4" placeholder="Remark" required></textarea>';
            }
        ?>
       <div class="button-container"> <button type="Submit" name="Submit">Submit</button></div>
    </form>
</body>
</html>

<?php


if(isset($_POST['Submit'])) {
    if($_POST['y'] == '') { echo "<script>alert('Select Year');window.location.href='./teacher.php';</script>"; }
    $y= $_POST['y'];
    $d = $_POST['dd'];
    $date = (int)date('d',strtotime($d));
    $month = (int)date('m',strtotime($d));
    $que = "SELECT * FROM `students_list` INNER JOIN `date` ON `date`.`Roll_no` = `students_list`.`Roll_no` WHERE `students_list`.`Year` = '$y'";
    $res = mysqli_query($con,$que);
    $num = mysqli_num_rows($res);
    for($n=0;$n<$num;$n+=1) {
        $row = mysqli_fetch_array($res);
        $rolln = $row['Roll_no'];
        $pre = isset($_POST[$n]) ? 1 : 0;
        $rem = ($_POST['remark']=="")?$row['remark']:$_POST['remark']; 
        $que = "UPDATE `date` SET `$date`='$pre',`remark`='$rem' WHERE Roll_no = '$rolln'";
        $exe = mysqli_query($con,$que);
    }
    //Regular Update
    $que = "SELECT * FROM `students_list` INNER JOIN `date` ON `date`.`Roll_no` = `students_list`.`Roll_no`";
    $res = mysqli_query($con,$que);
    $num = mysqli_num_rows($res);
    for($n=0;$n<$num;$n+=1) {
        $row = mysqli_fetch_array($res);
        $roll[$n] = $row['Roll_no'];
        $t = 0;
        for($a=1;$a<=31;$a+=1) {
            $t+=$row[$a];
        }
        $q= "UPDATE `date` SET `t`='$t' WHERE `Roll_no` = '$roll[$n]'";
        $e = mysqli_query($con,$q);
        $q= "UPDATE `students_list` SET `$month`='$t' WHERE `Roll_no` = '$roll[$n]'";
        $e = mysqli_query($con,$q);
        
    }
    echo "<script>alert('Attendence Taken Successfully');</script>";
}

?>