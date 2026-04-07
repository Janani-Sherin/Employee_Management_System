<?php
include("includes/header.php");

// Database connection
include("db.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender =$_POST['gender'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $joining_date = $_POST['joining_date'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO employees (name, email, phone, gender, designation, department, joining_date,salary)
            VALUES ('$name', '$email', '$phone', '$gender', '$designation', '$department', '$joining_date', 'salary')";

    if($conn->query($sql) === TRUE) {
        $msg = "Employee Added Successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-6">
            <div class="card shadow">

                <div class="card-header bg-dark text-white text-center">
                    <h4>Add Employee</h4>
                </div>

                <div class="card-body">

                    <?php if($msg != "") { ?>
                        <div class="alert alert-info"><?php echo $msg; ?></div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Designation</label>
                            <input type="text" name="designation" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Department</label>
                            <input type="text" name="department" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Joining Date</label>
                            <input type="date" name="joining_date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Salary</label>
                            <input type="number" name="salary" class="form-control" required>
                        </div>

                        <button type="submit" name="submit" class="btn btn-success w-100">
                            Add Employee
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>