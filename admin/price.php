<!DOCTYPE html>
<html lang="en">
<?php error_reporting(0);?>
<?php include 'pages/head.php'; ?>
<?php include 'pages/sidebar.php';?>
<?php include 'admin.php'; ?>

<?php
// Check if a delete request has been made
if (isset($_GET['id'])) {
    $request_id = $_GET['id'];

    // Execute the delete query
    $sql = "DELETE FROM price_table WHERE price_id = $request_id";
    $result = mysqli_query($con, $sql);

    // Redirect back to the courier list page
    header("Location:price.php");
    exit;
}
?>

<head>
    <style>
        .table thead th {
    background-color: #343a40;
    color: #ffffff;
}

.table tbody tr:nth-child(even) {
    background-color: #f2f2f2;
}

.table tbody tr:hover {
    background-color: #ddd;
}





    </style>
</head>
<body style="background-color:">
    <div id="app">
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
                <?php include 'navbar.php';?>
            </header>

            <div class="page-heading">
                <h3>Price List</h3>
            </div>
            <div class="row">
                <div class="col-lg-10">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Price List</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-2">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#PriceModal"> Add New</button>
                </div>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="col-12 col-lg-12">
                        <div class="row">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Start Area</th>
                                        <th>End Area</th>
                                        <th>Price</th>
                                        <th>Date</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $getall = getAllPrice();
                                    while ($row = mysqli_fetch_assoc($getall)) {
                                        $price_id = $row['price_id']; ?>
                                        <tr>
                                            <td>
                                                <select onchange="updateData(this, '<?php echo $price_id; ?>', 'start_area', 'price_table', 'price_id'); filterEndArea('<?php echo $price_id; ?>');" id="start_area_<?php echo $price_id; ?>" class='form-control norad tx12' name="start_area" type='text'>
                                                    <?php
                                                    $getallCat = getAllArea();
                                                    while ($row2 = mysqli_fetch_assoc($getallCat)) { ?>
                                                        <option value="<?php echo $row2['area_id']; ?>" <?php if ($row['start_area'] == $row2['area_id']) echo "selected"; ?>>
                                                            <?php echo $row2['area_name']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select id="end_area_<?php echo $price_id; ?>" class='form-control norad tx12' name="end_area" type='text' onchange="updateData(this, '<?php echo $price_id; ?>', 'end_area', 'price_table', 'price_id'); filterEndArea('<?php echo $price_id; ?>');">
                                                    <?php
                                                    $getallCat = getAllArea();
                                                    while ($row2 = mysqli_fetch_assoc($getallCat)) { ?>
                                                        <option value="<?php echo $row2['area_id']; ?>" <?php if ($row['end_area'] == $row2['area_id']) echo "selected"; ?>>
                                                            <?php echo $row2['area_name']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" id="price" name="price" required="required" onchange="updateData(this, '<?php echo $price_id; ?>', 'price', 'price_table', 'price_id');" value="<?php echo $row['price']; ?>" class="form-control col-md-7 col-xs-12">
                                            </td>
                                            <td><?php echo $row['date_updated']; ?></td>
                                            <td>
                                            <div class="col-md-4">
                                    <a href="price.php?id=<?php echo $row['price_id'];?>"><i class="fa fa-trash" style="color:red"></i></a>
                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <?php include 'pages/footer.php'; ?>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="PriceModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-dark" id="exampleModalLabel">Price List</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post" id="basicform" data-parsley-validate="" enctype="multipart/form-data">
                    <div class="modal-body bg-white">
                        <form action="" method="post" id="basicform" data-parsley-validate="">
                            <div class="col-md-12 mt-2">
                                <label for="start_area" class="form-label">Start Area</label>
                                <select id="modal_start_area" class='form-control norad tx12' name="start_area" type='text' onchange="filterModalEndArea()">
                                    <?php $getall = getAllArea();
                                    while ($row = mysqli_fetch_assoc($getall)) { ?>
                                        <option value="<?php echo $row['area_id'] ?>">
                                            <?php echo $row['area_name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-12 mt-2">
                                <label for="end_area" class="form-label">End Area</label>
                                <select id="modal_end_area" class='form-control norad tx12' name="end_area" type='text'>
                                    <?php $getall = getAllArea();
                                    while ($row = mysqli_fetch_assoc($getall)) { ?>
                                        <option value="<?php echo $row['area_id'] ?>">
                                            <?php echo $row['area_name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-12 mt-2">
                                <label for="price" class="form-label">Price</label>
                                <input type="text" class="form-control" name="price" id="price" placeholder="Price" required>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Close</button>
                        <button type="button" onclick="addPrice(this.form)" name="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        function filterEndArea(price_id) {
            const startArea = document.getElementById('start_area_' + price_id).value;
            const endArea = document.getElementById('end_area_' + price_id);
            const options = endArea.options;
            for (let i = 0; i < options.length; i++) {
                options[i].disabled = options[i].value === startArea;
            }
        }

        function filterModalEndArea() {
            const startArea = document.getElementById('modal_start_area').value;
            const endArea = document.getElementById('modal_end_area');
            const options = endArea.options;
            for (let i = 0; i < options.length; i++) {
                options[i].disabled = options[i].value === startArea;
            }
        }

        function updateData(element, price_id, column, table, id_column) {
            const value = element.value;
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "update.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    console.log(xhr.responseText);
                }
            };
            xhr.send("value=" + value + "&price_id=" + price_id + "&column=" + column + "&table=" + table + "&id_column=" + id_column);

            // Apply filtering logic when updating
            filterEndArea(price_id);
        }
    </script>
</body>
</html>
