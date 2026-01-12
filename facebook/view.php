
<?php
    include ("connect.php");

    $query = "SELECT * FROM db_facebook";
    $data  =  mysqli_query($conn, $query);

    $total =  mysqli_num_rows($data);

    echo $result['email']." ".$result['password'];

    // echo $total;
    if($total != 0)
    {
        ?>
    <table border="4">
    <tr>
        <th>Email</th>
        <th>Password</th>
        <th>Update Data</th>
        <th>Delete Data</th>
    </tr>



        <?php
        
        while($result= mysqli_fetch_assoc($data))
            {
                echo "<tr>
                        <td>".$result['email']."</td>
                        <td>".$result['password']."</td>
                        <td>Update</td>
                        <td>Delete</td>


                    </tr>";
            }
        
        // echo  "Table has records";
    }
    else
    {
        echo "No records found";
    }    

?>

</table>
<!-- echo $result['email']." ".$result['password']."<br>"; -->
