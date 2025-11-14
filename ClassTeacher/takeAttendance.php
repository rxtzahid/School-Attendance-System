<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../Includes/dbcon.php';
include '../Includes/session.php';

$statusMsg = "";

// ✅ Get class info for the logged-in teacher
$query = "
SELECT 
    tblclass.Id AS classId, 
    tblclass.className, 
    tblclassarms.Id AS classArmId, 
    tblclassarms.classArmName
FROM tblclassteacher
INNER JOIN tblclass ON tblclass.Id = tblclassteacher.classId
INNER JOIN tblclassarms ON tblclassarms.Id = tblclassteacher.classArmId
WHERE tblclassteacher.Id = '{$_SESSION['userId']}'
";

$rs = $conn->query($query);

if (!$rs || $rs->num_rows == 0) {
    die("<div style='color:red; font-weight:bold; margin:30px;'>❌ No class found for this teacher. Please assign classId and classArmId in <b>tblclassteacher</b> table for this user.</div>");
}

$rrw = $rs->fetch_assoc();

// ✅ Set session variables for class
$_SESSION['classId'] = $rrw['classId'];
$_SESSION['classArmId'] = $rrw['classArmId'];

// ✅ Get active session term
$querey = mysqli_query($conn, "SELECT * FROM tblsessionterm WHERE isActive ='1'");
$rwws = mysqli_fetch_array($querey);
$sessionTermId = $rwws['Id'] ?? 0;

$dateTaken = date("Y-m-d");

// ✅ Insert attendance record for today if not already inserted
$qurty = mysqli_query($conn, "
SELECT * FROM tblattendance 
WHERE classId = '{$_SESSION['classId']}' 
AND classArmId = '{$_SESSION['classArmId']}' 
AND dateTimeTaken = '$dateTaken'
");

$count = mysqli_num_rows($qurty);

if ($count == 0) {
    $qus = mysqli_query($conn, "
    SELECT * FROM tblstudents  
    WHERE classId = '{$_SESSION['classId']}' 
    AND classArmId = '{$_SESSION['classArmId']}'
    ");

    while ($ros = mysqli_fetch_assoc($qus)) {
        mysqli_query($conn, "
        INSERT INTO tblattendance (admissionNo, classId, classArmId, sessionTermId, status, dateTimeTaken) 
        VALUES ('{$ros['admissionNumber']}', '{$_SESSION['classId']}', '{$_SESSION['classArmId']}', '$sessionTermId', '0', '$dateTaken')
        ");
    }
}

// ✅ When teacher submits attendance
if (isset($_POST['save'])) {
    $admissionNo = $_POST['admissionNo'];
    $check = $_POST['check'] ?? [];

    // Check if attendance already taken today
    $checkQuery = mysqli_query($conn, "
    SELECT * FROM tblattendance 
    WHERE classId = '{$_SESSION['classId']}' 
    AND classArmId = '{$_SESSION['classArmId']}' 
    AND dateTimeTaken = '$dateTaken' 
    AND status = '1'
    ");
    $already = mysqli_num_rows($checkQuery);

    if ($already > 0) {
        $statusMsg = "<div class='alert alert-danger'>⚠️ Attendance already taken for today!</div>";
    } else {
        foreach ($check as $adm) {
            $adm = mysqli_real_escape_string($conn, $adm);
            mysqli_query($conn, "
            UPDATE tblattendance 
            SET status='1' 
            WHERE admissionNo='$adm' 
            AND classId='{$_SESSION['classId']}' 
            AND classArmId='{$_SESSION['classArmId']}' 
            AND dateTimeTaken='$dateTaken'
            ");
        }

        $statusMsg = "<div class='alert alert-success'>✅ Attendance Taken Successfully!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Take Attendance</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    <!-- Sidebar -->
    <?php include "Includes/sidebar.php"; ?>
    <!-- Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        <?php include "Includes/topbar.php"; ?>
        <!-- Topbar -->

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
              Take Attendance (Today's Date: <?php echo date("d-m-Y"); ?>)
            </h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Attendance</li>
            </ol>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <form method="post">
                <div class="card mb-4">
                  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                      Students in (<?php echo $rrw['className'].' - '.$rrw['classArmName']; ?>)
                    </h6>
                    <h6 class="m-0 font-weight-bold text-danger">
                      Note: <i>Click checkbox beside each student to mark present.</i>
                    </h6>
                  </div>

                  <div class="table-responsive p-3">
                    <?php echo $statusMsg; ?>
                    <table class="table table-bordered table-hover">
                      <thead class="thead-light">
                        <tr>
                          <th>#</th>
                          <th>First Name</th>
                          <th>Last Name</th>
                          <th>Other Name</th>
                          <th>Admission No</th>
                          <th>Class</th>
                          <th>Arm</th>
                          <th>Present</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $query = "
                        SELECT tblstudents.firstName, tblstudents.lastName, tblstudents.otherName, 
                               tblstudents.admissionNumber, tblclass.className, tblclassarms.classArmName
                        FROM tblstudents
                        INNER JOIN tblclass ON tblclass.Id = tblstudents.classId
                        INNER JOIN tblclassarms ON tblclassarms.Id = tblstudents.classArmId
                        WHERE tblstudents.classId = '{$_SESSION['classId']}' 
                        AND tblstudents.classArmId = '{$_SESSION['classArmId']}'
                        ORDER BY tblstudents.firstName ASC
                        ";
                        $rs = $conn->query($query);
                        $sn = 1;
                        if ($rs->num_rows > 0) {
                            while ($row = $rs->fetch_assoc()) {
                                echo "
                                <tr>
                                  <td>{$sn}</td>
                                  <td>{$row['firstName']}</td>
                                  <td>{$row['lastName']}</td>
                                  <td>{$row['otherName']}</td>
                                  <td>{$row['admissionNumber']}</td>
                                  <td>{$row['className']}</td>
                                  <td>{$row['classArmName']}</td>
                                  <td><input type='checkbox' name='check[]' value='{$row['admissionNumber']}'></td>
                                </tr>
                                <input type='hidden' name='admissionNo[]' value='{$row['admissionNumber']}'>
                                ";
                                $sn++;
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-danger'>No student found!</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                    <br>
                    <button type="submit" name="save" class="btn btn-primary">Save Attendance</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
      <?php include "Includes/footer.php"; ?>
    </div>
  </div>

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
</body>
</html>
