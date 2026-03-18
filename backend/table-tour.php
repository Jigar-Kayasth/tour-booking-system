<?php
ob_start();
include("connect.php");
include("layouts/head.php");
include("layouts/header.php");
include("layouts/sidebar.php");
?>
<div class="content-body">

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title" style="text-align:center;">Manage Tours</h4>
                    <div class="col-lg-12 ml-auto text-right">
                        <a href="./form-tour.php">
                            <button class="btn btn-primary" >Add</button>
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered zero-configuration">
                            <thead>
                                <tr>
                                    <th>Tour ID</th>
                                    <th>Tour Type</th>
                                    <th>Tour Name</th>
                                    <th>Destination</th>
                                    <th>Duration</th>
                                    <th>Price</th>
                                    <th>Starting Date</th>
                                    <th>Ending Date</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    
                                    $qry="select tours.tour_id,tours.tour_type,tours.tour_name,destination.dest_name,
                                    tours.duration,tours.price,tours.start_date,tours.end_date from tours 
                                    INNER JOIN destination on tours.dest_id=destination.dest_id;";
                                    $result=mysqli_query($conn,$qry) or die(mysqli_error($conn));
                                    while($row=mysqli_fetch_array($result))
                                    {
                                ?>
                                <tr>
                                    <td><?php echo $row['tour_id']; ?></td>
                                    <td><?php echo $row['tour_type']; ?></td>
                                    <td><?php echo $row['tour_name']; ?></td>
                                    <td><?php echo $row['dest_name']; ?></td>
                                    <td><?php echo $row['duration']; ?></td>
                                    <td><?php echo $row['price']; ?></td>
                                    <td><?php echo $row['start_date']; ?></td>
                                    <td><?php echo $row['end_date']; ?></td>
                                    <td><a href="edit_tour.php?id=<?php echo $row['tour_id']; ?>">Edit</a></td>
                                    <td><a href="delete_tour.php?id=<?php echo $row['tour_id']; ?>" onclick="return confirm('Are you sure!!!');">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                    </svg></a></td>

                                </tr>
                                <?php
                                    }
                                ?>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                <th>Tour ID</th>
                                <th>Tour Type</th>
                                <th>Tour Name</th>
                                <th>Destination</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Starting Date</th>
                                <th>Ending Date</th>
                                <th>Edit</th>
                                <th>Delete</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- #/ container -->
</div>

<?php
ob_flush();
include("layouts/footer.php");
?>