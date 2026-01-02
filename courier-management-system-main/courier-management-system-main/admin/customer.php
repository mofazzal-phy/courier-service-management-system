<!DOCTYPE html>
<html lang="en">

<?php include 'pages/head.php'; ?>
<?php include 'pages/sidebar.php'; ?>
<?php include 'admin.php'; ?>
<?php include 'connection.php'; ?>

<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .page-heading h3 {
            color: #343a40;
            font-weight: bold;
        }

        .btn-darkblue {
            background-color: #343a40;
            color: white;
            font-weight: bold;
        }

        .btn-darkblue:hover {
            background-color: #ffc107;
            color: #343a40;
        }

        .table thead {
            background-color: #343a40;
            color: #ffffff;
        }

        .table tbody tr td {
            font-weight: bold;
        }

        .edit-form {
            display: none;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div id="app">
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
                <?php include 'navbar.php';?>
            </header>

            <div class="page-heading">
                <h3>Customer</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="col-12 col-lg-12">
                        <div class="row">
                            <table id="datatablesSimple" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>NID</th>
                                        <th>Address</th>
                                        <th>Gender</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="customerTable">
                                    <?php
                                    $getall = getAllcustomers();
                                    while ($row = mysqli_fetch_assoc($getall)) {
                                        $customer_id = $row['customer_id'];
                                    ?>
                                        <tr id="customer-<?php echo $customer_id; ?>">
                                            <td><?php echo $row['name']; ?></td>
                                            <td><?php echo $row['email']; ?></td>
                                            <td><?php echo $row['phone']; ?></td>
                                            <td><?php echo $row['nic']; ?></td>
                                            <td><?php echo $row['address']; ?></td>
                                            <td><?php echo ($row['gender'] == "1") ? "Male" : "Female"; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-darkblue me-2" onclick="editData('<?php echo $row['customer_id']; ?>', '<?php echo $row['name']; ?>', '<?php echo $row['email']; ?>', '<?php echo $row['phone']; ?>', '<?php echo $row['nic']; ?>', '<?php echo $row['address']; ?>', '<?php echo $row['gender']; ?>')">
                                                    <i class="fa-solid fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-darkblue" onclick="deleteCustomer('<?php echo $row['customer_id']; ?>')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                            <!-- Edit Form -->
                            <div class="edit-form" id="editForm">
                                <form id="updateCustomerForm">
                                    <input type="hidden" name="customer_id" id="editCustomerId">
                                    <div class="mb-3">
                                        <label for="editName" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="editName" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="editEmail" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editPhone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="editPhone" name="phone" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editNic" class="form-label">NID</label>
                                        <input type="text" class="form-control" id="editNic" name="nic" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editAddress" class="form-label">Address</label>
                                        <input type="text" class="form-control" id="editAddress" name="address" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editGender" class="form-label">Gender</label>
                                        <select class="form-control" id="editGender" name="gender" required>
                                            <option value="1">Male</option>
                                            <option value="2">Female</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-darkblue">Save changes</button>
                                </form>
                            </div>

                            <!-- PHP for handling delete -->
                            <?php
                            if (isset($_POST['delete'])) {
                                $id = $_POST['delete'];
                                $query = "DELETE FROM customer WHERE customer_id = $id";
                                if (mysqli_query($con, $query)) {
                                    echo "<script>alert('Customer deleted successfully!');</script>";
                                } else {
                                    echo "<script>alert('Failed to delete customer: " . mysqli_error($con) . "');</script>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </section>
            </div>

            <?php include 'pages/footer.php'; ?>
        </div>
    </div>
    <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        function editData(id, name, email, phone, nic, address, gender) {
            document.getElementById('editCustomerId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editNic').value = nic;
            document.getElementById('editAddress').value = address;
            document.getElementById('editGender').value = gender;

            document.getElementById('editForm').style.display = 'block';
            window.scrollTo(0, document.getElementById('editForm').offsetTop);
        }

        document.getElementById('updateCustomerForm').addEventListener('submit', function(event) {
            event.preventDefault();

            let formData = new FormData(this);
            fetch('update_customer.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    location.reload(); // Reload the page to reflect changes
                } else {
                    alert(data.message);
                }
            });
        });

        function deleteCustomer(id) {
            if (confirm('Are you sure you want to delete this customer?')) {
                fetch('delete_customer.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(data.message);
                        document.getElementById('customer-' + id).remove();
                    } else {
                        alert(data.message);
                    }
                });
            }
        }
    </script>
</body>

</html>
