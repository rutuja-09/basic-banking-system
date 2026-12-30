<?php
include 'config.php';
include 'functions.php';

$sid = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if(isset($_POST['submit']))
{
    $to = filter_var($_POST['to'] ?? '', FILTER_VALIDATE_INT);
    $amount = filter_var($_POST['amount'] ?? '', FILTER_VALIDATE_INT);

    $error = transfer_money($conn, $sid, $to, $amount);

    if($error){
        show_alert($error);
    }
    else{
        show_alert('Transaction Successful', 'transactionhistory.php');
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM users where id=?");
mysqli_stmt_bind_param($stmt, 'i', $sid);
mysqli_stmt_execute($stmt);
$rows = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$rows){
    die('User not found. <a href="transfermoney.php">Back to all users</a>');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/table.css">
    <link rel="stylesheet" type="text/css" href="css/navbar.css">

    <style type="text/css">
    	
		button{
			border:none;
			background: #d9d9d9;
		}
	    button:hover{
			background-color:#777E8B;
			transform: scale(1.1);
			color:white;
		}

    </style>
</head>

<body style="background-color : #F4DECB ;">
 
<?php
  include 'navbar.php';
?>

	<div class="container">
        <h2 class="text-center pt-4" style="color : black;">Transaction</h2>
            <form method="post" name="tcredit" class="tabletext" ><br>
        <div>
            <table class="table table-striped table-condensed table-bordered">
                <tr style="color : black;">
                    <th class="text-center">Id</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Balance</th>
                </tr>
                <tr style="color : black;">
                    <td class="py-2"><?php echo e($rows['id']) ?></td>
                    <td class="py-2"><?php echo e($rows['name']) ?></td>
                    <td class="py-2"><?php echo e($rows['email']) ?></td>
                    <td class="py-2"><?php echo e($rows['balance']) ?></td>
                </tr>
            </table>
        </div>
        <br><br><br>
        <label style="color : black;"><b>Transfer To:</b></label>
        <select name="to" class="form-control" required>
            <option value="" disabled selected>Choose</option>
            <?php
                $stmt = mysqli_prepare($conn, "SELECT * FROM users where id!=?");
                mysqli_stmt_bind_param($stmt, 'i', $sid);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                while($rows = mysqli_fetch_assoc($result)) {
            ?>
                <option class="table" value="<?php echo e($rows['id']);?>" >
                
                    <?php echo e($rows['name']) ;?> (Balance: 
                    <?php echo e($rows['balance']) ;?> ) 
               
                </option>
            <?php 
                } 
            ?>
        </select>
        <br>
        <br>
            <label style="color : black;"><b>Amount:</b></label>
            <input type="number" class="form-control" name="amount" min="1" required>   
            <br><br>
                <div class="text-center" >
            <button class="btn mt-3" name="submit" type="submit" id="myBtn" >Transfer</button>
            </div>
        </form>
    </div>
    <footer class="text-center mt-5 py-2">
            <p> Made by <b>Rutuja Waghmare</b> <br> Sparks Foundation</p>
    </footer>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
</body>
</html>