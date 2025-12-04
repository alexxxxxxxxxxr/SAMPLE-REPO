<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOVIE TICKET BOOKING FORM</title>
    <link rel="stylesheet" href="movie_booking_style.css">
</head>
<body>
    <div class="container"> 
        <div class="form-table">
    <form name="frm1" method="POST" action="">
        <h2> Movie Ticket Booking</h2>
        <table>
            <tr>
                <td class="table-text"> Name: </td>
                <td> <input type="text" name="name" required> </td>
            </tr>
            <tr>
                <td class="table-text"> Email: </td>
                <td> <input type="email" name="email" required> </td>
            </tr>
            <tr>
            <td class="table-text"> Movie Title: </td>
            <td>
                <select name="title" class="title" required>
                <option value="">   SELECT  </option>
                <option value="Attack on Titan: The Last Attack">Attack on Titan: The Last Attack</option>
                <option value="Demon Slayer: Infinit Castle Trilogy">Demon Slayer: Infinit Castle Trilogy</option>
                <option value="Chainsaw Man : Reze Arc">Chainsaw Man : Reze Arc</option>
                <option value="Heridetary">Heridetary</option>
                <option value="As Above So Below">As Above So Below</option>
                </select>
            </td>
            </tr>
            <tr> 
                <td class="table-text"> Number of Tickets: </td>
                <td><input type="number" name="noOfTicket" required min=1 max=100></td>
            </tr>
            <tr> 
                <td class="table-text"> Seat Type: </td>
                <td><input type="radio" name="seatType" value="Regular" required> Regular (₱250) 
                <input type="radio" name="seatType" value="VIP"> VIP (₱350) </td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="btnConfirm" value="Confirm"></td>
            </tr>

        </table>
    </form>
    </div>

    <div class="confirmation">
    <?php
        if(isset($_POST["btnConfirm"])){
            $name       =   $_POST["name"];
            $email      =   $_POST["email"];
            $title    =   $_POST["title"];
            $numOfTicket   =   $_POST["noOfTicket"];
            $seatType       =   $_POST["seatType"];

            if ($noOfTicket <= 0) {
                echo "<p>Number of tickets must be at least 1.</p>";
            } else {
                if ($seatType == "Regular") {
                $total = 250 * $noOfTicket;
                } else {
                $total = 350 * $noOfTicket;
            }

            echo "<h3> Booking Confirmation </h3>";
            echo "<label> Name: $name </label> <br>";
            echo "<label> Email: $email </label> <br>";
            echo "<label> Movie: $title </label> <br>";
            echo "<label> Number of Tickets: $noOfTicket </label> <br>";
            echo "<label> Total Price: $total </label> <br>";
            echo '<div class="message"><em>Ticket confirmed! Enjoy the movie!</em></div>';
        }
        } else{
            echo "<p>Fill out the form to book your seat.</p>";
        }
    ?>
    </div>
    </div>
</body>
</html>

